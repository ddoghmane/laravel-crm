@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('page_header')
    <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-widest text-indigo-600">
                Espace de pilotage
            </p>

            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
                Bonjour {{ auth()->user()->name }} 👋
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Voici un aperçu de votre activité commerciale.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('prospects.create') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                <span class="text-lg">+</span>
                Nouveau prospect
            </a>

            <a href="{{ route('clients.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                <span class="text-lg">+</span>
                Nouveau client
            </a>
        </div>
    </div>
@endsection

@section('content')

{{-- Indicateurs principaux --}}
<div class="mb-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Total clients</p>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">
                    {{ $totalClients }}
                </p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-2xl text-indigo-600">
                ♙
            </div>
        </div>
        <p class="mt-4 text-xs text-slate-500">
            <span class="font-semibold text-indigo-600">+{{ $clientsCeMois }}</span>
            ajouté(s) ce mois-ci
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Total prospects</p>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">
                    {{ $totalProspects }}
                </p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-2xl text-violet-600">
                ◎
            </div>
        </div>
        <p class="mt-4 text-xs text-slate-500">
            <span class="font-semibold text-violet-600">+{{ $prospectsCeMois }}</span>
            ajouté(s) ce mois-ci
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Prospects actifs</p>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">
                    {{ $prospectsActifs }}
                </p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-2xl text-amber-600">
                ↗
            </div>
        </div>
        <p class="mt-4 text-xs text-slate-500">
            Nouveaux, contactés et en négociation
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Prospects perdus</p>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">
                    {{ $perdus }}
                </p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-2xl text-rose-600">
                ↘
            </div>
        </div>
        <p class="mt-4 text-xs text-slate-500">
            Opportunités clôturées sans conversion
        </p>
    </div>

</div>

{{-- Répartition commerciale --}}
<div class="mb-8 grid gap-6 xl:grid-cols-5">

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-3">
        <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Répartition des prospects
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    État actuel de votre portefeuille commercial
                </p>
            </div>

            <a href="{{ route('prospects.index') }}"
               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Voir les prospects →
            </a>
        </div>

        @php
            $totalStatuts = array_sum(array_column($prospectsParStatut, 'nombre'));
        @endphp

        <div class="mb-7 flex items-end justify-between">
            <div>
                <p class="text-4xl font-extrabold tracking-tight text-slate-900">
                    {{ $totalProspects }}
                </p>
                <p class="mt-1 text-sm text-slate-500">Prospects enregistrés</p>
            </div>

            <span class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700">
                Vue globale
            </span>
        </div>

        <div class="mb-7 flex h-3 overflow-hidden rounded-full bg-slate-100">
            @foreach ($prospectsParStatut as $statut)
                @if ($totalStatuts > 0 && $statut['nombre'] > 0)
                    <div
                        class="{{ $statut['couleur'] }} transition-all"
                        style="width: {{ ($statut['nombre'] / $totalStatuts) * 100 }}%"
                        title="{{ $statut['nom'] }} : {{ $statut['nombre'] }}">
                    </div>
                @endif
            @endforeach
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($prospectsParStatut as $statut)
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="h-2.5 w-2.5 rounded-full {{ $statut['couleur'] }}"></span>
                        <span class="text-sm text-slate-600">{{ $statut['nom'] }}</span>
                    </div>

                    <span class="text-sm font-bold text-slate-900">
                        {{ $statut['nombre'] }}
                    </span>
                </div>
            @endforeach
        </div>

        @if ($totalStatuts === 0)
            <p class="mt-6 rounded-xl bg-slate-50 p-4 text-center text-sm text-slate-500">
                Les statistiques apparaîtront dès l'enregistrement de vos premiers prospects.
            </p>
        @endif
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-slate-900">
                Activité commerciale
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Suivi de votre portefeuille
            </p>
        </div>

        <div class="space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <p class="text-sm font-medium text-slate-700">Nouveaux prospects</p>
                    <p class="mt-1 text-xs text-slate-400">À contacter</p>
                </div>
                <span class="text-xl font-bold text-blue-600">{{ $nouveaux }}</span>
            </div>

            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <p class="text-sm font-medium text-slate-700">Prospects contactés</p>
                    <p class="mt-1 text-xs text-slate-400">Premier échange effectué</p>
                </div>
                <span class="text-xl font-bold text-violet-600">{{ $contactes }}</span>
            </div>

            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <p class="text-sm font-medium text-slate-700">En négociation</p>
                    <p class="mt-1 text-xs text-slate-400">Discussions commerciales</p>
                </div>
                <span class="text-xl font-bold text-amber-600">{{ $negociation }}</span>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-700">Ajouts ce mois-ci</p>
                    <p class="mt-1 text-xs text-slate-400">Clients et prospects</p>
                </div>
                <span class="text-xl font-bold text-emerald-600">
                    {{ $clientsCeMois + $prospectsCeMois }}
                </span>
            </div>
        </div>
    </section>

</div>

{{-- Derniers clients et prospects --}}
<div class="grid gap-6 xl:grid-cols-2">

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 p-6">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Derniers clients</h2>
                <p class="mt-1 text-sm text-slate-500">Vos clients récemment ajoutés</p>
            </div>

            <a href="{{ route('clients.index') }}"
               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Tout voir →
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($clientsRecents as $client)
                <a href="{{ route('clients.show', $client) }}"
                   class="flex items-center gap-4 px-6 py-4 transition hover:bg-slate-50">
                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-indigo-50 text-sm font-bold text-indigo-700">
                        {{ strtoupper(substr($client->nom, 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-800">
                            {{ $client->nom }}
                        </p>
                        <p class="mt-1 truncate text-xs text-slate-500">
                            {{ $client->entreprise ?: $client->email }}
                        </p>
                    </div>

                    <span class="whitespace-nowrap text-xs text-slate-400">
                        {{ $client->created_at->format('d/m/Y') }}
                    </span>
                </a>
            @empty
                <div class="p-8 text-center">
                    <p class="text-sm font-medium text-slate-600">
                        Aucun client pour le moment
                    </p>
                    <a href="{{ route('clients.create') }}"
                       class="mt-3 inline-block text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                        Ajouter votre premier client →
                    </a>
                </div>
            @endforelse
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 p-6">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Derniers prospects</h2>
                <p class="mt-1 text-sm text-slate-500">Vos opportunités récentes</p>
            </div>

            <a href="{{ route('prospects.index') }}"
               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Tout voir →
            </a>
        </div>

        @php
            $badgeClasses = [
                'Nouveau' => 'bg-blue-50 text-blue-700',
                'Contacté' => 'bg-violet-50 text-violet-700',
                'En négociation' => 'bg-amber-50 text-amber-700',
                'Converti' => 'bg-emerald-50 text-emerald-700',
                'Perdu' => 'bg-rose-50 text-rose-700',
            ];
        @endphp

        <div class="divide-y divide-slate-100">
            @forelse ($prospectsRecents as $prospect)
                <a href="{{ route('prospects.show', $prospect) }}"
                   class="flex items-center gap-4 px-6 py-4 transition hover:bg-slate-50">
                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-violet-50 text-sm font-bold text-violet-700">
                        {{ strtoupper(substr($prospect->nom, 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-800">
                            {{ $prospect->nom }}
                        </p>
                        <p class="mt-1 truncate text-xs text-slate-500">
                            {{ $prospect->entreprise ?: $prospect->email }}
                        </p>
                    </div>

                    <span class="whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClasses[$prospect->statut] ?? 'bg-slate-100 text-slate-600' }}">
                        {{ $prospect->statut }}
                    </span>
                </a>
            @empty
                <div class="p-8 text-center">
                    <p class="text-sm font-medium text-slate-600">
                        Aucun prospect pour le moment
                    </p>
                    <a href="{{ route('prospects.create') }}"
                       class="mt-3 inline-block text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                        Ajouter votre premier prospect →
                    </a>
                </div>
            @endforelse
        </div>
    </section>

</div>

@endsection
