<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::with('prospect')->latest()->get();

        $totalClients = Client::count();
        $newClients = Client::whereDate('created_at', today())->count();

        $entreprises = Client::whereNotNull('entreprise')
            ->where('entreprise', '!=', '')
            ->distinct()
            ->count('entreprise');

        return view('clients.index', compact(
            'clients',
            'totalClients',
            'newClients',
            'entreprises'
        ));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:clients,email',
                Rule::unique('prospects', 'email')->whereNull('client_id'),
            ],
            'telephone' => ['nullable', 'string', 'max:30'],
            'entreprise' => ['nullable', 'string', 'max:255'],
        ]);

        Client::create($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client ajouté avec succès.');
    }

    public function show(Client $client)
    {
        $client->load('prospect');

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $prospectId = $client->prospect()->value('id');

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('clients', 'email')->ignore($client->id),
                Rule::unique('prospects', 'email')
                    ->whereNull('client_id')
                    ->ignore($prospectId),
            ],
            'telephone' => ['nullable', 'string', 'max:30'],
            'entreprise' => ['nullable', 'string', 'max:255'],
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client mis à jour avec succès.');
    }

    public function destroy(Client $client)
    {
        if ($client->prospect()->exists()) {
            return redirect()->route('clients.show', $client)
                ->with(
                    'error',
                    'Ce client est lié à un prospect converti. Sa suppression est bloquée pour préserver l’historique.'
                );
        }

        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé avec succès.');
    }
}
