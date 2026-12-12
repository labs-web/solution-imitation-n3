<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog des Lauréats — Hello World (Laravel 13)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen antialiased">
    <main class="max-w-4xl mx-auto px-4 py-12" x-data="{ clicks: 0, message: 'Alpine.js opérationnel' }">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Jalon J1 • Socle Technique Validé
                    </span>
                    <h1 class="mt-3 text-3xl font-bold text-slate-900">
                        Blog des Lauréats — Hello World
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Vérification complète de la pile PHP 8.5, Laravel 13, Tailwind CSS, Preline UI, Alpine.js et MySQL 8.0.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Runtime PHP</p>
                    <p class="mt-1 text-lg font-bold text-slate-900">PHP {{ $phpVersion }}</p>
                    <p class="mt-1 text-xs text-emerald-700">Isolé sans modifier Apache</p>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Framework</p>
                    <p class="mt-1 text-lg font-bold text-slate-900">Laravel {{ $laravelVersion }}</p>
                    <p class="mt-1 text-xs text-emerald-700">Vite + Tailwind + Preline UI</p>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Base de données MySQL</p>
                    @if($mysqlStatus['connected'])
                        <p class="mt-1 text-lg font-bold text-emerald-700">Connecté ({{ $mysqlStatus['version'] }})</p>
                        <p class="mt-1 text-xs text-slate-600">Base : {{ $mysqlStatus['database'] }}</p>
                    @else
                        <p class="mt-1 text-lg font-bold text-amber-700">En attente d'identifiants</p>
                        <p class="mt-1 text-xs text-slate-600">Base cible : {{ $mysqlStatus['database'] }}</p>
                    @endif
                </div>
            </div>

            <div class="p-5 rounded-xl bg-indigo-50/70 border border-indigo-100 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-indigo-950" x-text="message"></p>
                    <p class="text-xs text-indigo-700">Interactions enregistrées : <span class="font-bold" x-text="clicks"></span></p>
                </div>
                <button
                    type="button"
                    @click="clicks++; message = 'Test réactif Alpine.js validé !'"
                    class="py-2.5 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-hidden focus:bg-indigo-700 transition"
                >
                    Tester Alpine.js
                </button>
            </div>
        </div>
    </main>
</body>
</html>
