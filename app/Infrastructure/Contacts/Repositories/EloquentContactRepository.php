<?php

namespace App\Infrastructure\Contacts\Repositories;

use App\Domain\Contacts\Entities\Contact as DomainContact;
use App\Domain\Contacts\Repositories\ContactRepositoryInterface;
use App\Domain\Contacts\ValueObjects\Email;
use App\Domain\Contacts\ValueObjects\Phone;
use App\Domain\Contacts\ValueObjects\FullName;
use App\Domain\Contacts\ValueObjects\ContactStatus;
use App\Infrastructure\Contacts\Models\Contact as EloquentContact;

class EloquentContactRepository implements ContactRepositoryInterface
{
    public function save(DomainContact $contact): DomainContact
    {
        if ($contact->getId()) {
            $model = EloquentContact::find($contact->getId());
            if (!$model) {
                $model = new EloquentContact();
            }
        } else {
            $model = new EloquentContact();
        }

        $model->name = $contact->getName()->value();
        $model->email = $contact->getEmail()->value();
        $model->phone = $contact->getPhone()->value();
        $model->score = $contact->getScore();
        $model->status = $contact->getStatus()->value;
        $model->processed_at = $contact->getProcessedAt()?->format('Y-m-d H:i:s');
        $model->save();

        return $this->toDomain($model);
    }

    public function findById(int $id): ?DomainContact
    {
        $model = EloquentContact::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function delete(int $id): void
    {
        $model = EloquentContact::find($id);
        if ($model) {
            $model->delete(); // soft delete
        }
    }

    public function listPaginated(int $perPage = 15): array
    {
        $paginator = EloquentContact::paginate($perPage);
        $contacts = [];
        foreach ($paginator->items() as $model) {
            $contacts[] = $this->toDomain($model);
        }

        return [
            'data' => $contacts,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        ];
    }

    public function updateScore(int $id, int $score, string $status, ?string $processedAt): void
    {
        EloquentContact::where('id', $id)->update([
            'score' => $score,
            'status' => $status,
            'processed_at' => $processedAt,
        ]);
    }

    private function toDomain(EloquentContact $model): DomainContact
    {
        return new DomainContact(
            id: $model->id,
            name: new FullName($model->name),
            email: new Email($model->email),
            phone: new Phone($model->phone),
            score: $model->score,
            status: ContactStatus::from($model->status),
            processedAt: $model->processed_at ? new \DateTimeImmutable($model->processed_at) : null,
            createdAt: new \DateTimeImmutable($model->created_at),
            updatedAt: new \DateTimeImmutable($model->updated_at),
        );
    }
}
