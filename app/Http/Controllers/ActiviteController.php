<?php

namespace App\Http\Controllers;

use App\Models\Activite;
use App\Models\Client;
use App\Models\Prospect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ActiviteController extends Controller
{
    public function index(Request $request)
    {
        $filtres = $request->validate([
            'statut' => ['nullable', Rule::in(Activite::STATUTS)],
            'priorite' => ['nullable', Rule::in(Activite::PRIORITES)],
        ]);

        $activites = Activite::with(['prospect', 'client'])
            ->when(
                $filtres['statut'] ?? null,
                fn ($query, $statut) => $query->where('statut', $statut)
            )
            ->when(
                $filtres['priorite'] ?? null,
                fn ($query, $priorite) => $query->where('priorite', $priorite)
            )
            ->orderByRaw("
                CASE
                    WHEN statut = 'a_faire' THEN 0
                    WHEN statut = 'terminee' THEN 1
                    ELSE 2
                END
            ")
            ->orderBy('date_echeance')
            ->get();

        $totalActivites = Activite::count();

        $aFaire = Activite::where('statut', 'a_faire')->count();

        $terminees = Activite::where('statut', 'terminee')->count();

        $enRetard = Activite::where('statut', 'a_faire')
            ->where('date_echeance', '<', now())
            ->count();

        $aujourdhui = Activite::where('statut', 'a_faire')
            ->whereDate('date_echeance', today())
            ->count();

        $statutSelectionne = $filtres['statut'] ?? '';
        $prioriteSelectionnee = $filtres['priorite'] ?? '';

        return view('activites.index', compact(
            'activites',
            'totalActivites',
            'aFaire',
            'terminees',
            'enRetard',
            'aujourdhui',
            'statutSelectionne',
            'prioriteSelectionnee'
        ));
    }

    public function create()
    {
        $prospects = Prospect::whereNull('client_id')
            ->where('statut', '!=', 'Converti')
            ->orderBy('nom')
            ->get();

        $clients = Client::orderBy('nom')->get();

        return view('activites.create', compact(
            'prospects',
            'clients'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'prospect_id' => [
                'nullable',
                'required_without:client_id',
                'integer',
                'exists:prospects,id',
            ],
            'client_id' => [
                'nullable',
                'required_without:prospect_id',
                'integer',
                'exists:clients,id',
            ],
            'type' => [
                'required',
                Rule::in(Activite::TYPES),
            ],
            'titre' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'date_echeance' => [
                'required',
                'date',
            ],
            'priorite' => [
                'required',
                Rule::in(Activite::PRIORITES),
            ],
        ]);

        if (
            !empty($validated['prospect_id'])
            && !empty($validated['client_id'])
        ) {
            throw ValidationException::withMessages([
                'prospect_id' => 'Une activité doit être liée à un seul contact.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            if (!empty($validated['prospect_id'])) {
                $prospect = Prospect::whereKey($validated['prospect_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $prospect->statut === 'Converti'
                    || $prospect->client_id !== null
                ) {
                    throw ValidationException::withMessages([
                        'prospect_id' => 'Ce prospect a été converti. Associez l’activité à sa fiche client.',
                    ]);
                }
            }

            Activite::create([
                ...$validated,
                'statut' => 'a_faire',
            ]);
        });

        return redirect()->route('activites.index')
            ->with('success', 'Activité créée avec succès.');
    }

    public function terminer(Activite $activite)
    {
        if ($activite->statut === 'annulee') {
            return back()->with(
                'error',
                'Une activité annulée ne peut pas être terminée.'
            );
        }

        if ($activite->statut === 'terminee') {
            return back()->with(
                'success',
                'Cette activité est déjà terminée.'
            );
        }

        $activite->update([
            'statut' => 'terminee',
            'terminee_at' => now(),
        ]);

        return back()->with(
            'success',
            'Activité marquée comme terminée.'
        );
    }

    public function annuler(Activite $activite)
    {
        if ($activite->statut === 'terminee') {
            return back()->with(
                'error',
                'Une activité terminée ne peut pas être annulée.'
            );
        }

        if ($activite->statut === 'annulee') {
            return back()->with(
                'success',
                'Cette activité est déjà annulée.'
            );
        }

        $activite->update([
            'statut' => 'annulee',
        ]);

        return back()->with(
            'success',
            'Activité annulée.'
        );
    }
}
