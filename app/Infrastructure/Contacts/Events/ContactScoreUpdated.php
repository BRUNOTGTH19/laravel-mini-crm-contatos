<?php

namespace App\Infrastructure\Contacts\Events;

use App\Domain\Contacts\Entities\Contact;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class ContactScoreUpdated implements ShouldBroadcast
{
    public function __construct(public Contact $contact) {}

    public function broadcastOn(): Channel
    {
        return new Channel('contacts.' . $this->contact->getId());
    }

    public function broadcastAs(): string
    {
        return 'ContactScoreUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'id'     => $this->contact->getId(),
            'score'  => $this->contact->getScore(),
            'status' => $this->contact->getStatus()->value,
        ];
    }
}
