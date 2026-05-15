<?php

namespace App\Domain\Contacts\Repositories;

use App\Domain\Contacts\Entities\Contact;

interface ContactRepositoryInterface
{
    public function save(Contact $contact): Contact;
    public function findById(int $id): ?Contact;
    public function delete(int $id): void;
    public function listPaginated(int $perPage = 15): array;
    public function updateScore(int $id, int $score, string $status, ?string $processedAt): void;
}
