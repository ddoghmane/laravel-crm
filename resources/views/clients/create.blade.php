@extends('layouts.app')

@section('title', 'Nouveau client')
@section('breadcrumb', 'Nouveau client')

@section('page_header')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-sm font-semibold text-indigo-600">GESTION COMMERCIALE</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-800">Nouveau client</h1>
        <p class="mt-2 text-sm text-slate-500">Ajoutez un nouveau contact à votre portefeuille clients.</p>
    </div>
    <a href="{{ route('clients.index') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
        <span>←</span> Retour aux clients
    </a>
</div>
@endsection

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-gradient-to-r from-indigo-50 to-cyan-50 px-6 py-6 sm:px-8">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-xl text-white shadow-lg shadow-indigo-200">
                    +
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Informations du client</h2>
                    <p class="mt-1 text-sm text-slate-500">Renseignez les coordonnées de votre nouveau client.</p>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="mx-6 mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 sm:mx-8">
                <p class="mb-2 font-semibold">Certains champs nécessitent votre attention :</p>
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('clients.store') }}" method="POST" class="space-y-7 p-6 sm:p-8">
            @csrf

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500">Identité et entreprise</h3>
                <div class="mt-5 grid gap-6 md:grid-cols-2">
                    <div>
                        <label for="nom" class="mb-2 block text-sm font-semibold text-slate-700">Nom complet <span class="text-red-500">*</span></label>
                        <input id="nom" name="nom" type="text" required maxlength="255"
                               value="{{ old('nom') }}"
                               placeholder="Ex. : Sophie Martin"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                        @error('nom')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="entreprise" class="mb-2 block text-sm font-semibold text-slate-700">Entreprise</label>
                        <input id="entreprise" name="entreprise" type="text" maxlength="255"
                               value="{{ old('entreprise') }}"
                               placeholder="Nom de l'entreprise"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                        @error('entreprise')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-7">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500">Coordonnées</h3>
                <div class="mt-5 grid gap-6 md:grid-cols-2">
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Adresse e-mail <span class="text-red-500">*</span></label>
                        <input id="email" name="email" type="email" required maxlength="255"
                               value="{{ old('email') }}"
                               placeholder="contact@exemple.fr"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-100">
                        @error('email')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="telephone" class="mb-2 block text-sm font-semibold text-slate-700">Téléphone</label>
                        <input id="telephone" name="telephone" type="tel" maxlength="30"
                               value="{{ old('telephone') }}"
                               placeholder="06 00 00 00 00"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-100">
                        @error('telephone')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('clients.index') }}"
                   class="rounded-xl border border-slate-200 px-6 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Annuler
                </a>
                <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-500 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:shadow-xl">
                    Ajouter le client →
                </button>
            </div>

            <p class="text-xs text-slate-400"><span class="text-red-500">*</span> Champs obligatoires. L'entreprise et le téléphone sont facultatifs.</p>
        </form>
    </div>
</div>
@endsection
