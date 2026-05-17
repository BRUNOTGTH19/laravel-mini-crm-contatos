<?php

namespace App\Infrastructure\Contacts\Observers;

use App\Infrastructure\Contacts\Models\Contact;

class ContactObserver
{
    public function saving(Contact $contact): void
    {
        $contact->phone = preg_replace('/[^0-9]/', '', $contact->phone);
    }
}
