<?php

namespace App\Application\Contacts\UseCases;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Domain\Contacts\ValueObjects\Email;
use App\Domain\Contacts\ValueObjects\Phone;
use App\Domain\Contacts\ValueObjects\FullName;
use App\Domain\Contacts\ValueObjects\ContactStatus;
use App\Application\Contacts\DTOs\ContactData;

class CreateContactUseCase
{
    public function __construct(
        private ContactRepositoryInterface $repository
    ) {}

    public function execute(ContactData $data): Contact
    {
        $contact = new Contact(
            id: null,
            name: new FullName($data->name),
            email: new Email($data->email),
            phone: new Phone($data->phone),
            score: 0,
            status: ContactStatus::PENDING,
        );

        return $this->repository->save($contact);
    }
}
