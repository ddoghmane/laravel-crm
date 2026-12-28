@extends('layouts.app')

@section('title', 'Fiche client')
@section('breadcrumb', 'Fiche client')

@section('page_header')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-sm font-semibold text-indigo-600">GESTION COMMERCIALE</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-800">Fiche client</h1>
        <p class="mt-2 text-sm text-slate-500">Consultez les informations de votre contact.</p>
    </div>
    <a href="{{ route('clients.index') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
        <span>←</span> Retour aux clients
    </a>
</div>
@endsection

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-700 via-indigo-600 to-cyan-600 p-7 text-white shadow-lg sm:p-9">
        <div class="absolute -right-12 -top-16 h-56 w-56 rounded-full border-[30px] border-white/10"></div>
        <div class="absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center">
            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/15 text-3xl font-bold shadow-inner">
                {{ strtoupper(substr($client->nom, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold uppercase tracking-widest text-indigo-100">Client</p>
                <h2 class="mt-1 break-words text-3xl font-bold">{{ $client->nom }}</h2>
                <p class="mt-2 text-sm text-indigo-100">
                    {{ $client->entreprise ?: 'Aucune entreprise renseignée' }}
                </p>
            </div>
        </div>

        <div class="relative mt-7 flex flex-wrap gap-3">
            <a href="{{ route('clients.edit', $client) }}"
               class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow transition hover:-translate-y-0.5 hover:bg-indigo-50">
                ✎ Modifier le client
            </a>
            <a href="{{ route('clients.index') }}"
               class="rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                Retour à la liste
            </a>
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600">✉</div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Adresse e-mail</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">Contact électronique</p>
                </div>
            </div>
            <a href="mailto:{{ $client->email }}" class="mt-5 block break-all text-sm font-medium text-indigo-600 hover:underline">
                {{ $client->email }}
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 text-xl text-cyan-600">☎</div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Téléphone</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">Contact téléphonique</p>
                </div>
            </div>
            @if ($client->telephone)
                <a href="tel:{{ $client->telephone }}" class="mt-5 block text-sm font-medium text-cyan-700 hover:underline">
                    {{ $client->telephone }}
                </a>
            @else
                <p class="mt-5 text-sm text-slate-400">Non renseigné</p>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-xl text-violet-600">▣</div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Entreprise</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">Organisation associée</p>
                </div>
            </div>
            <p class="mt-5 break-words text-sm font-medium text-slate-700">
                {{ $client->entreprise ?: 'Non renseignée' }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-600">◷</div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Date d'ajout</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">Présence dans le CRM</p>
                </div>
            </div>
            <p class="mt-5 text-sm font-medium text-slate-700">
                {{ $client->created_at ? $client->created_at->format('d/m/Y à H:i') : 'Date indisponible' }}
            </p>
        </div>
    </div>

    @if ($client->prospect)
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">✓</span>
                        <h3 class="font-bold text-emerald-900">Origine de ce client</h3>
                    </div>

                    <p class="mt-3 text-sm text-emerald-800">
                        Ce client provient de la conversion du prospect
                        <strong>{{ $client->prospect->nom }}</strong>.
                    </p>

                    <p class="mt-2 text-xs text-emerald-700">
                        Date de conversion :
                        <strong>
                            {{ $client->prospect->converted_at
                                ? $client->prospect->converted_at->format('d/m/Y à H:i')
                                : 'Non disponible' }}
                        </strong>
                    </p>
                </div>

                <a href="{{ route('prospects.show', $client->prospect) }}"
                   class="inline-flex shrink-0 items-center justify-center rounded-xl border border-emerald-200 bg-white px-5 py-3 text-sm font-bold text-emerald-800 shadow-sm transition hover:bg-emerald-100">
                    Consulter le prospect d'origine →
                </a>
            </div>
        </div>
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-bold text-slate-800">Gestion du client</h3>
                <p class="mt-1 text-sm text-slate-500">Les informations peuvent être modifiées à tout moment.</p>
            </div>
            <a href="{{ route('clients.edit', $client) }}"
               class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                Modifier les informations →
            </a>
        </div>
    </div>

</div>
@endsection
