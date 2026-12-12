@extends('layouts.app')

@section('title', 'Accès refusé (403) — Blog des Lauréats')

@section('content')
<section class="max-w-2xl mx-auto px-4 sm:px-6 py-20 text-center space-y-5">
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
        Erreur 403 — Accès refusé
    </span>
    <h1 class="text-3xl font-extrabold text-slate-900">Vous n'avez pas les droits nécessaires</h1>
    <p class="text-sm sm:text-base text-slate-600">
        Cette section est réservée aux rôles autorisés par l'administration du Blog des Lauréats.
    </p>
    <div class="pt-2">
        <a href="{{ route('home') }}"
           class="inline-flex items-center px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
            Retour à l'accueil
        </a>
    </div>
</section>
@endsection
