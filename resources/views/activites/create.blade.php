@extends('layouts.app')

@section('title', 'Nouvelle activité')
@section('breadcrumb', 'Nouvelle activité')

@section('content')

<div class="mb-8">
    <a href="{{ route('activites.index') }}"
       class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
        ← Retour aux activités
    </a>

    <p class="mb-2 mt-5 text-xs font-bold tracking-widest text-indigo-600">
        ORGANISATION COMMERCIALE
    </p>

    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">
        Nouvelle activité
    </h1>

    <p class="mt-2 text-sm text-slate-500">
        Programmez une action à réaliser pour un prospect ou un client.
    </p>
</div>

<div class="max-w-3xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-100 px-6 py-5">
        <h2 class="text-lg font-bold text-slate-900">Informations de l'activité</h2>
        <p class="mt-1 text-sm text-slate-500">
            Les champs marqués d'un astérisque sont obligatoires.
        </p>
    </div>

    <form method="POST" action="{{ route('activites.store') }}" class="space-y-6 p-6">
        @csrf

        {{-- Association --}}
        <div>
            <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-slate-700">
                Contact concerné
            </h3>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="prospect_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Prospect
                    </label>

                    <select id="prospect_id" name="prospect_id"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50">
                        <option value="">Aucun prospect</option>
                        @foreach ($prospects as $prospect)
                            <option value="{{ $prospect->id }}" @selected((string) old('prospect_id') === (string) $prospect->id)>
                                {{ $prospect->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="client_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Client
                    </label>

                    <select id="client_id" name="client_id"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50">
                        <option value="">Aucun client</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected((string) old('client_id') === (string) $client->id)>
                                {{ $client->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <p class="mt-2 text-xs text-slate-500">
                Choisissez un seul contact : prospect ou client, pas les deux.
            </p>
        </div>

        <div class="border-t border-slate-100"></div>

        {{-- Informations --}}
        <div>
            <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-slate-700">
                Détails de l'action
            </h3>

            <div class="space-y-5">
                <div>
                    <label for="titre" class="mb-2 block text-sm font-semibold text-slate-700">
                        Titre de l'activité *
                    </label>
                    <input type="text" id="titre" name="titre"
                           value="{{ old('titre') }}"
                           maxlength="255" required
                           placeholder="Ex. Relancer le prospect par téléphone"
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="type" class="mb-2 block text-sm font-semibold text-slate-700">
                            Type d'activité *
                        </label>
                        <select id="type" name="type" required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50">
                            <option value="">Sélectionner un type</option>
                            <option value="appel" @selected(old('type') === 'appel')>Appel</option>
                            <option value="email" @selected(old('type') === 'email')>E-mail</option>
                            <option value="rendez-vous" @selected(old('type') === 'rendez-vous')>Rendez-vous</option>
                            <option value="tache" @selected(old('type') === 'tache')>Tâche</option>
                        </select>
                    </div>

                    <div>
                        <label for="priorite" class="mb-2 block text-sm font-semibold text-slate-700">
                            Priorité *
                        </label>
                        <select id="priorite" name="priorite" required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50">
                            <option value="basse" @selected(old('priorite') === 'basse')>Basse</option>
                            <option value="normale" @selected(old('priorite', 'normale') === 'normale')>Normale</option>
                            <option value="haute" @selected(old('priorite') === 'haute')>Haute</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="date_echeance" class="mb-2 block text-sm font-semibold text-slate-700">
                        Date et heure prévues *
                    </label>
                    <input type="datetime-local" id="date_echeance" name="date_echeance"
                           value="{{ old('date_echeance') }}"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50">
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                        Description complémentaire
                    </label>
                    <textarea id="description" name="description" rows="4" maxlength="5000"
                              placeholder="Précisez le contexte ou les informations utiles..."
                              class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-6 sm:flex-row">
            <a href="{{ route('activites.index') }}"
               class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Annuler
            </a>

            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700">
                Enregistrer l'activité
            </button>
        </div>
    </form>
</div>

@endsection
