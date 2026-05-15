<?php

namespace App\Application\Contacts\UseCases;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Application\Contacts\Exceptions\ContactNotFoundException;

class GetContactUseCase
{
    public function __construct(
        private ContactRepositoryInterface $repository
    ) {}

    public function execute(int $id): Contact
    {
        $contact = $this->repository->findById($id);

        if (!$contact) {
            throw new ContactNotFoundException("Contact with ID {$id} not found.");
        }

        return $contact;
    }
}
