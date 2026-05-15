<?php

namespace Tests\Unit\Application;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Events\ContactScoreProcessed;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Domain\Contacts\Services\ScoreCalculator;
use App\Domain\Contacts\ValueObjects\ContactStatus;
use App\Domain\Contacts\ValueObjects\Email;
use App\Domain\Contacts\ValueObjects\FullName;
use App\Domain\Contacts\ValueObjects\Phone;
use App\Infrastructure\Contacts\Jobs\ProcessContactScoreJob;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class ProcessScoreJobTest extends TestCase
{
    private ContactRepositoryInterface&MockObject $repository;
    private ScoreCalculator&MockObject $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = $this->createMock(ContactRepositoryInterface::class);
        $this->calculator = $this->createMock(ScoreCalculator::class);
    }

    private function makeContact(): Contact
    {
        return new Contact(
            id: 1,
            name: new FullName('Bruno Silva'),
            email: new Email('bruno@empresa.com.br'),
            phone: new Phone('11987654321'),
            score: 0,
            status: ContactStatus::PENDING,
        );
    }

    public function test_processa_score_e_atualiza_status_para_active(): void
    {
        Event::fake();

        $contact = $this->makeContact();

        $this->repository->method('findById')->willReturn($contact);
        $this->repository->expects($this->exactly(2))->method('save');
        $this->calculator->method('calculate')->willReturn(60);

        $job = new ProcessContactScoreJob(1);
        $job->handle($this->repository, $this->calculator);

        $this->assertEquals(60, $contact->getScore());
        $this->assertEquals(ContactStatus::ACTIVE, $contact->getStatus());

        Event::assertDispatched(ContactScoreProcessed::class);
    }

    public function test_nao_processa_se_contato_nao_existe(): void
    {
        $this->repository->method('findById')->willReturn(null);
        $this->repository->expects($this->never())->method('save');

        $job = new ProcessContactScoreJob(999);
        $job->handle($this->repository, $this->calculator);
    }

    public function test_status_fica_failed_em_caso_de_excecao(): void
    {
        $contact = $this->makeContact();

        $this->repository->method('findById')->willReturn($contact);
        $this->calculator->method('calculate')->willThrowException(new \Exception('erro'));
        $this->repository->expects($this->exactly(2))->method('save');

        $job = new ProcessContactScoreJob(1);

        try {
            $job->handle($this->repository, $this->calculator);
        } catch (\Throwable) {}

        $this->assertEquals(ContactStatus::FAILED, $contact->getStatus());
    }
}
