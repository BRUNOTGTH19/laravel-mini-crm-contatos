<?php

namespace Tests\Unit\Application;

use App\Application\Contacts\Exceptions\ContactNotFoundException;
use App\Application\Contacts\UseCases\GetContactUseCase;
use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class GetContactUseCaseTest extends TestCase
{
    private ContactRepositoryInterface&MockObject $repository;
    private GetContactUseCase $useCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = $this->createMock(ContactRepositoryInterface::class);
        $this->useCase = new GetContactUseCase($this->repository);
    }

    public function test_retorna_contato_quando_encontrado(): void
    {
        $contact = $this->createMock(Contact::class);

        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->with(1)
            ->willReturn($contact);

        $result = $this->useCase->execute(1);

        $this->assertSame($contact, $result);
    }

    public function test_lanca_excecao_quando_nao_encontrado(): void
    {
        $this->expectException(ContactNotFoundException::class);

        $this->repository
            ->method('findById')
            ->willReturn(null);

        $this->useCase->execute(999);
    }
}
