<?php

namespace App\Infrastructure\Contacts\Listeners;

use App\Domain\Contacts\Events\ContactScoreProcessed;
use App\Infrastructure\Contacts\Events\ContactScoreUpdated;
use Illuminate\Support\Facades\Log;

class LogContactScoreProcessed
{
    public function handle(ContactScoreProcessed $event): void
    {
        $contact = $event->contact;

        Log::channel('contact')->info('Contact score processed', [
            'id'     => $contact->getId(),
            'email'  => $contact->getEmail()->value(),
            'score'  => $contact->getScore(),
            'status' => $contact->getStatus()->value,
        ]);

        broadcast(new ContactScoreUpdated($contact));
    }
}
