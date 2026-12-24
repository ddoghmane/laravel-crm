@extends('layouts.app')

@section('title', 'Modifier un prospect')
@section('breadcrumb', 'Modifier un prospect')

@section('content')

@php
    $statusClasses = [
        'Nouveau' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        'Contacté' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'En négociation' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        'Perdu' => 'bg-red-50 text-red-700 ring-red-600/20',
        'Converti' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    ];
@endphp

<div class="mx-auto max-w-5xl space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                <a href="{{ route('prospects.index') }}" class="hover:text-indigo-600">Prospects</a>
                <span>/</span>
                <span class="text-slate-600">Modification</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                Modifier le prospect
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Actualisez les informations et le suivi de votre contact.
            </p>
        </div>

        <a href="{{ route('prospects.show', $prospect) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
            ← Consulter la fiche
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 bg-gradient-to-r from-indigo-50 via-white to-violet-50 px-6 py-7 sm:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-xl font-bold text-indigo-700">
                    {{ strtoupper(substr($prospect->nom, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h2 class="truncate text-lg font-bold text-slate-800">{{ $prospect->nom }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $prospect->email }}</p>
                </div>
                <div class="sm:ml-auto">
                    <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $statusClasses[$prospect->statut] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                        {{ $prospect->statut }}
                    </span>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="mx-6 mt-6 rounded-xl border border-red-200 bg-red-50 p-4 sm:mx-8">
                <p class="mb-2 text-sm font-bold text-red-700">Certains champs nécessitent votre attention :</p>
                <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('prospects.update', $prospect) }}" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="mb-7">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700">Coordonnées</h3>
                <p class="mt-1 text-sm text-slate-400">Modifiez les informations de votre contact.</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">

                <div>
                    <label for="nom" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <input id="nom" name="nom" type="text" required maxlength="255"
                           value="{{ old('nom', $prospect->nom) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100 @error('nom') border-red-400 @enderror">
                    @error('nom')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                        Adresse e-mail <span class="text-red-500">*</span>
                    </label>
                    <input id="email" name="email" type="email" required maxlength="255"
                           value="{{ old('email', $prospect->email) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100 @error('email') border-red-400 @enderror">
                    @error('email')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="telephone" class="mb-2 block text-sm font-semibold text-slate-700">Téléphone</label>
                    <input id="telephone" name="telephone" type="text" maxlength="30"
                           value="{{ old('telephone', $prospect->telephone) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                </div>

                <div>
                    <label for="entreprise" class="mb-2 block text-sm font-semibold text-slate-700">Entreprise</label>
                    <input id="entreprise" name="entreprise" type="text" maxlength="255"
                           value="{{ old('entreprise', $prospect->entreprise) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                </div>

            </div>

            <div class="my-8 border-t border-slate-100"></div>

            <div class="mb-5">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700">Suivi commercial</h3>
                <p class="mt-1 text-sm text-slate-400">Faites évoluer le statut de cette opportunité.</p>
            </div>

            <div class="max-w-xl">
                <label for="statut" class="mb-2 block text-sm font-semibold text-slate-700">
                    Statut du prospect <span class="text-red-500">*</span>
                </label>
                <select id="statut" name="statut" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                    @foreach (['Nouveau', 'Contacté', 'En négociation', 'Perdu'] as $statut)
                        <option value="{{ $statut }}" @selected(old('statut', $prospect->statut) === $statut)>
                            {{ $statut }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mt-9 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('prospects.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Annuler
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                    Enregistrer les modifications <span>→</span>
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
