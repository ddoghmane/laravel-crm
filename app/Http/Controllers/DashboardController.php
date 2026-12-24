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

        $clientsRecents = Client::latest()
            ->take(5)
            ->get();

        $prospectsRecents = Prospect::latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalClients',
            'totalProspects',
            'clientsRecents',
            'prospectsRecents'
        ));
    }
}
