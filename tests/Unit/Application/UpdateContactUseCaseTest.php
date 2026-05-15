<?php

namespace Tests\Unit\Application;

use App\Application\Contacts\DTOs\ContactData;
use App\Application\Contacts\Exceptions\ContactNotFoundException;
use App\Application\Contacts\UseCases\UpdateContactUseCase;
use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Domain\Contacts\ValueObjects\ContactStatus;
use App\Domain\Contacts\ValueObjects\Email;
use App\Domain\Contacts\ValueObjects\FullName;
use App\Domain\Contacts\ValueObjects\Phone;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class UpdateContactUseCaseTest extends TestCase
{
    private ContactRepositoryInterface&MockObject $repository;
    private UpdateContactUseCase $useCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = $this->createMock(ContactRepositoryInterface::class);
        $this->useCase = new UpdateContactUseCase($this->repository);
    }

    public function test_atualiza_contato_existente(): void
    {
        $contact = new Contact(
            id: 1,
            name: new FullName('Nome Antigo'),
            email: new Email('antigo@empresa.com.br'),
            phone: new Phone('11987654321'),
            score: 0,
            status: ContactStatus::PENDING,
        );

        $this->repository->method('findById')->willReturn($contact);
        $this->repository->expects($this->once())->method('save')->willReturn($contact);

        $data = new ContactData(
            name: 'Nome Novo',
            email: 'novo@empresa.com.br',
            phone: '21987654321',
        );

        $this->useCase->execute(1, $data);
    }

    public function test_lanca_excecao_quando_contato_nao_encontrado(): void
    {
        $this->expectException(ContactNotFoundException::class);

        $this->repository->method('findById')->willReturn(null);

        $this->useCase->execute(999, new ContactData(
            name: 'Nome',
            email: 'email@empresa.com.br',
            phone: '11987654321',
        ));
    }
}
