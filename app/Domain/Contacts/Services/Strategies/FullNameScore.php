<?php

namespace App\Domain\Contacts\Services\Strategies;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Services\ScoreStrategy;

class FullNameScore implements ScoreStrategy
{
    public function calculate(Contact $contact): int
    {
        return $contact->getName()->isFullName() ? 10 : 0;
    }
}
