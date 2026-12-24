<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CRM Nova Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-black text-white">
<div class="fixed inset-0 pointer-events-none overflow-hidden">
    <div class="absolute -top-40 -left-40 h-96 w-96 bg-cyan-500/10 blur-[150px]"></div>
    <div class="absolute bottom-0 right-0 h-96 w-96 bg-violet-500/10 blur-[150px]"></div>
</div>

<div class="relative flex min-h-screen">
    <aside class="hidden w-72 flex-col border-r border-white/10 bg-white/[0.03] lg:flex">
        <div class="p-8">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 text-2xl">🚀</div>
                <div><h1 class="text-2xl font-black">CRM Nova Pro</h1><p class="text-sm text-slate-400">Laravel CRM</p></div>
            </div>
        </div>
        <nav class="space-y-2 px-5">
            <a href="/" class="block rounded-2xl bg-cyan-500/10 p-4 text-cyan-400">📊 Dashboard</a>
            <a href="/clients" class="block rounded-2xl p-4 hover:bg-white/5">👥 Clients</a>
            <a href="/prospects" class="block rounded-2xl p-4 hover:bg-white/5">🎯 Prospects</a>
            <a href="/rapports" class="block rounded-2xl p-4 hover:bg-white/5">📈 Rapports</a>
            <a href="/parametres" class="block rounded-2xl p-4 hover:bg-white/5">⚙️ Paramètres</a>
        </nav>
        <div class="mt-auto p-6">
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-4">
                <p class="text-sm text-slate-400">Connecté</p>
                <p class="mt-1 font-bold">{{ auth()->user()->name }}</p>
            </div>
        </div>
    </aside>

    <main class="min-w-0 flex-1 p-5 md:p-10">
        <div class="mb-8">
            <h1 class="text-4xl font-black md:text-5xl">Dashboard</h1>
            <p class="mt-2 text-slate-400">Vue d'ensemble de votre activité commerciale.</p>
        </div>

        <div class="mb-8 flex flex-wrap gap-3">
            <a href="{{ route('clients.create') }}" class="rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-3 font-semibold">+ Nouveau client</a>
            <a href="{{ route('prospects.create') }}" class="rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 px-5 py-3 font-semibold">+ Nouveau prospect</a>
        </div>

        <div class="mb-10 grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-7">
                <p class="text-slate-400">Total clients</p>
                <p class="mt-4 text-5xl font-black text-cyan-300">{{ $totalClients }}</p>
                <a href="{{ route('clients.index') }}" class="mt-5 inline-block text-sm text-cyan-300 hover:text-white">Consulter les clients →</a>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-7">
                <p class="text-slate-400">Prospects en cours</p>
                <p class="mt-4 text-5xl font-black text-violet-300">{{ $totalProspects }}</p>
                <a href="{{ route('prospects.index') }}" class="mt-5 inline-block text-sm text-violet-300 hover:text-white">Consulter les prospects →</a>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04]">
                <div class="flex items-center justify-between border-b border-white/10 p-6">
                    <h2 class="text-xl font-bold">Clients récents</h2>
                    <a href="{{ route('clients.index') }}" class="text-sm text-cyan-300">Tout voir →</a>
                </div>
                <div class="divide-y divide-white/5">
                    @forelse ($clientsRecents as $client)
                        <a href="{{ route('clients.show', $client) }}" class="block p-5 hover:bg-white/5">
                            <p class="font-semibold">{{ $client->nom }}</p>
                            <p class="mt-1 text-sm text-slate-400">{{ $client->entreprise ?: $client->email }}</p>
                        </a>
                    @empty
                        <p class="p-6 text-slate-400">Aucun client enregistré.</p>
                    @endforelse
                </div>
            </section>

            <section class="overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04]">
                <div class="flex items-center justify-between border-b border-white/10 p-6">
                    <h2 class="text-xl font-bold">Prospects récents</h2>
                    <a href="{{ route('prospects.index') }}" class="text-sm text-violet-300">Tout voir →</a>
                </div>
                <div class="divide-y divide-white/5">
                    @forelse ($prospectsRecents as $prospect)
                        <a href="{{ route('prospects.show', $prospect) }}" class="block p-5 hover:bg-white/5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="font-semibold">{{ $prospect->nom }}</p>
                                <span class="rounded-lg bg-violet-500/10 px-2 py-1 text-xs text-violet-300">{{ $prospect->statut }}</span>
                            </div>
                            <p class="mt-1 text-sm text-slate-400">{{ $prospect->entreprise ?: $prospect->email }}</p>
                        </a>
                    @empty
                        <p class="p-6 text-slate-400">Aucun prospect enregistré.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
