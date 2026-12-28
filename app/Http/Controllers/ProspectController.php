<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Prospect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProspectController extends Controller
{
    private const STATUTS = [
        'Nouveau',
        'Contacté',
        'En négociation',
        'Perdu',
    ];

    public function index(Request $request)
    {
        $filtres = $request->validate([
            'statut' => [
                'nullable',
                'string',
                Rule::in([
                    'Nouveau',
                    'Contacté',
                    'En négociation',
                    'Converti',
                    'Perdu',
                ]),
            ],
        ]);

        $statutSelectionne = $filtres['statut'] ?? '';

        $prospects = Prospect::with('client')
            ->when($statutSelectionne, function ($query, $statut) {
                $query->where('statut', $statut);
            })
            ->latest()
            ->get();

        // Les indicateurs portent toujours sur tout le portefeuille.
        $totalProspects = Prospect::count();
        $nouveaux = Prospect::where('statut', 'Nouveau')->count();
        $contactes = Prospect::where('statut', 'Contacté')->count();
        $negociation = Prospect::where('statut', 'En négociation')->count();
        $perdus = Prospect::where('statut', 'Perdu')->count();

        return view('prospects.index', compact(
            'prospects',
            'statutSelectionne',
            'totalProspects',
            'nouveaux',
            'contactes',
            'negociation',
            'perdus'
        ));
    }

    public function create()
    {
        return view('prospects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:prospects,email',
                'unique:clients,email',
            ],
            'telephone' => ['nullable', 'string', 'max:30'],
            'entreprise' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', Rule::in(self::STATUTS)],
        ]);

        Prospect::create($validated);

        return redirect()->route('prospects.index')
            ->with('success', 'Prospect ajouté avec succès.');
    }

    public function show(Prospect $prospect)
    {
        $prospect->load('client');

        return view('prospects.show', compact('prospect'));
    }

    public function edit(Prospect $prospect)
    {
        if ($prospect->statut === 'Converti' || $prospect->client_id !== null) {
            return redirect()->route('prospects.show', $prospect)
                ->with('error', 'Un prospect converti ne peut plus être modifié. Modifiez sa fiche client.');
        }

        return view('prospects.edit', compact('prospect'));
    }

    public function update(Request $request, Prospect $prospect)
    {
        if ($prospect->statut === 'Converti' || $prospect->client_id !== null) {
            return redirect()->route('prospects.show', $prospect)
                ->with('error', 'Un prospect converti ne peut plus être modifié.');
        }

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('prospects', 'email')->ignore($prospect->id),
                Rule::unique('clients', 'email'),
            ],
            'telephone' => ['nullable', 'string', 'max:30'],
            'entreprise' => ['nullable', 'string', 'max:255'],
            'statut' => ['required', Rule::in(self::STATUTS)],
        ]);

        $prospect->update($validated);

        return redirect()->route('prospects.index')
            ->with('success', 'Prospect mis à jour avec succès.');
    }

    public function convert(Prospect $prospect)
    {
        $client = DB::transaction(function () use ($prospect) {
            $prospect = Prospect::whereKey($prospect->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($prospect->statut === 'Converti' || $prospect->client_id !== null) {
                throw ValidationException::withMessages([
                    'conversion' => 'Ce prospect a déjà été converti.',
                ]);
            }

            if (Client::where('email', $prospect->email)->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'Un client possède déjà cette adresse e-mail. Le prospect a été conservé.',
                ]);
            }

            $client = Client::create([
                'nom' => $prospect->nom,
                'email' => $prospect->email,
                'telephone' => $prospect->telephone,
                'entreprise' => $prospect->entreprise,
            ]);

            $prospect->update([
                'statut' => 'Converti',
                'client_id' => $client->id,
                'converted_at' => now(),
            ]);

            return $client;
        });

        return redirect()->route('clients.show', $client)
            ->with('success', 'Le prospect a été converti en client. Son historique a été conservé.');
    }

    public function destroy(Prospect $prospect)
    {
        if ($prospect->statut === 'Converti' || $prospect->client_id !== null) {
            return redirect()->route('prospects.show', $prospect)
                ->with('error', 'Un prospect converti est conservé dans l’historique du CRM.');
        }

        $prospect->delete();

        return redirect()->route('prospects.index')
            ->with('success', 'Prospect supprimé avec succès.');
    }
}
