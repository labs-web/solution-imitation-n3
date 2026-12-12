@extends('layouts.app')

@section('title', $article->title . ' — Blog des Lauréats')

@section('content')
<article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 hover:text-indigo-700">
            &larr; Retour à la liste des articles
        </a>
    </nav>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-10">
        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
            @if($article->category)
                <a href="{{ route('home', ['category' => $article->category->slug]) }}"
                   class="inline-flex items-center px-2.5 py-0.5 font-semibold rounded-full border {{ $article->category->badgeClasses() }}">
                    {{ $article->category->name }}
                </a>
            @else
                <span class="inline-flex items-center px-2.5 py-0.5 font-semibold rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Article publié
                </span>
            @endif
            <span>{{ $article->reading_time }} min de lecture</span>
            <span>&bull;</span>
            <span>{{ $article->views_count }} vue(s)</span>
            <span>&bull;</span>
            <time datetime="{{ $article->published_at?->toDateString() }}">
                {{ $article->published_at?->format('d/m/Y') }}
            </time>
        </div>

        <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
            {{ $article->title }}
        </h1>

        <p class="mt-3 text-sm text-slate-600 border-b border-slate-100 pb-6">
            Par
            @if($article->user)
                <a href="{{ route('laureates.show', $article->user->id) }}" class="font-semibold text-indigo-600 hover:text-indigo-700">
                    {{ $article->author_name ?: $article->user->name }}
                </a>
            @else
                <span class="font-semibold text-slate-900">{{ $article->author_name }}</span>
            @endif
        </p>

        @if($article->tags->isNotEmpty())
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach($article->tags as $tag)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                        #{{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <div class="mt-6 space-y-4 text-base text-slate-700 leading-relaxed">
            @foreach(preg_split('/\r?\n\r?\n/', trim($article->content)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        <div class="mt-8 pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Partager cet article</span>
            @php($shareUrl = urlencode(route('articles.show', $article->id)))
            @php($shareTitle = urlencode($article->title))
            <div class="flex items-center gap-2">
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Partager sur LinkedIn
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Partager sur X
                </a>
            </div>
        </div>
    </div>
</article>
@endsection
