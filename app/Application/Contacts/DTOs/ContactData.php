<?php

namespace App\Application\Contacts\DTOs;

readonly class ContactData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
    ) {}
}
