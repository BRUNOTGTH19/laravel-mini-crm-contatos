<?php

namespace App\Application\Contacts\UseCases;

use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Domain\Contacts\Services\ScoreCalculator;
use App\Domain\Contacts\ValueObjects\ContactStatus;
use App\Application\Contacts\Exceptions\ContactNotFoundException;

class ProcessScoreUseCase
{
    public function __construct(
        private ContactRepositoryInterface $repository,
        private ScoreCalculator $calculator,
    ) {}

    public function execute(int $id): void
    {
        $contact = $this->repository->findById($id);

        if (!$contact) {
            throw new ContactNotFoundException("Contact with ID {$id} not found.");
        }

        $score = $this->calculator->calculate($contact);
        $contact->updateScore($score, ContactStatus::ACTIVE);

        $this->repository->updateScore(
            $contact->getId(),
            $contact->getScore(),
            $contact->getStatus()->value,
            $contact->getProcessedAt()->format('Y-m-d H:i:s')
        );
    }
}
