<?php

namespace App\Application\Contacts\UseCases;

use App\Domain\Contacts\Entities\Contact;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;

class ListContactsUseCase
{
    public function __construct(
        private ContactRepositoryInterface $repository
    ) {}

    /**
     * @return Contact[]
     */
    public function execute(int $perPage = 15): array
    {
        return $this->repository->listPaginated($perPage);
    }
}
