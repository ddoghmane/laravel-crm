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

    public function index()
    {
        $prospects = Prospect::latest()->get();

        $totalProspects = Prospect::count();

        $nouveaux = Prospect::where('statut', 'Nouveau')->count();

        $negociation = Prospect::where('statut', 'En négociation')->count();

        $perdus = Prospect::where('statut', 'Perdu')->count();

        return view('prospects.index', compact(
            'prospects',
            'totalProspects',
            'nouveaux',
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
        return view('prospects.show', compact('prospect'));
    }

    public function edit(Prospect $prospect)
    {
        return view('prospects.edit', compact('prospect'));
    }

    public function update(Request $request, Prospect $prospect)
    {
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
        DB::transaction(function () use ($prospect) {
            if (Client::where('email', $prospect->email)->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'Un client possède déjà cette adresse e-mail. Le prospect a été conservé.',
                ]);
            }

            Client::create([
                'nom' => $prospect->nom,
                'email' => $prospect->email,
                'telephone' => $prospect->telephone,
                'entreprise' => $prospect->entreprise,
            ]);

            $prospect->delete();
        });

        return redirect()->route('clients.index')
            ->with('success', 'Le prospect a été converti en client et supprimé des prospects.');
    }

    public function destroy(Prospect $prospect)
    {
        $prospect->delete();

        return redirect()->route('prospects.index')
            ->with('success', 'Prospect supprimé avec succès.');
    }
}
