<?php

namespace App\Domain\Contacts\Services\Strategies;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Services\ScoreStrategy;

class BrazilianEmailScore implements ScoreStrategy
{
    public function calculate(Contact $contact): int
    {
        return $contact->getEmail()->isBrazilian() ? 10 : 0;
    }
}
