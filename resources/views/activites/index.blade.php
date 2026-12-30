@extends('layouts.app')

@section('title', 'Activités')
@section('breadcrumb', 'Activités')

@section('content')

@php
    $statuts = [
        'a_faire' => 'À faire',
        'terminee' => 'Terminée',
        'annulee' => 'Annulée',
    ];

    $statutClasses = [
        'a_faire' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        'terminee' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'annulee' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
    ];

    $prioriteClasses = [
        'basse' => 'bg-slate-100 text-slate-600',
        'normale' => 'bg-amber-50 text-amber-700',
        'haute' => 'bg-red-50 text-red-700',
    ];

    $types = [
        'appel' => 'Appel',
        'email' => 'E-mail',
        'rendez-vous' => 'Rendez-vous',
        'tache' => 'Tâche',
    ];
@endphp

<div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
    <div>
        <p class="mb-2 text-xs font-bold tracking-widest text-indigo-600">
            ORGANISATION COMMERCIALE
        </p>

        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
            Mes activités
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Planifiez vos actions et gardez le contrôle de votre suivi commercial.
        </p>
    </div>

    <a href="{{ route('activites.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">
        <span class="text-lg">+</span>
        Nouvelle activité
    </a>
</div>

{{-- Indicateurs --}}
<div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-5">

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Total activités</p>
        <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $totalActivites }}</p>
        <p class="mt-1 text-xs text-slate-400">Toutes les activités</p>
    </div>

    <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">À faire</p>
        <p class="mt-4 text-3xl font-extrabold text-blue-600">{{ $aFaire }}</p>
        <p class="mt-1 text-xs text-slate-400">Actions en attente</p>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Terminées</p>
        <p class="mt-4 text-3xl font-extrabold text-emerald-600">{{ $terminees }}</p>
        <p class="mt-1 text-xs text-slate-400">Actions réalisées</p>
    </div>

    <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">En retard</p>
        <p class="mt-4 text-3xl font-extrabold text-red-600">{{ $enRetard }}</p>
        <p class="mt-1 text-xs text-slate-400">Échéance dépassée</p>
    </div>

    <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Aujourd'hui</p>
        <p class="mt-4 text-3xl font-extrabold text-amber-600">{{ $aujourdhui }}</p>
        <p class="mt-1 text-xs text-slate-400">À traiter aujourd'hui</p>
    </div>

</div>

{{-- Liste --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="flex flex-col gap-4 border-b border-slate-100 p-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Suivi des activités</h2>
            <p class="mt-1 text-sm text-slate-500">
                Retrouvez vos appels, e-mails, rendez-vous et tâches.
            </p>
        </div>

        <form method="GET" action="{{ route('activites.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <select name="statut"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm text-slate-700 outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50">
                <option value="">Tous les statuts</option>
                @foreach ($statuts as $valeur => $libelle)
                    <option value="{{ $valeur }}" @selected($statutSelectionne === $valeur)>
                        {{ $libelle }}
                    </option>
                @endforeach
            </select>

            <select name="priorite"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm text-slate-700 outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50">
                <option value="">Toutes les priorités</option>
                <option value="basse" @selected($prioriteSelectionnee === 'basse')>Basse</option>
                <option value="normale" @selected($prioriteSelectionnee === 'normale')>Normale</option>
                <option value="haute" @selected($prioriteSelectionnee === 'haute')>Haute</option>
            </select>

            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Filtrer
            </button>

            @if ($statutSelectionne || $prioriteSelectionnee)
                <a href="{{ route('activites.index') }}"
                   class="rounded-xl border border-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Réinitialiser
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[950px] text-left">
            <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-6 py-4">Activité</th>
                    <th class="px-6 py-4">Contact associé</th>
                    <th class="px-6 py-4">Échéance</th>
                    <th class="px-6 py-4">Priorité</th>
                    <th class="px-6 py-4">Statut</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($activites as $activite)
                    @php
                        $enRetard = $activite->statut === 'a_faire'
                            && $activite->date_echeance->isPast();

                        $contact = $activite->prospect ?? $activite->client;
                        $typeContact = $activite->prospect ? 'Prospect' : 'Client';
                    @endphp

                    <tr class="transition hover:bg-slate-50/80">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">
                                {{ $activite->titre }}
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                {{ $types[$activite->type] ?? ucfirst($activite->type) }}
                                · Activité #{{ $activite->id }}
                            </p>
                            @if ($activite->description)
                                <p class="mt-2 max-w-xs truncate text-xs text-slate-500">
                                    {{ $activite->description }}
                                </p>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if ($contact)
                                <p class="text-sm font-semibold text-slate-700">
                                    {{ $contact->nom }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $typeContact }}
                                </p>
                            @else
                                <span class="text-sm text-slate-400">Contact indisponible</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <p class="text-sm font-medium {{ $enRetard ? 'text-red-600' : 'text-slate-700' }}">
                                {{ $activite->date_echeance->format('d/m/Y') }}
                            </p>
                            <p class="mt-1 text-xs {{ $enRetard ? 'font-semibold text-red-500' : 'text-slate-400' }}">
                                {{ $activite->date_echeance->format('H:i') }}
                                @if ($enRetard)
                                    · En retard
                                @endif
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-lg px-3 py-1.5 text-xs font-semibold {{ $prioriteClasses[$activite->priorite] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ ucfirst($activite->priorite) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-lg px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $statutClasses[$activite->statut] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $statuts[$activite->statut] ?? $activite->statut }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                @if ($activite->statut === 'a_faire')
                                    <form method="POST" action="{{ route('activites.terminer', $activite) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                                            Terminer
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('activites.annuler', $activite) }}"
                                          onsubmit="return confirm('Annuler cette activité ?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                            Annuler
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Aucune action</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-2xl text-indigo-600">
                                ◎
                            </div>
                            <h3 class="mt-4 font-bold text-slate-800">
                                Aucune activité trouvée
                            </h3>
                            <p class="mt-2 text-sm text-slate-500">
                                Créez une activité pour organiser votre suivi commercial.
                            </p>
                            <a href="{{ route('activites.create') }}"
                               class="mt-5 inline-flex rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                                Créer une activité
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-100 px-6 py-4">
        <p class="text-xs text-slate-400">
            {{ $activites->count() }} activité(s) affichée(s)
        </p>
    </div>
</div>

@endsection
