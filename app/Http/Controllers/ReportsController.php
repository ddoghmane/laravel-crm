<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Prospect;

class ReportsController extends Controller
{
    public function index()
    {
        $totalClients = Client::count();
        $totalProspects = Prospect::count();

        $nouveaux = Prospect::where('statut', 'Nouveau')->count();
        $contactes = Prospect::where('statut', 'Contacté')->count();
        $negociation = Prospect::where('statut', 'En négociation')->count();
        $perdus = Prospect::where('statut', 'Perdu')->count();

        $prospectsActifs = $nouveaux + $contactes + $negociation;

        $statuts = [
            [
                'label' => 'Nouveaux',
                'count' => $nouveaux,
                'color' => 'bg-blue-500',
                'text' => 'text-blue-700',
                'background' => 'bg-blue-50',
            ],
            [
                'label' => 'Contactés',
                'count' => $contactes,
                'color' => 'bg-cyan-500',
                'text' => 'text-cyan-700',
                'background' => 'bg-cyan-50',
            ],
            [
                'label' => 'En négociation',
                'count' => $negociation,
                'color' => 'bg-violet-500',
                'text' => 'text-violet-700',
                'background' => 'bg-violet-50',
            ],
            [
                'label' => 'Perdus',
                'count' => $perdus,
                'color' => 'bg-rose-500',
                'text' => 'text-rose-700',
                'background' => 'bg-rose-50',
            ],
        ];

        foreach ($statuts as &$statut) {
            $statut['percentage'] = $totalProspects > 0
                ? round(($statut['count'] / $totalProspects) * 100)
                : 0;
        }
        unset($statut);

        $clientsRecents = Client::latest()->take(5)->get();
        $prospectsRecents = Prospect::latest()->take(5)->get();

        return view('rapports', compact(
            'totalClients',
            'totalProspects',
            'prospectsActifs',
            'perdus',
            'statuts',
            'clientsRecents',
            'prospectsRecents'
        ));
    }
}
