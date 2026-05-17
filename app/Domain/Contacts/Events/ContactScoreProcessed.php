<?php

namespace App\Domain\Contacts\Events;

use App\Domain\Contacts\Entities\Contact;

class ContactScoreProcessed
{
    public function __construct(public readonly Contact $contact) {}
}
