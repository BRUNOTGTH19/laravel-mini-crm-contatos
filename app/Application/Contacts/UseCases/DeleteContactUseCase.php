<?php

namespace App\Application\Contacts\UseCases;

use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Application\Contacts\Exceptions\ContactNotFoundException;

class DeleteContactUseCase
{
    public function __construct(
        private ContactRepositoryInterface $repository
    ) {}

    public function execute(int $id): void
    {
        $contact = $this->repository->findById($id);

        if (!$contact) {
            throw new ContactNotFoundException("Contact with ID {$id} not found.");
        }

        $this->repository->delete($id);
    }
}
