@extends('layouts.app')

@section('title', 'Clients')
@section('breadcrumb', 'Clients')

@section('content')

{{-- En-tête --}}
<div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
    <div>
        <p class="mb-2 text-xs font-bold tracking-widest text-indigo-600">
            GESTION COMMERCIALE
        </p>

        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
            Mes clients
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Gérez vos clients, leurs coordonnées et leurs entreprises.
        </p>
    </div>

    <a href="{{ route('clients.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
        <span class="text-xl leading-none">+</span>
        Ajouter un client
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

{{-- Statistiques --}}
<div class="mb-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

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
            Ensemble des clients enregistrés
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Nouveaux aujourd'hui</p>
                <p class="mt-3 text-3xl font-extrabold text-emerald-600">
                    {{ $newClients }}
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-2xl text-emerald-600">
                +
            </div>
        </div>

        <p class="mt-4 text-xs text-slate-500">
            Clients ajoutés aujourd'hui
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:col-span-2 xl:col-span-1">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Entreprises représentées</p>
                <p class="mt-3 text-3xl font-extrabold text-violet-600">
                    {{ $entreprises }}
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-2xl text-violet-600">
                ▦
            </div>
        </div>

        <p class="mt-4 text-xs text-slate-500">
            Entreprises distinctes dans votre portefeuille
        </p>
    </div>

</div>

{{-- Tableau des clients --}}
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Barre de recherche --}}
    <div class="flex flex-col justify-between gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-lg font-bold text-slate-900">
                Liste des clients
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ $totalClients }} client(s) dans votre portefeuille
            </p>
        </div>

        <div class="relative w-full sm:max-w-xs">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                ⌕
            </span>

            <input
                id="searchInput"
                type="search"
                placeholder="Rechercher un client..."
                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-50"
            >
        </div>
    </div>

    {{-- Tableau --}}
    <div class="overflow-x-auto">
        <table class="w-full min-w-[850px] text-left">

            <thead class="bg-slate-50">
                <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                    <th class="px-6 py-4">Client</th>
                    <th class="px-6 py-4">Entreprise</th>
                    <th class="px-6 py-4">Coordonnées</th>
                    <th class="px-6 py-4">Inscription</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody id="clientsTable" class="divide-y divide-slate-100">

                @forelse ($clients as $client)

                    @php
                        $avatarColors = [
                            ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-700'],
                            ['bg' => 'bg-violet-100', 'text' => 'text-violet-700'],
                            ['bg' => 'bg-blue-100', 'text' => 'text-blue-700'],
                            ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700'],
                            ['bg' => 'bg-amber-100', 'text' => 'text-amber-700'],
                        ];

                        $avatar = $avatarColors[$loop->index % count($avatarColors)];
                    @endphp

                    <tr class="client-row transition hover:bg-slate-50">

                        {{-- Identité --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full {{ $avatar['bg'] }} text-sm font-bold {{ $avatar['text'] }}">
                                    {{ mb_strtoupper(mb_substr($client->nom, 0, 1)) }}
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        {{ $client->nom }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Client #{{ $client->id }}
                                    </p>

                                    @if ($client->prospect)
                                        <p class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-emerald-700">
                                            <span>✓</span>
                                            Issu d'un prospect
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Entreprise --}}
                        <td class="px-6 py-4">
                            @if ($client->entreprise)
                                <span class="inline-flex items-center rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700">
                                    {{ $client->entreprise }}
                                </span>
                            @else
                                <span class="text-sm text-slate-400">Non renseignée</span>
                            @endif
                        </td>

                        {{-- Coordonnées --}}
                        <td class="px-6 py-4">
                            <p class="text-sm text-slate-700">
                                {{ $client->email }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $client->telephone ?: 'Téléphone non renseigné' }}
                            </p>
                        </td>

                        {{-- Date --}}
                        <td class="px-6 py-4">
                            <span class="text-sm text-slate-600">
                                {{ $client->created_at->format('d/m/Y') }}
                            </span>

                            @if ($client->prospect)
                                <p class="mt-2 text-xs text-emerald-700">
                                    Conversion d'un prospect
                                </p>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">

                                <a href="{{ route('clients.show', $client) }}"
                                   title="Consulter"
                                   class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                    Voir
                                </a>

                                <a href="{{ route('clients.edit', $client) }}"
                                   title="Modifier"
                                   class="rounded-lg border border-violet-100 bg-violet-50 px-3 py-2 text-xs font-semibold text-violet-700 transition hover:bg-violet-100">
                                    Modifier
                                </a>

                                @if (!$client->prospect)
                                    <form
                                        method="POST"
                                        action="{{ route('clients.destroy', $client) }}"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Supprimer"
                                            class="rounded-lg border border-rose-100 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-100"
                                        >
                                            Supprimer
                                        </button>
                                    </form>
                                @else
                                    <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-medium text-slate-500">
                                        Historique protégé
                                    </span>
                                @endif

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-2xl text-slate-400">
                                ♙
                            </div>

                            <p class="font-semibold text-slate-700">
                                Aucun client enregistré
                            </p>

                            <p class="mt-2 text-sm text-slate-500">
                                Commencez par ajouter votre premier client.
                            </p>

                            <a href="{{ route('clients.create') }}"
                               class="mt-5 inline-flex rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                + Ajouter un client
                            </a>
                        </td>
                    </tr>

                @endforelse

                <tr id="noSearchResult" class="hidden">
                    <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                        Aucun client ne correspond à votre recherche.
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    {{-- Pied de tableau --}}
    @if ($totalClients > 0)
        <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">
            <p class="text-xs text-slate-500">
                Affichage de <strong class="text-slate-700">{{ $clients->count() }}</strong>
                client(s) sur <strong class="text-slate-700">{{ $totalClients }}</strong>
                enregistré(s).
            </p>
        </div>
    @endif

</section>

{{-- Recherche instantanée --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('.client-row');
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
