<?php

namespace App\Application\Contacts\UseCases;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Domain\Contacts\ValueObjects\Email;
use App\Domain\Contacts\ValueObjects\Phone;
use App\Domain\Contacts\ValueObjects\FullName;
use App\Application\Contacts\DTOs\ContactData;
use App\Application\Contacts\Exceptions\ContactNotFoundException;

class UpdateContactUseCase
{
    public function __construct(
        private ContactRepositoryInterface $repository
    ) {}

    public function execute(int $id, ContactData $data): Contact
    {
        $contact = $this->repository->findById($id);

        if (!$contact) {
            throw new ContactNotFoundException("Contact with ID {$id} not found.");
        }

        $contact->setName(new FullName($data->name));
        $contact->setEmail(new Email($data->email));
        $contact->setPhone(new Phone($data->phone));

        return $this->repository->save($contact);
    }
}
