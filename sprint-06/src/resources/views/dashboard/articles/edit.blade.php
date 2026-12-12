@extends('layouts.app')

@section('title', 'Modifier Article — Espace Lauréat')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="mb-6">
        <a href="{{ route('dashboard.articles.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
            &larr; Retour à mes articles
        </a>
    </nav>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
        <h1 class="text-xl font-bold text-slate-900 mb-6">Modifier : {{ $article->title }}</h1>

        <form action="{{ route('dashboard.articles.update', $article) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            @include('dashboard.articles._form')

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                    Mettre à jour
                </button>
                <a href="{{ route('dashboard.articles.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</section>
@endsection
