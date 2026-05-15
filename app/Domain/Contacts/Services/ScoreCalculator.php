<?php

namespace App\Domain\Contacts\Services;

use App\Domain\Contacts\Entities\Contact;

interface ScoreStrategy
{
    public function calculate(Contact $contact): int;
}

class ScoreCalculator
{
    /** @var ScoreStrategy[] */
    private array $strategies = [];

    public function addStrategy(ScoreStrategy $strategy): void
    {
        $this->strategies[] = $strategy;
    }

    public function calculate(Contact $contact): int
    {
        $score = 0;
        foreach ($this->strategies as $strategy) {
            $score += $strategy->calculate($contact);
        }
        return $score;
    }
}
