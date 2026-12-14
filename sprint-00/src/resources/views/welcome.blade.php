<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sprint 00 — Blog des Lauréats</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center antialiased">
    <main class="max-w-xl mx-auto px-4">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-8 text-center space-y-4">
            <span class="inline-flex items-center py-1 px-3 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                Sprint 00 • Accueil
            </span>
            <h1 class="text-2xl font-bold text-slate-900">
                Bienvenue sur le Sprint 00
            </h1>
            <p class="text-sm text-slate-600">
                La page de vérification de la version PHP et Laravel est accessible sur la route <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800">/hello</code>.
            </p>
            <div class="pt-2">
                <a href="{{ route('hello') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                    Accéder à /hello
                </a>
            </div>
        </div>
    </main>
</body>
</html>
