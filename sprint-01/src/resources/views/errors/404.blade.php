@extends('layouts.app')

@section('title', 'Article introuvable (404) — Blog des Lauréats')

@section('content')
<section class="max-w-xl mx-auto px-4 py-20 text-center">
    <p class="text-sm font-bold uppercase tracking-wider text-indigo-600">Erreur 404</p>
    <h1 class="mt-2 text-3xl font-extrabold text-slate-900">Article introuvable</h1>
    <p class="mt-3 text-sm text-slate-600">
        L'article demandé n'existe pas ou n'est pas encore publié.
    </p>
    <div class="mt-6">
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
            Retour à l'accueil
        </a>
    </div>
</section>
@endsection
