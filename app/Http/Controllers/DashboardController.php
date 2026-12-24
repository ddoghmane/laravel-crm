<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Prospect;

class DashboardController extends Controller
{
    public function index()
    {
        $totalClients = Client::count();
        $totalProspects = Prospect::count();

        $clientsCeMois = Client::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $prospectsCeMois = Prospect::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $nouveaux = Prospect::where('statut', 'Nouveau')->count();
        $contactes = Prospect::where('statut', 'Contacté')->count();
        $negociation = Prospect::where('statut', 'En négociation')->count();
        $convertis = Prospect::where('statut', 'Converti')->count();
        $perdus = Prospect::where('statut', 'Perdu')->count();

        $prospectsActifs = $nouveaux + $contactes + $negociation;

        $prospectsParStatut = [
            [
                'nom' => 'Nouveaux',
                'nombre' => $nouveaux,
                'couleur' => 'bg-blue-500',
            ],
            [
                'nom' => 'Contactés',
                'nombre' => $contactes,
                'couleur' => 'bg-violet-500',
            ],
            [
                'nom' => 'En négociation',
                'nombre' => $negociation,
                'couleur' => 'bg-amber-500',
            ],
            [
                'nom' => 'Convertis (statut enregistré)',
                'nombre' => $convertis,
                'couleur' => 'bg-emerald-500',
            ],
            [
                'nom' => 'Perdus',
                'nombre' => $perdus,
                'couleur' => 'bg-rose-500',
            ],
        ];

        $clientsRecents = Client::latest()->take(5)->get();
        $prospectsRecents = Prospect::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalClients',
            'totalProspects',
            'clientsCeMois',
            'prospectsCeMois',
            'nouveaux',
            'contactes',
            'negociation',
            'convertis',
            'perdus',
            'prospectsActifs',
            'prospectsParStatut',
            'clientsRecents',
            'prospectsRecents'
        ));
    }
}
