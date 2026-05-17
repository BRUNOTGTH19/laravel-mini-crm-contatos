<?php

namespace App\Domain\Contacts\Services\Strategies;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Services\ScoreStrategy;

class CorporateEmailScore implements ScoreStrategy
{
    public function calculate(Contact $contact): int
    {
        return $contact->getEmail()->isCorporate() ? 20 : 0;
    }
}
