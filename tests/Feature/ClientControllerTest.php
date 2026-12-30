<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\PostalCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_list_renders_existing_clients(): void
    {
        $postalCode = PostalCode::create([
            'postalCode' => '1000-001',
            'location' => 'Lisboa',
        ]);
        $client = Client::create([
            'code' => 1001,
            'name' => 'Cliente Principal',
            'address1' => 'Rua do Comércio',
            'town' => 'Lisboa',
            'postalCode' => $postalCode->postalCode,
            'nif' => '500000001',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('client.all'))
            ->assertOk()
            ->assertViewIs('backend.client.client_all')
            ->assertSeeText($client->name);
    }

    public function test_client_store_creates_a_client(): void
    {
        PostalCode::create([
            'postalCode' => '1000-001',
            'location' => 'Lisboa',
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('client.store'), [
                'code' => 1001,
                'name' => 'Cliente Principal',
                'address1' => 'Rua do Comércio',
                'town' => 'Lisboa',
                'postalCode' => '1000-001',
                'nif' => '500000001',
                'email' => 'cliente@example.test',
                'phone' => '912345678',
            ])
            ->assertRedirect(route('client.all'));

        $this->assertDatabaseHas('Client', [
            'code' => 1001,
            'name' => 'Cliente Principal',
            'email' => 'cliente@example.test',
        ]);
    }

    public function test_client_store_rejects_duplicate_code(): void
    {
        PostalCode::create([
            'postalCode' => '1000-001',
            'location' => 'Lisboa',
        ]);
        Client::create([
            'code' => 1001,
            'name' => 'Primeiro Cliente',
            'address1' => 'Rua A',
            'town' => 'Lisboa',
            'postalCode' => '1000-001',
            'nif' => '500000001',
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('client.store'), [
                'code' => 1001,
                'name' => 'Segundo Cliente',
                'address1' => 'Rua B',
                'town' => 'Lisboa',
                'postalCode' => '1000-001',
                'nif' => '500000002',
            ])
            ->assertSessionHasErrors('code');
    }

    public function test_client_update_changes_the_record(): void
    {
        PostalCode::create([
            'postalCode' => '1000-001',
            'location' => 'Lisboa',
        ]);
        $client = Client::create([
            'code' => 1001,
            'name' => 'Cliente Principal',
            'address1' => 'Rua do Comércio',
            'town' => 'Lisboa',
            'postalCode' => '1000-001',
            'nif' => '500000001',
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('client.update'), [
                'id' => $client->id,
                'code' => 1002,
                'name' => 'Cliente Atualizado',
                'address1' => 'Rua Nova',
                'town' => 'Porto',
                'postalCode' => '1000-001',
                'nif' => '500000002',
                'email' => 'novo@example.test',
                'phone' => '923456789',
            ])
            ->assertRedirect(route('client.all'));

        $this->assertDatabaseHas('Client', [
            'id' => $client->id,
            'code' => 1002,
            'name' => 'Cliente Atualizado',
        ]);
    }

    public function test_client_delete_removes_the_record(): void
    {
        $client = Client::create([
            'code' => 1001,
            'name' => 'Cliente Principal',
            'address1' => 'Rua do Comércio',
            'town' => 'Lisboa',
            'postalCode' => '1000-001',
            'nif' => '500000001',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('client.delete', $client->id))
            ->assertRedirect(route('client.all'));

        $this->assertDatabaseMissing('Client', ['id' => $client->id]);
    }
}
