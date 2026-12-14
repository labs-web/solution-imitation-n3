<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Blog des Lauréats — Solicode Tanger')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex flex-col">
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur-md">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold text-slate-900 hover:text-indigo-600 transition">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-600 text-white text-sm font-extrabold">BL</span>
                <span>Blog des Lauréats</span>
            </a>
            <div class="flex flex-wrap items-center gap-4 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-slate-700 hover:text-indigo-600 transition">Accueil</a>
                <a href="{{ route('laureates.index') }}" class="text-slate-700 hover:text-indigo-600 transition">Lauréats</a>
                @auth
                    @can('write-articles')
                        <a href="{{ route('dashboard.articles.index') }}" class="text-slate-700 hover:text-indigo-600 transition">Mes articles</a>
                        <a href="{{ route('dashboard.tokens.index') }}" class="text-slate-700 hover:text-indigo-600 transition">Jetons API</a>
                    @endcan
                    <a href="{{ route('profile.edit') }}" class="text-slate-700 hover:text-indigo-600 transition">Profil</a>
                    @can('moderate-articles')
                        <a href="{{ route('admin.moderation.index') }}" class="text-slate-700 hover:text-indigo-600 transition">Modération</a>
                    @endcan
                    @can('manage-categories')
                        <a href="{{ route('admin.categories.index') }}" class="text-slate-700 hover:text-indigo-600 transition">Admin Catégories</a>
                    @endcan
                    @can('manage-users')
                        <a href="{{ route('admin.users.index') }}" class="text-slate-700 hover:text-indigo-600 transition">Utilisateurs</a>
                    @endcan
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-700 font-semibold">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-700 hover:text-indigo-600 transition">Connexion</a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition">Inscription</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @if(session('success') || session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                @if(session('success'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-300 py-10 border-t border-slate-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
            <p class="font-semibold text-white">Blog des Lauréats — Solicode Tanger</p>
            <p class="text-slate-400">Retours d'expérience et guides techniques • Laravel 13 &amp; MySQL 8.0</p>
        </div>
    </footer>
</body>
</html>
