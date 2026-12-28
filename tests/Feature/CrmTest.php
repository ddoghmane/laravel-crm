<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Prospect;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmTest extends TestCase
{
    use RefreshDatabase;

    private function authenticate(): User
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        return $user;
    }

    public function test_clients_page_requires_authentication(): void
    {
        $this->get(route('clients.index'))
            ->assertRedirect(route('login'));
    }

    public function test_prospects_page_requires_authentication(): void
    {
        $this->get(route('prospects.index'))
            ->assertRedirect(route('login'));
    }


    public function test_prospects_can_be_filtered_by_status_without_changing_global_indicators(): void
    {
        $this->authenticate();

        Prospect::create([
            'nom' => 'Prospect nouveau visible',
            'email' => 'nouveau-filtre@example.com',
            'statut' => 'Nouveau',
        ]);

        Prospect::create([
            'nom' => 'Prospect contacté masqué',
            'email' => 'contacte-filtre@example.com',
            'statut' => 'Contacté',
        ]);

        $response = $this->get(route('prospects.index', [
            'statut' => 'Nouveau',
        ]));

        $response->assertOk()
            ->assertSee('Prospect nouveau visible')
            ->assertDontSee('Prospect contacté masqué')
            ->assertViewHas('totalProspects', 2)
            ->assertViewHas('contactes', 1)
            ->assertViewHas('statutSelectionne', 'Nouveau');
    }

    public function test_converted_prospects_can_be_filtered(): void
    {
        $this->authenticate();

        $client = Client::create([
            'nom' => 'Client issu de conversion',
            'email' => 'client-converti-filtre@example.com',
        ]);

        Prospect::create([
            'nom' => 'Prospect converti visible',
            'email' => 'prospect-converti-filtre@example.com',
            'statut' => 'Converti',
            'client_id' => $client->id,
            'converted_at' => now(),
        ]);

        Prospect::create([
            'nom' => 'Prospect encore nouveau',
            'email' => 'prospect-nouveau-filtre@example.com',
            'statut' => 'Nouveau',
        ]);

        $this->get(route('prospects.index', [
            'statut' => 'Converti',
        ]))
            ->assertOk()
            ->assertSee('Prospect converti visible')
            ->assertDontSee('Prospect encore nouveau')
            ->assertViewHas('totalProspects', 2);
    }

    public function test_client_can_be_created(): void
    {
        $this->authenticate();

        $response = $this->post(route('clients.store'), [
            'nom' => 'Jean Dupont',
            'email' => 'jean@example.com',
            'telephone' => '0600000000',
            'entreprise' => 'Entreprise A',
        ]);

        $response->assertRedirect(route('clients.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('clients', [
            'nom' => 'Jean Dupont',
            'email' => 'jean@example.com',
        ]);
    }

    public function test_client_can_be_created_without_optional_fields(): void
    {
        $this->authenticate();

        $response = $this->post(route('clients.store'), [
            'nom' => 'Marie Martin',
            'email' => 'marie@example.com',
        ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('clients', [
            'email' => 'marie@example.com',
            'telephone' => null,
            'entreprise' => null,
        ]);
    }

    public function test_client_email_cannot_duplicate_another_client(): void
    {
        $this->authenticate();

        Client::create([
            'nom' => 'Premier client',
            'email' => 'duplicate@example.com',
        ]);

        $response = $this->post(route('clients.store'), [
            'nom' => 'Deuxième client',
            'email' => 'duplicate@example.com',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertDatabaseCount('clients', 1);
    }

    public function test_client_email_cannot_duplicate_a_prospect(): void
    {
        $this->authenticate();

        Prospect::create([
            'nom' => 'Prospect existant',
            'email' => 'prospect@example.com',
            'statut' => 'Nouveau',
        ]);

        $response = $this->post(route('clients.store'), [
            'nom' => 'Nouveau client',
            'email' => 'prospect@example.com',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertDatabaseCount('clients', 0);
        $this->assertDatabaseCount('prospects', 1);
    }

    public function test_client_can_be_updated_without_changing_its_email(): void
    {
        $this->authenticate();

        $client = Client::create([
            'nom' => 'Ancien nom',
            'email' => 'client@example.com',
        ]);

        $response = $this->put(route('clients.update', $client), [
            'nom' => 'Nouveau nom',
            'email' => 'client@example.com',
        ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'nom' => 'Nouveau nom',
            'email' => 'client@example.com',
        ]);
    }

    public function test_client_can_be_deleted(): void
    {
        $this->authenticate();

        $client = Client::create([
            'nom' => 'Client à supprimer',
            'email' => 'delete@example.com',
        ]);

        $response = $this->delete(route('clients.destroy', $client));

        $response->assertRedirect(route('clients.index'));

        $this->assertDatabaseMissing('clients', [
            'id' => $client->id,
        ]);
    }

    public function test_prospect_can_be_created(): void
    {
        $this->authenticate();

        $response = $this->post(route('prospects.store'), [
            'nom' => 'Paul Bernard',
            'email' => 'paul@example.com',
            'telephone' => '0611111111',
            'entreprise' => 'Entreprise B',
            'statut' => 'Nouveau',
        ]);

        $response->assertRedirect(route('prospects.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('prospects', [
            'nom' => 'Paul Bernard',
            'email' => 'paul@example.com',
            'statut' => 'Nouveau',
        ]);
    }

    public function test_prospect_email_cannot_duplicate_a_client(): void
    {
        $this->authenticate();

        Client::create([
            'nom' => 'Client existant',
            'email' => 'existing@example.com',
        ]);

        $response = $this->post(route('prospects.store'), [
            'nom' => 'Prospect doublon',
            'email' => 'existing@example.com',
            'statut' => 'Nouveau',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertDatabaseCount('prospects', 0);
    }

    public function test_prospect_cannot_use_an_invalid_status(): void
    {
        $this->authenticate();

        $response = $this->post(route('prospects.store'), [
            'nom' => 'Prospect invalide',
            'email' => 'invalid@example.com',
            'statut' => 'Converti',
        ]);

        $response->assertSessionHasErrors('statut');

        $this->assertDatabaseCount('prospects', 0);
    }

    public function test_prospect_can_be_updated_without_changing_its_email(): void
    {
        $this->authenticate();

        $prospect = Prospect::create([
            'nom' => 'Ancien prospect',
            'email' => 'prospect-update@example.com',
            'statut' => 'Nouveau',
        ]);

        $response = $this->put(route('prospects.update', $prospect), [
            'nom' => 'Prospect modifié',
            'email' => 'prospect-update@example.com',
            'statut' => 'Contacté',
        ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('prospects', [
            'id' => $prospect->id,
            'nom' => 'Prospect modifié',
            'statut' => 'Contacté',
        ]);
    }

    public function test_prospect_can_be_deleted(): void
    {
        $this->authenticate();

        $prospect = Prospect::create([
            'nom' => 'Prospect à supprimer',
            'email' => 'delete-prospect@example.com',
            'statut' => 'Nouveau',
        ]);

        $response = $this->delete(route('prospects.destroy', $prospect));

        $response->assertRedirect(route('prospects.index'));

        $this->assertDatabaseMissing('prospects', [
            'id' => $prospect->id,
        ]);
    }


public function test_prospect_conversion_creates_client_and_preserves_prospect(): void
{
    $this->authenticate();

    $prospect = Prospect::create([
        'nom' => 'Prospect converti',
        'email' => 'conversion@example.com',
        'telephone' => '0622222222',
        'entreprise' => 'Entreprise Conversion',
        'statut' => 'En négociation',
    ]);

    $response = $this->post(route('prospects.convert', $prospect));

    $client = Client::where('email', 'conversion@example.com')->firstOrFail();

    $response->assertRedirect(route('clients.show', $client));
    $response->assertSessionHasNoErrors();

    $this->assertDatabaseHas('clients', [
        'id' => $client->id,
        'nom' => 'Prospect converti',
        'email' => 'conversion@example.com',
        'telephone' => '0622222222',
        'entreprise' => 'Entreprise Conversion',
    ]);

    $this->assertDatabaseHas('prospects', [
        'id' => $prospect->id,
        'nom' => 'Prospect converti',
        'email' => 'conversion@example.com',
        'statut' => 'Converti',
        'client_id' => $client->id,
    ]);

    $prospectConverti = Prospect::findOrFail($prospect->id);

    $this->assertNotNull($prospectConverti->converted_at);
}


    public function test_converted_prospect_cannot_be_edited(): void
    {
        $this->authenticate();

        $client = Client::create([
            'nom' => 'Client protégé',
            'email' => 'client-protege@example.com',
        ]);

        $prospect = Prospect::create([
            'nom' => 'Prospect converti',
            'email' => 'prospect-protege@example.com',
            'statut' => 'Converti',
            'client_id' => $client->id,
            'converted_at' => now(),
        ]);

        $this->get(route('prospects.edit', $prospect))
            ->assertRedirect(route('prospects.show', $prospect));

        $this->put(route('prospects.update', $prospect), [
            'nom' => 'Nom modifié',
            'email' => 'nouveau-email@example.com',
            'statut' => 'Nouveau',
        ])->assertRedirect(route('prospects.show', $prospect));

        $this->assertDatabaseHas('prospects', [
            'id' => $prospect->id,
            'nom' => 'Prospect converti',
            'statut' => 'Converti',
            'client_id' => $client->id,
        ]);
    }

    public function test_converted_prospect_cannot_be_deleted(): void
    {
        $this->authenticate();

        $client = Client::create([
            'nom' => 'Client conservé',
            'email' => 'client-conserve@example.com',
        ]);

        $prospect = Prospect::create([
            'nom' => 'Prospect conservé',
            'email' => 'prospect-conserve@example.com',
            'statut' => 'Converti',
            'client_id' => $client->id,
            'converted_at' => now(),
        ]);

        $this->delete(route('prospects.destroy', $prospect))
            ->assertRedirect(route('prospects.show', $prospect));

        $this->assertDatabaseHas('prospects', [
            'id' => $prospect->id,
            'client_id' => $client->id,
        ]);
    }

    public function test_client_linked_to_a_prospect_cannot_be_deleted(): void
    {
        $this->authenticate();

        $client = Client::create([
            'nom' => 'Client lié',
            'email' => 'client-lie@example.com',
        ]);

        $prospect = Prospect::create([
            'nom' => 'Prospect d origine',
            'email' => 'prospect-origine@example.com',
            'statut' => 'Converti',
            'client_id' => $client->id,
            'converted_at' => now(),
        ]);

        $this->delete(route('clients.destroy', $client))
            ->assertRedirect(route('clients.show', $client));

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'email' => 'client-lie@example.com',
        ]);

        $this->assertDatabaseHas('prospects', [
            'id' => $prospect->id,
            'client_id' => $client->id,
        ]);
    }

    public function test_prospect_is_preserved_if_client_email_already_exists(): void
    {
        $this->authenticate();

        Client::create([
            'nom' => 'Client existant',
            'email' => 'duplicate-conversion@example.com',
        ]);

        $prospect = Prospect::create([
            'nom' => 'Prospect conservé',
            'email' => 'duplicate-conversion@example.com',
            'statut' => 'Nouveau',
        ]);

        $response = $this
            ->from(route('prospects.index'))
            ->post(route('prospects.convert', $prospect));

        $response->assertRedirect(route('prospects.index'));
        $response->assertSessionHasErrors('email');

        $this->assertDatabaseHas('prospects', [
            'id' => $prospect->id,
            'email' => 'duplicate-conversion@example.com',
        ]);

        $this->assertDatabaseCount('clients', 1);
    }
}
