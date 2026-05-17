<?php

namespace App\Domain\Contacts\Services\Strategies;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Services\ScoreStrategy;

class PhoneRegionScore implements ScoreStrategy
{
    public function calculate(Contact $contact): int
    {
        $ddd = $contact->getPhone()->getDdd();
        return ($ddd >= 11 && $ddd <= 19) ? 20 : 10;
    }
}
