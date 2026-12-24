@extends('layouts.app')

@section('title', 'Rapports')
@section('breadcrumb', 'Rapports')

@section('page_header')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-sm font-semibold text-indigo-600">ANALYSE COMMERCIALE</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-800">Rapports & statistiques</h1>
        <p class="mt-2 text-sm text-slate-500">Une vue d'ensemble de votre activité commerciale réelle.</p>
    </div>
    <div class="inline-flex items-center gap-2 self-start rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
        Données en direct
    </div>
</div>
@endsection

@section('content')
<div class="space-y-7">

    {{-- Indicateurs principaux --}}
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600">♙</div>
                <span class="text-xs font-semibold text-slate-400">CLIENTS</span>
            </div>
            <p class="mt-5 text-3xl font-bold text-slate-800">{{ $totalClients }}</p>
            <p class="mt-1 text-sm text-slate-500">Clients enregistrés</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">◎</div>
                <span class="text-xs font-semibold text-slate-400">PROSPECTS</span>
            </div>
            <p class="mt-5 text-3xl font-bold text-slate-800">{{ $totalProspects }}</p>
            <p class="mt-1 text-sm text-slate-500">Prospects actuellement suivis</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-600">↗</div>
                <span class="text-xs font-semibold text-slate-400">ACTIFS</span>
            </div>
            <p class="mt-5 text-3xl font-bold text-emerald-600">{{ $prospectsActifs }}</p>
            <p class="mt-1 text-sm text-slate-500">À suivre ou à relancer</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-xl text-rose-600">↘</div>
                <span class="text-xs font-semibold text-slate-400">PERDUS</span>
            </div>
            <p class="mt-5 text-3xl font-bold text-rose-600">{{ $perdus }}</p>
            <p class="mt-1 text-sm text-slate-500">Opportunités perdues</p>
        </div>

    </div>

    {{-- Répartition des prospects --}}
    <div class="grid gap-6 xl:grid-cols-5">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-3">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Répartition des prospects</h2>
                    <p class="mt-1 text-sm text-slate-500">Distribution selon leur statut actuel.</p>
                </div>
                <span class="rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700">
                    {{ $totalProspects }} au total
                </span>
            </div>

            <div class="mt-8 space-y-6">
                @forelse ($statuts as $statut)
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full {{ $statut['color'] }}"></span>
                                <span class="text-sm font-semibold text-slate-700">{{ $statut['label'] }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-bold text-slate-800">{{ $statut['count'] }}</span>
                                <span class="ml-1 text-xs text-slate-400">({{ $statut['percentage'] }} %)</span>
                            </div>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $statut['color'] }} transition-all duration-500"
                                 style="width: {{ $statut['percentage'] }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-slate-500">Aucune donnée disponible.</p>
                @endforelse
            </div>
        </div>

        {{-- Synthèse --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
            <h2 class="text-lg font-bold text-slate-800">Synthèse commerciale</h2>
            <p class="mt-1 text-sm text-slate-500">État actuel du portefeuille.</p>

            <div class="mt-6 space-y-4">
                <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                    <span class="text-sm text-slate-600">Clients</span>
                    <span class="text-lg font-bold text-slate-800">{{ $totalClients }}</span>
                </div>
                <div class="flex items-center justify-between rounded-xl bg-emerald-50 p-4">
                    <span class="text-sm text-emerald-700">Prospects actifs</span>
                    <span class="text-lg font-bold text-emerald-700">{{ $prospectsActifs }}</span>
                </div>
                <div class="flex items-center justify-between rounded-xl bg-rose-50 p-4">
                    <span class="text-sm text-rose-700">Prospects perdus</span>
                    <span class="text-lg font-bold text-rose-700">{{ $perdus }}</span>
                </div>
            </div>

            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
                <p class="text-sm font-semibold text-amber-800">À propos des indicateurs</p>
                <p class="mt-2 text-xs leading-5 text-amber-700">
                    Le CRM ne possède pas encore de données de ventes ou d'historique des conversions.
                    Aucun chiffre d'affaires ni taux de conversion n'est donc estimé ici.
                </p>
            </div>
        </div>
    </div>

    {{-- Derniers enregistrements --}}
    <div class="grid gap-6 xl:grid-cols-2">

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div>
                    <h2 class="font-bold text-slate-800">Derniers clients</h2>
                    <p class="mt-1 text-xs text-slate-500">Les cinq derniers enregistrements.</p>
                </div>
                <a href="{{ route('clients.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">Tout voir →</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($clientsRecents as $client)
                    <a href="{{ route('clients.show', $client) }}" class="flex items-center gap-3 px-6 py-4 transition hover:bg-slate-50">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 font-bold text-indigo-700">
                            {{ strtoupper(substr($client->nom, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $client->nom }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $client->entreprise ?: $client->email }}</p>
                        </div>
                        <span class="text-xs text-slate-400">{{ $client->created_at?->format('d/m/Y') }}</span>
                    </a>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-slate-500">Aucun client enregistré.</p>
                @endforelse
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div>
                    <h2 class="font-bold text-slate-800">Derniers prospects</h2>
                    <p class="mt-1 text-xs text-slate-500">Les cinq derniers enregistrements.</p>
                </div>
                <a href="{{ route('prospects.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">Tout voir →</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($prospectsRecents as $prospect)
                    <a href="{{ route('prospects.show', $prospect) }}" class="flex items-center gap-3 px-6 py-4 transition hover:bg-slate-50">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-100 font-bold text-cyan-700">
                            {{ strtoupper(substr($prospect->nom, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $prospect->nom }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $prospect->entreprise ?: $prospect->email }}</p>
                        </div>
                        <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">{{ $prospect->statut }}</span>
                    </a>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-slate-500">Aucun prospect enregistré.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
