<?php

namespace App\Infrastructure\Contacts\Http\Controllers;

use App\Application\Contacts\DTOs\ContactData;
use App\Application\Contacts\Exceptions\ContactNotFoundException;
use App\Application\Contacts\UseCases\CreateContactUseCase;
use App\Application\Contacts\UseCases\UpdateContactUseCase;
use App\Application\Contacts\UseCases\DeleteContactUseCase;
use App\Application\Contacts\UseCases\GetContactUseCase;
use App\Application\Contacts\UseCases\ListContactsUseCase;
use App\Infrastructure\Contacts\Http\Requests\StoreContactRequest;
use App\Infrastructure\Contacts\Http\Requests\UpdateContactRequest;
use App\Infrastructure\Contacts\Http\Resources\ContactResource;
use App\Infrastructure\Contacts\Jobs\ProcessContactScoreJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;

class ContactController extends Controller
{
    public function __construct(
        private CreateContactUseCase $createUseCase,
        private UpdateContactUseCase $updateUseCase,
        private DeleteContactUseCase $deleteUseCase,
        private GetContactUseCase $getUseCase,
        private ListContactsUseCase $listUseCase,
    ) {}

    public function index(): AnonymousResourceCollection
{
    $result = $this->listUseCase->execute();

    $contacts = collect($result['data'])->map(fn($contact) => $contact->toArray());

    return ContactResource::collection($contacts)
        ->additional(['meta' => $result['pagination']]);
}

    public function store(StoreContactRequest $request): JsonResponse
    {
        $data = new ContactData(...$request->validated());
        $contact = $this->createUseCase->execute($data);

        return (new ContactResource($contact->toArray()))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $contact = $this->getUseCase->execute($id);
            return (new ContactResource($contact->toArray()))->response();
        } catch (ContactNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function update(UpdateContactRequest $request, int $id): JsonResponse
    {
        try {
            $data = new ContactData(...$request->validated());
            $contact = $this->updateUseCase->execute($id, $data);
            return (new ContactResource($contact->toArray()))->response();
        } catch (ContactNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->deleteUseCase->execute($id);
            return response()->json(['message' => 'Contact deleted successfully.'], 200);
        } catch (ContactNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function processScore(int $id): JsonResponse
    {
        try {
            // Verifica se o contato existe antes de disparar o job
            $this->getUseCase->execute($id);

            ProcessContactScoreJob::dispatch($id);
            return response()->json(['message' => 'Score processing started.'], 202);
        } catch (ContactNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }
}
