@extends('layouts.app')

@section('title', 'Mes Articles — Espace Lauréat')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mes Articles</h1>
            <p class="mt-1 text-sm text-slate-600">Gérez vos brouillons et articles publiés.</p>
        </div>
        <a href="{{ route('dashboard.articles.create') }}"
           class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
            + Nouvel article
        </a>
    </div>

    @if($articles->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center text-slate-600">
            Vous n'avez encore rédigé aucun article.
        </div>
    @else
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm divide-y divide-slate-100">
            @foreach($articles as $article)
                <div class="p-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $article->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $article->is_published ? 'Publié' : 'Brouillon' }}
                            </span>
                            @if($article->category)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $article->category->badgeClasses() }}">
                                    {{ $article->category->name }}
                                </span>
                            @endif
                        </div>
                        <h2 class="text-base font-bold text-slate-900">{{ $article->title }}</h2>
                        @if($article->tags->isNotEmpty())
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($article->tags as $tag)
                                    <span class="text-xs text-slate-500">#{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('dashboard.articles.edit', $article) }}"
                           class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Modifier
                        </a>
                        <form action="{{ route('dashboard.articles.destroy', $article) }}" method="POST"
                              onsubmit="return confirm('Supprimer cet article ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    @endif
</section>
@endsection
