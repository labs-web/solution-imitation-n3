@extends('layouts.app')

@section('title', 'Mes Articles — Espace Lauréat')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mes Articles &amp; Statistiques</h1>
            <p class="mt-1 text-sm text-slate-600">Suivez vos vues et gérez le cycle éditorial de vos articles.</p>
        </div>
        <a href="{{ route('dashboard.articles.create') }}"
           class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
            + Nouvel article
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total vues</p>
            <p class="mt-1 text-2xl font-extrabold text-indigo-600">{{ $stats['total_views'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Articles publiés</p>
            <p class="mt-1 text-2xl font-extrabold text-emerald-600">{{ $stats['published_count'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">En attente de relecture</p>
            <p class="mt-1 text-2xl font-extrabold text-amber-600">{{ $stats['review_count'] }}</p>
        </div>
    </div>

    @if($articles->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center text-slate-600">
            Vous n'avez encore rédigé aucun article.
        </div>
    @else
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm divide-y divide-slate-100">
            @foreach($articles as $article)
                <div class="p-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $article->status->badgeClasses() }}">
                                {{ $article->status->label() }}
                            </span>
                            @if($article->category)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $article->category->badgeClasses() }}">
                                    {{ $article->category->name }}
                                </span>
                            @endif
                            <span class="text-xs font-medium text-slate-500">
                                {{ $article->views_count }} vue(s) &bull; {{ $article->reading_time }} min
                            </span>
                        </div>
                        <h2 class="text-base font-bold text-slate-900">{{ $article->title }}</h2>
                        @if($article->rejection_reason)
                            <p class="text-xs font-medium text-red-700 bg-red-50 border border-red-200 px-3 py-1.5 rounded-lg">
                                Motif de renvoi : {{ $article->rejection_reason }}
                            </p>
                        @endif
                        @if($article->tags->isNotEmpty())
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($article->tags as $tag)
                                    <span class="text-xs text-slate-500">#{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if($article->status === \App\Enums\ArticleStatus::Draft)
                            <form action="{{ route('dashboard.articles.submit', $article) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">
                                    Soumettre à relecture
                                </button>
                            </form>
                        @elseif($article->status === \App\Enums\ArticleStatus::Published)
                            <form action="{{ route('dashboard.articles.archive', $article) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-purple-200 text-purple-700 text-xs font-semibold hover:bg-purple-50">
                                    Archiver
                                </button>
                            </form>
                        @elseif($article->status === \App\Enums\ArticleStatus::Archived)
                            <form action="{{ route('dashboard.articles.reopen', $article) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50">
                                    Réouvrir en brouillon
                                </button>
                            </form>
                        @endif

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
