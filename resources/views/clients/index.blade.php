<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Nova Pro - Clients</title>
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
            <a href="/" class="block rounded-2xl p-4 hover:bg-white/5">📊 Dashboard</a>
            <a href="/clients" class="block rounded-2xl bg-cyan-500/10 p-4 text-cyan-400">👥 Clients</a>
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

    <main class="min-w-0 flex-1 p-5 md:p-8">
        <div class="mb-8 flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
            <div><h1 class="text-4xl font-black md:text-5xl">Clients</h1><p class="mt-2 text-slate-400">Gestion des clients de votre activité</p></div>
            <a href="{{ route('clients.create') }}" class="rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 px-6 py-3 text-center font-bold hover:opacity-90">+ Nouveau client</a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-green-500/30 bg-green-500/10 p-4 text-green-300">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-500/30 bg-red-500/10 p-4 text-red-300">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <div class="mb-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6"><p class="text-slate-400">Total clients</p><p class="mt-3 text-4xl font-black">{{ $totalClients }}</p></div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6"><p class="text-slate-400">Nouveaux aujourd'hui</p><p class="mt-3 text-4xl font-black text-green-400">{{ $newClients }}</p></div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6"><p class="text-slate-400">Entreprises représentées</p><p class="mt-3 text-4xl font-black text-violet-400">{{ $entreprises }}</p></div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04]">
            <div class="border-b border-white/10 p-5">
                <input id="searchInput" type="search" placeholder="Rechercher un client..."
                       class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 outline-none focus:border-cyan-500">
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left">
                    <thead class="border-b border-white/10 text-sm text-slate-400">
                    <tr><th class="p-5">Client</th><th class="p-5">Entreprise</th><th class="p-5">Email</th><th class="p-5">Téléphone</th><th class="p-5">Actions</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($clients as $client)
                        <tr class="border-t border-white/5 hover:bg-white/5">
                            <td class="p-5 font-semibold">{{ $client->nom }}</td>
                            <td class="p-5">{{ $client->entreprise ?: '—' }}</td>
                            <td class="p-5">{{ $client->email }}</td>
                            <td class="p-5">{{ $client->telephone ?: '—' }}</td>
                            <td class="p-5">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('clients.show', $client) }}" class="rounded-lg bg-white/10 px-3 py-2 text-sm hover:bg-white/20">Voir</a>
                                    <a href="{{ route('clients.edit', $client) }}" class="rounded-lg bg-violet-500/20 px-3 py-2 text-sm text-violet-300 hover:bg-violet-500/30">Modifier</a>
                                    <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Supprimer définitivement ce client ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-lg bg-red-600/20 px-3 py-2 text-sm text-red-300 hover:bg-red-600/40">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-10 text-center text-slate-400">Aucun client enregistré pour le moment.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<script>
document.getElementById('searchInput').addEventListener('input', function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>
</body>
</html>
