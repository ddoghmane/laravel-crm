<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche prospect - CRM Nova Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-black text-white">
<div class="mx-auto max-w-3xl p-5 py-12">
    <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-8">
        <a href="{{ route('prospects.index') }}" class="text-sm text-slate-400 hover:text-white">← Retour aux prospects</a>
        <h1 class="mt-6 text-4xl font-black">{{ $prospect->nom }}</h1>
        <p class="mt-2 text-cyan-300">Fiche prospect</p>
        <div class="mt-8 grid gap-5 sm:grid-cols-2">
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">E-mail</p><p class="mt-2 break-all">{{ $prospect->email }}</p></div>
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Téléphone</p><p class="mt-2">{{ $prospect->telephone ?: 'Non renseigné' }}</p></div>
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Entreprise</p><p class="mt-2">{{ $prospect->entreprise ?: 'Non renseignée' }}</p></div>
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Statut</p><p class="mt-2">{{ $prospect->statut }}</p></div>
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Créé le</p><p class="mt-2">{{ $prospect->created_at->format('d/m/Y à H:i') }}</p></div>
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Dernière mise à jour</p><p class="mt-2">{{ $prospect->updated_at->format('d/m/Y à H:i') }}</p></div>
        </div>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('prospects.edit', $prospect) }}" class="rounded-xl bg-violet-600 px-5 py-3 font-semibold">Modifier</a>
            <form method="POST" action="{{ route('prospects.convert', $prospect) }}" onsubmit="return confirm('Convertir ce prospect en client ? Le prospect sera supprimé.');">
                @csrf
                <button class="rounded-xl bg-green-600 px-5 py-3 font-semibold">Convertir en client</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
