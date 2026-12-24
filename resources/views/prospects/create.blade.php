<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau prospect - CRM Nova Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-black text-white">
<div class="mx-auto max-w-4xl p-5 py-12">
    <div class="rounded-3xl border border-white/10 bg-white/[0.04] shadow-2xl">
        <div class="border-b border-white/10 p-8">
            <a href="{{ route('prospects.index') }}" class="text-sm text-slate-400 hover:text-white">← Retour aux prospects</a>
            <h1 class="mt-5 text-4xl font-black">Nouveau prospect</h1>
            <p class="mt-2 text-slate-400">Enregistrez une nouvelle opportunité commerciale.</p>
        </div>

        @if ($errors->any())
            <div class="mx-8 mt-6 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-red-300">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('prospects.store') }}" class="space-y-6 p-8">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label for="nom" class="mb-2 block text-sm text-slate-300">Nom complet *</label>
                    <input id="nom" name="nom" type="text" required maxlength="255" value="{{ old('nom') }}"
                           class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm text-slate-300">Adresse e-mail *</label>
                    <input id="email" name="email" type="email" required maxlength="255" value="{{ old('email') }}"
                           class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label for="telephone" class="mb-2 block text-sm text-slate-300">Téléphone</label>
                    <input id="telephone" name="telephone" type="text" maxlength="30" value="{{ old('telephone') }}"
                           class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label for="entreprise" class="mb-2 block text-sm text-slate-300">Entreprise</label>
                    <input id="entreprise" name="entreprise" type="text" maxlength="255" value="{{ old('entreprise') }}"
                           class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 outline-none focus:border-cyan-500">
                </div>
                <div class="md:col-span-2">
                    <label for="statut" class="mb-2 block text-sm text-slate-300">Statut *</label>
                    <select id="statut" name="statut" required class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 outline-none focus:border-cyan-500">
                        @foreach (['Nouveau', 'Contacté', 'En négociation', 'Perdu'] as $statut)
                            <option value="{{ $statut }}" @selected(old('statut', 'Nouveau') === $statut)>{{ $statut }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="flex-1 rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 px-6 py-4 font-bold hover:opacity-90">Enregistrer le prospect</button>
                <a href="{{ route('prospects.index') }}" class="rounded-2xl border border-white/10 px-6 py-4 text-center hover:bg-white/5">Annuler</a>
            </div>
            <p class="text-xs text-slate-500">* Champs obligatoires. Le téléphone et l'entreprise sont facultatifs.</p>
        </form>
    </div>
</div>
</body>
</html>
