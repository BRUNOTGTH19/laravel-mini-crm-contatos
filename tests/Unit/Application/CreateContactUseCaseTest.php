<?php

namespace Tests\Unit\Application;

use App\Application\Contacts\DTOs\ContactData;
use App\Application\Contacts\UseCases\CreateContactUseCase;
use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Domain\Contacts\ValueObjects\ContactStatus;
use App\Domain\Contacts\ValueObjects\Email;
use App\Domain\Contacts\ValueObjects\FullName;
use App\Domain\Contacts\ValueObjects\Phone;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class CreateContactUseCaseTest extends TestCase
{
    private ContactRepositoryInterface&MockObject $repository;
    private CreateContactUseCase $useCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = $this->createMock(ContactRepositoryInterface::class);
        $this->useCase = new CreateContactUseCase($this->repository);
    }

    public function test_cria_contato_com_status_pending_e_score_zero(): void
    {
        $data = new ContactData(
            name: 'Bruno Silva',
            email: 'bruno@empresa.com.br',
            phone: '11987654321',
        );

        $expectedContact = new Contact(
            id: 1,
            name: new FullName('Bruno Silva'),
            email: new Email('bruno@empresa.com.br'),
            phone: new Phone('11987654321'),
            score: 0,
            status: ContactStatus::PENDING,
        );

        $this->repository
            ->expects($this->once())
            ->method('save')
            ->willReturn($expectedContact);

        $contact = $this->useCase->execute($data);

        $this->assertEquals(0, $contact->getScore());
        $this->assertEquals(ContactStatus::PENDING, $contact->getStatus());
        $this->assertEquals('bruno@empresa.com.br', $contact->getEmail()->value());
    }

    public function test_chama_repositorio_save_uma_vez(): void
    {
        $data = new ContactData(
            name: 'Bruno Silva',
            email: 'bruno@empresa.com.br',
            phone: '11987654321',
        );

        $this->repository
            ->expects($this->once())
            ->method('save')
            ->willReturn($this->createMock(Contact::class));

        $this->useCase->execute($data);
    }
}
