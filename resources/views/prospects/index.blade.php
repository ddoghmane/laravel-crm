<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Nova Pro - Prospects</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-black text-white">
<div class="fixed inset-0 pointer-events-none overflow-hidden">
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 blur-[150px]"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-violet-500/10 blur-[150px]"></div>
</div>

<div class="relative flex min-h-screen">
    <aside class="hidden lg:flex w-72 flex-col border-r border-white/10 bg-white/[0.03]">
        <div class="p-8">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 text-2xl">🚀</div>
                <div>
                    <h1 class="text-2xl font-black">CRM Nova Pro</h1>
                    <p class="text-sm text-slate-400">Laravel CRM</p>
                </div>
            </div>
        </div>
        <nav class="space-y-2 px-5">
            <a href="/" class="block rounded-2xl p-4 hover:bg-white/5">📊 Dashboard</a>
            <a href="/clients" class="block rounded-2xl p-4 hover:bg-white/5">👥 Clients</a>
            <a href="/prospects" class="block rounded-2xl bg-cyan-500/10 p-4 text-cyan-400">🎯 Prospects</a>
        </nav>
    </aside>

    <main class="min-w-0 flex-1 p-5 md:p-8">
        <div class="mb-8 flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-4xl font-black md:text-5xl">Prospects</h1>
                <p class="mt-2 text-slate-400">Suivi des opportunités commerciales</p>
            </div>
            <a href="{{ route('prospects.create') }}" class="rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 px-6 py-3 text-center font-bold hover:opacity-90">
                + Nouveau prospect
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-green-500/30 bg-green-500/10 p-4 text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-500/30 bg-red-500/10 p-4 text-red-300">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="mb-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                <p class="text-slate-400">Total prospects</p>
                <p class="mt-3 text-4xl font-black">{{ $totalProspects }}</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                <p class="text-slate-400">Nouveaux</p>
                <p class="mt-3 text-4xl font-black text-green-400">{{ $nouveaux }}</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                <p class="text-slate-400">En négociation</p>
                <p class="mt-3 text-4xl font-black text-yellow-400">{{ $negociation }}</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
                <p class="text-slate-400">Perdus</p>
                <p class="mt-3 text-4xl font-black text-red-400">{{ $perdus }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04]">
            <div class="border-b border-white/10 p-5">
                <input id="searchInput" type="search" placeholder="Rechercher un prospect..."
                       class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 text-white outline-none focus:border-cyan-500">
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left">
                    <thead class="border-b border-white/10 text-sm text-slate-400">
                    <tr>
                        <th class="p-5">Nom</th>
                        <th class="p-5">Entreprise</th>
                        <th class="p-5">Email</th>
                        <th class="p-5">Téléphone</th>
                        <th class="p-5">Statut</th>
                        <th class="p-5">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($prospects as $prospect)
                        <tr class="border-t border-white/5 hover:bg-white/5">
                            <td class="p-5 font-semibold">{{ $prospect->nom }}</td>
                            <td class="p-5">{{ $prospect->entreprise ?: '—' }}</td>
                            <td class="p-5">{{ $prospect->email }}</td>
                            <td class="p-5">{{ $prospect->telephone ?: '—' }}</td>
                            <td class="p-5">
                                <span class="rounded-xl bg-cyan-500/10 px-3 py-1 text-sm text-cyan-300">{{ $prospect->statut }}</span>
                            </td>
                            <td class="p-5">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('prospects.show', $prospect) }}" class="rounded-lg bg-white/10 px-3 py-2 text-sm hover:bg-white/20">Voir</a>
                                    <a href="{{ route('prospects.edit', $prospect) }}" class="rounded-lg bg-violet-500/20 px-3 py-2 text-sm text-violet-300 hover:bg-violet-500/30">Modifier</a>
                                    <form method="POST" action="{{ route('prospects.convert', $prospect) }}" onsubmit="return confirm('Convertir ce prospect en client ? Le prospect sera ensuite supprimé.');">
                                        @csrf
                                        <button class="rounded-lg bg-green-600/80 px-3 py-2 text-sm hover:bg-green-500">Convertir</button>
                                    </form>
                                    <form method="POST" action="{{ route('prospects.destroy', $prospect) }}" onsubmit="return confirm('Supprimer définitivement ce prospect ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-lg bg-red-600/20 px-3 py-2 text-sm text-red-300 hover:bg-red-600/40">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-slate-400">Aucun prospect enregistré pour le moment.</td>
                        </tr>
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
