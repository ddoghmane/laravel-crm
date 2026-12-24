<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche client - CRM Nova Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-black text-white">
<div class="mx-auto max-w-3xl p-5 py-12">
    <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-8">
        <a href="{{ route('clients.index') }}" class="text-sm text-slate-400 hover:text-white">← Retour aux clients</a>
        <h1 class="mt-6 text-4xl font-black">{{ $client->nom }}</h1>
        <p class="mt-2 text-cyan-300">Fiche client</p>
        <div class="mt-8 grid gap-5 sm:grid-cols-2">
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">E-mail</p><p class="mt-2 break-all">{{ $client->email }}</p></div>
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Téléphone</p><p class="mt-2">{{ $client->telephone ?: 'Non renseigné' }}</p></div>
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Entreprise</p><p class="mt-2">{{ $client->entreprise ?: 'Non renseignée' }}</p></div>
            <div class="rounded-2xl bg-white/5 p-5"><p class="text-sm text-slate-400">Client depuis le</p><p class="mt-2">{{ $client->created_at->format('d/m/Y à H:i') }}</p></div>
        </div>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('clients.edit', $client) }}" class="rounded-xl bg-violet-600 px-5 py-3 font-semibold">Modifier le client</a>
            <a href="{{ route('clients.index') }}" class="rounded-xl border border-white/10 px-5 py-3 hover:bg-white/5">Retour à la liste</a>
        </div>
    </div>
</div>
</body>
</html>
