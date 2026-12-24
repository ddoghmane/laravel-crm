@extends('layouts.app')

@section('title', 'Nouveau prospect')
@section('breadcrumb', 'Nouveau prospect')

@section('content')

<div class="mx-auto max-w-5xl space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                <a href="{{ route('prospects.index') }}" class="hover:text-indigo-600">Prospects</a>
                <span>/</span>
                <span class="text-slate-600">Nouveau</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                Ajouter un prospect
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Enregistrez une nouvelle opportunité et enrichissez votre portefeuille commercial.
            </p>
        </div>

        <a href="{{ route('prospects.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
            <span>←</span> Retour aux prospects
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 bg-gradient-to-r from-indigo-50 via-white to-violet-50 px-6 py-7 sm:px-8">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl text-indigo-600">
                    +
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Informations du prospect</h2>
                    <p class="mt-1 text-sm text-slate-500">Renseignez les coordonnées et le statut commercial.</p>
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

        <form method="POST" action="{{ route('prospects.store') }}" class="p-6 sm:p-8">
            @csrf

            <div class="mb-7">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700">Coordonnées</h3>
                <p class="mt-1 text-sm text-slate-400">Les informations principales de votre contact.</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">

                <div>
                    <label for="nom" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <input id="nom" name="nom" type="text" required maxlength="255"
                           value="{{ old('nom') }}"
                           placeholder="Ex. : Jean Dupont"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100 @error('nom') border-red-400 @enderror">
                    @error('nom')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                        Adresse e-mail <span class="text-red-500">*</span>
                    </label>
                    <input id="email" name="email" type="email" required maxlength="255"
                           value="{{ old('email') }}"
                           placeholder="contact@exemple.fr"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100 @error('email') border-red-400 @enderror">
                    @error('email')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="telephone" class="mb-2 block text-sm font-semibold text-slate-700">Téléphone</label>
                    <input id="telephone" name="telephone" type="text" maxlength="30"
                           value="{{ old('telephone') }}"
                           placeholder="Ex. : 06 12 34 56 78"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                    <p class="mt-2 text-xs text-slate-400">Champ facultatif.</p>
                </div>

                <div>
                    <label for="entreprise" class="mb-2 block text-sm font-semibold text-slate-700">Entreprise</label>
                    <input id="entreprise" name="entreprise" type="text" maxlength="255"
                           value="{{ old('entreprise') }}"
                           placeholder="Nom de l'entreprise"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                    <p class="mt-2 text-xs text-slate-400">Champ facultatif.</p>
                </div>

            </div>

            <div class="my-8 border-t border-slate-100"></div>

            <div class="mb-5">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700">Suivi commercial</h3>
                <p class="mt-1 text-sm text-slate-400">Définissez la situation actuelle de cette opportunité.</p>
            </div>

            <div class="max-w-xl">
                <label for="statut" class="mb-2 block text-sm font-semibold text-slate-700">
                    Statut du prospect <span class="text-red-500">*</span>
                </label>
                <select id="statut" name="statut" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                    @foreach (['Nouveau', 'Contacté', 'En négociation', 'Perdu'] as $statut)
                        <option value="{{ $statut }}" @selected(old('statut', 'Nouveau') === $statut)>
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
                    Enregistrer le prospect <span>→</span>
                </button>
            </div>

            <p class="mt-4 text-xs text-slate-400">
                <span class="text-red-500">*</span> Champs obligatoires.
            </p>
        </form>
    </div>

</div>

@endsection
