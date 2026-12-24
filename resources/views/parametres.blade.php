@extends('layouts.app')

@section('title', 'Paramètres')
@section('breadcrumb', 'Paramètres')

@section('page_header')
<div>
    <p class="text-sm font-semibold text-indigo-600">ESPACE ADMINISTRATION</p>
    <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-800">Paramètres</h1>
    <p class="mt-2 text-sm text-slate-500">Informations générales et état de votre environnement CRM.</p>
</div>
@endsection

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- Identité de l'application --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-gradient-to-r from-indigo-50 to-cyan-50 px-6 py-6 sm:px-8">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-xl font-black text-white shadow-lg shadow-indigo-200">N</div>
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Identité de l'application</h2>
                    <p class="mt-1 text-sm text-slate-500">Informations générales de CRM Nova Pro.</p>
                </div>
            </div>
        </div>

        <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
            <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nom de l'application</p>
                <p class="mt-2 text-lg font-bold text-slate-800">CRM Nova Pro</p>
            </div>
            <div class="rounded-xl border border-slate-100 bg-slate-50 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Environnement</p>
                <p class="mt-2 text-lg font-bold text-slate-800">{{ app()->environment() }}</p>
            </div>
        </div>
    </div>

    {{-- Compte utilisateur --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
            <h2 class="text-lg font-bold text-slate-800">Compte connecté</h2>
            <p class="mt-1 text-sm text-slate-500">Informations du compte actuellement authentifié.</p>
        </div>

        <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:p-8">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-2xl font-bold text-indigo-700">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-lg font-bold text-slate-800">{{ auth()->user()->name }}</p>
                <p class="mt-1 break-all text-sm text-slate-500">{{ auth()->user()->email }}</p>
                <p class="mt-2 text-xs text-slate-400">
                    Membre depuis
                    {{ auth()->user()->created_at?->format('d/m/Y') ?? 'Date indisponible' }}
                </p>
            </div>
            <a href="{{ route('profile.edit') }}"
               class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Gérer mon profil →
            </a>
        </div>
    </div>

    {{-- Modules --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-lg font-bold text-slate-800">Modules du CRM</h2>
        <p class="mt-1 text-sm text-slate-500">Fonctionnalités actuellement disponibles dans l'application.</p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="flex items-center gap-4 rounded-xl border border-slate-100 p-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600">♙</div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-slate-800">Gestion des clients</p>
                    <p class="mt-1 text-xs text-slate-500">Création, consultation et modification</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Actif</span>
            </div>

            <div class="flex items-center gap-4 rounded-xl border border-slate-100 p-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 text-xl text-cyan-600">◎</div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-slate-800">Gestion des prospects</p>
                    <p class="mt-1 text-xs text-slate-500">Suivi des opportunités commerciales</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Actif</span>
            </div>

            <div class="flex items-center gap-4 rounded-xl border border-slate-100 p-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-xl text-violet-600">▥</div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-slate-800">Rapports commerciaux</p>
                    <p class="mt-1 text-xs text-slate-500">Indicateurs calculés depuis les données</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Actif</span>
            </div>

            <div class="flex items-center gap-4 rounded-xl border border-slate-100 p-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-xl text-amber-600">◉</div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-slate-800">Profil utilisateur</p>
                    <p class="mt-1 text-xs text-slate-500">Gestion du compte personnel</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Actif</span>
            </div>
        </div>
    </div>

    {{-- Informations techniques --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-lg font-bold text-slate-800">Environnement technique</h2>
        <p class="mt-1 text-sm text-slate-500">Informations détectées depuis l'application.</p>

        <div class="mt-6 divide-y divide-slate-100">
            <div class="flex items-center justify-between gap-4 py-4">
                <span class="text-sm text-slate-500">Framework</span>
                <span class="text-sm font-semibold text-slate-800">Laravel {{ app()->version() }}</span>
            </div>
            <div class="flex items-center justify-between gap-4 py-4">
                <span class="text-sm text-slate-500">Version PHP</span>
                <span class="text-sm font-semibold text-slate-800">{{ PHP_VERSION }}</span>
            </div>
            <div class="flex items-center justify-between gap-4 py-4">
                <span class="text-sm text-slate-500">Base de données</span>
                <span class="text-sm font-semibold text-slate-800">{{ config('database.default') }}</span>
            </div>
            <div class="flex items-center justify-between gap-4 py-4">
                <span class="text-sm text-slate-500">Authentification</span>
                <span class="text-sm font-semibold text-emerald-700">Session active</span>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-blue-200 bg-blue-50 p-5">
        <p class="text-sm font-semibold text-blue-800">À propos des paramètres</p>
        <p class="mt-1 text-sm leading-6 text-blue-700">
            Cette page présente les informations réellement disponibles. Les paramètres modifiables
            (coordonnées commerciales, préférences et configuration) pourront être ajoutés avec
            un mécanisme de sauvegarde dédié.
        </p>
    </div>

</div>
@endsection
