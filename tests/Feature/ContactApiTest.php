<?php

namespace Tests\Feature;

use App\Infrastructure\Contacts\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactApiTest extends TestCase
{
    use RefreshDatabase;

    // ... resto do código

    public function test_criar_contato(): void
    {
        $response = $this->postJson('/api/contacts', [
            'name'  => 'Bruno Silva',
            'email' => 'bruno@empresa.com.br',
            'phone' => '(11) 98765-4321',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Bruno Silva')
            ->assertJsonPath('data.email', 'bruno@empresa.com.br')
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.score', 0);

        $this->assertDatabaseHas('contacts', [
            'email' => 'bruno@empresa.com.br',
        ]);
    }

    public function test_nao_cria_contato_com_email_invalido(): void
    {
        $response = $this->postJson('/api/contacts', [
            'name'  => 'Bruno Silva',
            'email' => 'email-invalido',
            'phone' => '11987654321',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_nao_cria_contato_com_email_duplicado(): void
    {
        Contact::factory()->create(['email' => 'bruno@empresa.com.br']);

        $response = $this->postJson('/api/contacts', [
            'name'  => 'Outro Nome',
            'email' => 'bruno@empresa.com.br',
            'phone' => '11987654321',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_listar_contatos(): void
    {
        Contact::factory()->count(3)->create();

        $response = $this->getJson('/api/contacts');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_exibir_contato(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->getJson("/api/contacts/{$contact->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $contact->id);
    }

    public function test_retorna_404_para_contato_inexistente(): void
    {
        $response = $this->getJson('/api/contacts/999');

        $response->assertStatus(404);
    }

    public function test_atualizar_contato(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->putJson("/api/contacts/{$contact->id}", [
            'name'  => 'Nome Atualizado',
            'email' => 'novo@empresa.com.br',
            'phone' => '11987654321',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Nome Atualizado');
    }

    public function test_deletar_contato(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->deleteJson("/api/contacts/{$contact->id}");

        $response->assertStatus(200);

        $this->assertSoftDeleted('contacts', ['id' => $contact->id]);
    }

    public function test_disparar_process_score(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->postJson("/api/contacts/{$contact->id}/process-score");

        $response->assertStatus(202)
            ->assertJsonPath('message', 'Score processing started.');
    }

    public function test_process_score_retorna_404_para_contato_inexistente(): void
    {
        $response = $this->postJson('/api/contacts/999/process-score');

        $response->assertStatus(404);
    }
}
