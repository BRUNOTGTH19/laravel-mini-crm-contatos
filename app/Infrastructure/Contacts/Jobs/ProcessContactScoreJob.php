<?php

namespace App\Infrastructure\Contacts\Jobs;

use App\Domain\Contacts\Events\ContactScoreProcessed;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Domain\Contacts\Services\ScoreCalculator;
use App\Domain\Contacts\ValueObjects\ContactStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessContactScoreJob implements ShouldQueue
{
    use Queueable;

    public function __construct(private int $contactId) {}

    public function handle(
        ContactRepositoryInterface $repository,
        ScoreCalculator $calculator,
    ): void {
        $contact = $repository->findById($this->contactId);

        if (!$contact) {
            return;
        }

        $contact->updateScore($contact->getScore(), ContactStatus::PROCESSING);
        $repository->save($contact);

        sleep(2);

        try {
            $score = $calculator->calculate($contact);
            $contact->updateScore($score, ContactStatus::ACTIVE);
            $repository->save($contact);

            event(new ContactScoreProcessed($contact));
        } catch (\Throwable $e) {
            $contact->updateScore(0, ContactStatus::FAILED);
            $repository->save($contact);
            throw $e;
        }
    }
}
