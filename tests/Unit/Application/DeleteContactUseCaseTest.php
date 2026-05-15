<?php

namespace Tests\Unit\Application;

use App\Application\Contacts\Exceptions\ContactNotFoundException;
use App\Application\Contacts\UseCases\DeleteContactUseCase;
use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class DeleteContactUseCaseTest extends TestCase
{
    private ContactRepositoryInterface&MockObject $repository;
    private DeleteContactUseCase $useCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = $this->createMock(ContactRepositoryInterface::class);
        $this->useCase = new DeleteContactUseCase($this->repository);
    }

    public function test_deleta_contato_existente(): void
    {
        $contact = $this->createMock(Contact::class);

        $this->repository->method('findById')->willReturn($contact);
        $this->repository->expects($this->once())->method('delete')->with(1);

        $this->useCase->execute(1);
    }

    public function test_lanca_excecao_quando_contato_nao_encontrado(): void
    {
        $this->expectException(ContactNotFoundException::class);

        $this->repository->method('findById')->willReturn(null);

        $this->useCase->execute(999);
    }
}
