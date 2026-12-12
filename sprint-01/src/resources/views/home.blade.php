@extends('layouts.app')

@section('title', 'Accueil — Blog des Lauréats')

@section('content')
<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
            Communauté Solicode Tanger
        </span>
        <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Les retours d'expérience de nos lauréats en entreprise
        </h1>
        <p class="mt-3 text-base text-slate-600 max-w-2xl">
            Découvrez des conseils concrets sur les entretiens techniques, l'architecture Laravel et l'insertion professionnelle.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Derniers articles publiés</h2>
        <span class="text-sm text-slate-500">{{ $articles->total() }} article(s)</span>
    </div>

    @if($articles->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center">
            <p class="text-slate-600">Aucun article publié pour le moment.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $article)
                <article class="flex flex-col bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                            <span class="inline-flex items-center px-2.5 py-0.5 font-semibold rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                Retour d'expérience
                            </span>
                            <span>{{ $article->reading_time }} min de lecture</span>
                        </div>

                        <h3 class="mt-3 text-lg font-bold text-slate-900 hover:text-indigo-600 transition">
                            <a href="{{ route('articles.show', $article->id) }}">
                                {{ $article->title }}
                            </a>
                        </h3>

                        <p class="mt-2 text-sm text-slate-600 flex-1 line-clamp-3">
                            {{ $article->excerpt }}
                        </p>

                        <div class="pt-4 mt-5 border-t border-slate-100 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $article->author_name }}</p>
                                <p class="text-slate-400">{{ $article->published_at?->format('d/m/Y') }}</p>
                            </div>
                            <a href="{{ route('articles.show', $article->id) }}" class="font-semibold text-indigo-600 hover:text-indigo-700">
                                Lire &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    @endif
</section>
@endsection
