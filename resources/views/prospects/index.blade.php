@extends('layouts.app')

@section('title', 'Prospects')
@section('breadcrumb', 'Prospects')

@section('content')

@php
    $statusClasses = [
        'Nouveau' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        'Contacté' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'En négociation' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        'Perdu' => 'bg-red-50 text-red-700 ring-red-600/20',
        'Converti' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    ];

    $avatarColors = [
        'bg-indigo-100 text-indigo-700',
        'bg-violet-100 text-violet-700',
        'bg-sky-100 text-sky-700',
        'bg-emerald-100 text-emerald-700',
        'bg-amber-100 text-amber-700',
    ];
@endphp

{{-- En-tête --}}
<div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
    <div>
        <p class="mb-2 text-xs font-bold tracking-widest text-indigo-600">
            DÉVELOPPEMENT COMMERCIAL
        </p>

        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
            Mes prospects
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Suivez vos opportunités commerciales et développez votre portefeuille clients.
        </p>
    </div>

    <a href="{{ route('prospects.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">
        <span class="text-lg">+</span>
        Nouveau prospect
    </a>
</div>

{{-- Messages --}}
@if (session('success'))
    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
        <p class="mb-2 font-semibold">Une erreur est survenue :</p>

        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- Indicateurs --}}
<div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-5">

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Total prospects</p>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-lg text-indigo-600">◎</span>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $totalProspects }}</p>
        <p class="mt-1 text-xs text-slate-400">Portefeuille commercial</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Nouveaux</p>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-lg text-blue-600">✦</span>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-blue-600">{{ $nouveaux }}</p>
        <p class="mt-1 text-xs text-slate-400">À prendre en charge</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Contactés</p>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-lg text-amber-600">↗</span>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-amber-600">{{ $contactes }}</p>
        <p class="mt-1 text-xs text-slate-400">Premier échange effectué</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">En négociation</p>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-lg text-violet-600">⇄</span>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-violet-600">{{ $negociation }}</p>
        <p class="mt-1 text-xs text-slate-400">Opportunités en cours</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Perdus</p>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-lg text-red-600">↘</span>
        </div>
        <p class="mt-4 text-3xl font-extrabold text-red-600">{{ $perdus }}</p>
        <p class="mt-1 text-xs text-slate-400">Opportunités non abouties</p>
    </div>

</div>

{{-- Tableau des prospects --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Liste des prospects</h2>
            <p class="mt-1 text-sm text-slate-500">
                Consultez et gérez vos opportunités commerciales.
            </p>
        </div>

        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('prospects.index') }}" class="flex gap-2">
                <label for="statut" class="sr-only">Filtrer par statut</label>
                <select
                    id="statut"
                    name="statut"
                    class="min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50"
                >
                    <option value="">Tous les statuts</option>
                    @foreach (['Nouveau', 'Contacté', 'En négociation', 'Converti', 'Perdu'] as $statut)
                        <option value="{{ $statut }}" @selected($statutSelectionne === $statut)>
                            {{ $statut }}
                        </option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                >
                    Filtrer
                </button>
            </form>

            <div class="relative w-full sm:w-64">
                <input
                    id="searchInput"
                    type="search"
                    placeholder="Rechercher un prospect..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
                >
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">⌕</span>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1050px] text-left">
            <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-6 py-4">Prospect</th>
                    <th class="px-6 py-4">Entreprise</th>
                    <th class="px-6 py-4">Coordonnées</th>
                    <th class="px-6 py-4">Statut commercial</th>
                    <th class="px-6 py-4">Date d'ajout</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($prospects as $prospect)
                    <tr class="prospect-row transition hover:bg-slate-50/80">

                        {{-- Identité --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl font-bold {{ $avatarColors[$loop->index % count($avatarColors)] }}">
                                    {{ mb_strtoupper(mb_substr($prospect->nom, 0, 1)) }}
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        {{ $prospect->nom }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Prospect #{{ $prospect->id }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        {{-- Entreprise --}}
                        <td class="px-6 py-4">
                            @if ($prospect->entreprise)
                                <span class="inline-flex rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                                    {{ $prospect->entreprise }}
                                </span>
                            @else
                                <span class="text-sm text-slate-400">Non renseignée</span>
                            @endif
                        </td>

                        {{-- Coordonnées --}}
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-slate-700">
                                {{ $prospect->email }}
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                {{ $prospect->telephone ?: 'Téléphone non renseigné' }}
                            </p>
                        </td>

                        {{-- Statut --}}
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $statusClasses[$prospect->statut] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{ $prospect->statut }}
                            </span>

                            @if ($prospect->client_id)
                                <p class="mt-2 text-xs font-medium text-emerald-700">
                                    Client associé
                                </p>
                            @endif
                        </td>

                        {{-- Date --}}
                        <td class="px-6 py-4">
                            <p class="text-sm text-slate-600">
                                {{ $prospect->created_at->format('d/m/Y') }}
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                {{ $prospect->created_at->format('H:i') }}
                            </p>

                            @if ($prospect->converted_at)
                                <p class="mt-2 text-xs font-medium text-emerald-700">
                                    Converti le {{ $prospect->converted_at->format('d/m/Y') }}
                                </p>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">

                                <a href="{{ route('prospects.show', $prospect) }}"
                                   class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                    Voir
                                </a>

                                @if ($prospect->statut !== 'Converti' && !$prospect->client_id)

                                    <a href="{{ route('prospects.edit', $prospect) }}"
                                       class="rounded-lg border border-indigo-100 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                                        Modifier
                                    </a>

                                    <form method="POST"
                                          action="{{ route('prospects.convert', $prospect) }}"
                                          onsubmit="return confirm('Convertir ce prospect en client ? Le prospect sera conservé dans l’historique du CRM.');">
                                        @csrf
                                        <button type="submit"
                                                class="rounded-lg border border-emerald-100 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                                            Convertir
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('prospects.destroy', $prospect) }}"
                                          onsubmit="return confirm('Supprimer définitivement ce prospect ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-red-100 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                            Supprimer
                                        </button>
                                    </form>

                                @elseif ($prospect->client_id)

                                    <a href="{{ route('clients.show', $prospect->client_id) }}"
                                       class="rounded-lg border border-emerald-100 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                                        Voir le client
                                    </a>

                                    <span class="text-xs font-medium text-slate-400">
                                        Historique conservé
                                    </span>

                                @else

                                    <span class="text-xs font-medium text-slate-400">
                                        Prospect converti
                                    </span>

                                @endif

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-2xl text-indigo-500">
                                ◎
                            </div>
                            <p class="mt-4 font-semibold text-slate-700">
                                Aucun prospect enregistré
                            </p>
                            <p class="mt-2 text-sm text-slate-400">
                                Commencez par ajouter votre premier prospect.
                            </p>
                            <a href="{{ route('prospects.create') }}"
                               class="mt-5 inline-flex rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                Ajouter un prospect
                            </a>
                        </td>
                    </tr>
                @endforelse

                <tr id="noSearchResult" class="hidden">
                    <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                        Aucun prospect ne correspond à votre recherche.
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    {{-- Pied du tableau --}}
    <div class="flex flex-col gap-2 border-t border-slate-100 bg-slate-50/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-slate-500">
            <span class="font-semibold text-slate-700">{{ $prospects->count() }}</span>
            prospect(s) affiché(s)
        </p>
        <p class="text-xs text-slate-400">
            CRM Nova Pro · Gestion commerciale
        </p>
    </div>

</div>

{{-- Recherche --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('.prospect-row');
    const noResult = document.getElementById('noSearchResult');

    if (!searchInput) {
        return;
    }

    searchInput.addEventListener('input', function () {
        const value = this.value.trim().toLocaleLowerCase('fr');
        let visibleCount = 0;

        rows.forEach(function (row) {
            const matches = row.textContent.toLocaleLowerCase('fr').includes(value);

            row.classList.toggle('hidden', !matches);

            if (matches) {
                visibleCount++;
            }
        });

        if (noResult) {
            noResult.classList.toggle('hidden', visibleCount !== 0 || rows.length === 0);
        }
    });
});
</script>

@endsection
