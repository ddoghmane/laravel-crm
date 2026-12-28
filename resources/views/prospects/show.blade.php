```blade
@extends('layouts.app')

@section('title', 'Fiche prospect')
@section('breadcrumb', 'Fiche prospect')

@section('content')

@php
    $statusClasses = [
        'Nouveau' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        'Contacté' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'En négociation' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        'Perdu' => 'bg-red-50 text-red-700 ring-red-600/20',
        'Converti' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    ];

    $initiale = strtoupper(substr($prospect->nom, 0, 1));
    $estConverti = $prospect->statut === 'Converti' || $prospect->client_id !== null;
@endphp

<div class="mx-auto max-w-6xl space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-400">
                <a href="{{ route('prospects.index') }}" class="hover:text-indigo-600">Prospects</a>
                <span>/</span>
                <span class="text-slate-600">Fiche détaillée</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                Fiche du prospect
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Retrouvez les informations et le suivi de votre contact.
            </p>
        </div>

        <a href="{{ route('prospects.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
            ← Retour aux prospects
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-indigo-600 to-violet-600 px-6 py-9 text-white sm:px-9">
            <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full border-[35px] border-white/10"></div>
            <div class="absolute -bottom-24 right-40 h-52 w-52 rounded-full bg-white/5"></div>

            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center">
                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl border border-white/20 bg-white/15 text-3xl font-bold shadow-inner">
                    {{ $initiale }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-indigo-100">Prospect #{{ $prospect->id }}</p>
                    <h2 class="mt-1 break-words text-2xl font-bold sm:text-3xl">{{ $prospect->nom }}</h2>
                    <p class="mt-2 break-all text-sm text-indigo-100">{{ $prospect->email }}</p>
                    @if ($prospect->entreprise)
                        <p class="mt-1 text-sm text-indigo-100">{{ $prospect->entreprise }}</p>
                    @endif
                </div>

                <div class="sm:text-right">
                    <span class="inline-flex rounded-full bg-white px-4 py-2 text-sm font-bold text-indigo-700 shadow-sm">
                        {{ $prospect->statut }}
                    </span>
                    <p class="mt-3 text-xs text-indigo-100">Statut commercial actuel</p>
                </div>
            </div>
        </div>

        <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8 lg:grid-cols-3">

            <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-5 transition hover:border-indigo-100 hover:bg-indigo-50/40">
                <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-lg text-indigo-700">@</div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Adresse e-mail</p>
                <a href="mailto:{{ $prospect->email }}" class="mt-2 block break-all text-sm font-semibold text-slate-800 hover:text-indigo-600">
                    {{ $prospect->email }}
                </a>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-5 transition hover:border-indigo-100 hover:bg-indigo-50/40">
                <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg text-emerald-700">☎</div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Téléphone</p>
                @if ($prospect->telephone)
                    <a href="tel:{{ $prospect->telephone }}" class="mt-2 block text-sm font-semibold text-slate-800 hover:text-indigo-600">
                        {{ $prospect->telephone }}
                    </a>
                @else
                    <p class="mt-2 text-sm font-medium text-slate-400">Non renseigné</p>
                @endif
            </div>

            <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-5 transition hover:border-indigo-100 hover:bg-indigo-50/40">
                <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-lg text-violet-700">▦</div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Entreprise</p>
                <p class="mt-2 text-sm font-semibold text-slate-800">
                    {{ $prospect->entreprise ?: 'Non renseignée' }}
                </p>
            </div>

        </div>

        <div class="mx-6 border-t border-slate-100 sm:mx-8"></div>

        <div class="p-6 sm:p-8">
            <div class="mb-6">
                <h3 class="text-base font-bold text-slate-800">Informations de suivi</h3>
                <p class="mt-1 text-sm text-slate-400">Historique administratif de cette fiche.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 {{ $estConverti ? 'lg:grid-cols-3' : '' }}">

                <div class="flex items-start gap-4 rounded-xl border border-slate-100 p-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">◷</div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Date de création</p>
                        <p class="mt-2 text-sm font-bold text-slate-700">
                            {{ $prospect->created_at ? $prospect->created_at->format('d/m/Y à H:i') : 'Non disponible' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4 rounded-xl border border-slate-100 p-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600">↻</div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dernière mise à jour</p>
                        <p class="mt-2 text-sm font-bold text-slate-700">
                            {{ $prospect->updated_at ? $prospect->updated_at->format('d/m/Y à H:i') : 'Non disponible' }}
                        </p>
                    </div>
                </div>

                @if ($estConverti)
                    <div class="flex items-start gap-4 rounded-xl border border-emerald-100 bg-emerald-50/50 p-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">✓</div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Date de conversion</p>
                            <p class="mt-2 text-sm font-bold text-slate-700">
                                {{ $prospect->converted_at ? $prospect->converted_at->format('d/m/Y à H:i') : 'Non disponible' }}
                            </p>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        @if ($estConverti)
            <div class="border-t border-emerald-100 bg-emerald-50/50 p-6 sm:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-bold text-emerald-900">Prospect converti en client</h3>
                        <p class="mt-1 text-sm text-emerald-800">
                            Cette fiche est conservée dans l'historique. Les informations opérationnelles sont disponibles dans la fiche client.
                        </p>
                    </div>

                    @if ($prospect->client)
                        <a href="{{ route('clients.show', $prospect->client) }}"
                           class="inline-flex shrink-0 items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                            Consulter la fiche client →
                        </a>
                    @else
                        <p class="text-sm font-medium text-emerald-800">
                            Fiche client associée indisponible.
                        </p>
                    @endif
                </div>
            </div>
        @else
            <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/70 p-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <p class="text-xs text-slate-400">Les actions ci-dessous modifient le suivi commercial de ce prospect.</p>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('prospects.edit', $prospect) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                        Modifier la fiche
                    </a>

                    <form method="POST" action="{{ route('prospects.convert', $prospect) }}"
                          onsubmit="return confirm('Convertir ce prospect en client ? Le prospect sera conservé dans l’historique du CRM.');">
                        @csrf
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-100 transition hover:-translate-y-0.5 hover:bg-emerald-700">
                            Convertir en client →
                        </button>
                    </form>
                </div>
            </div>
        @endif

    </div>

</div>

@endsection
```
