@extends('layouts.app')

@section('title', $laureate->name . ' — Annuaire des Lauréats')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <nav>
        <a href="{{ route('laureates.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
            &larr; Retour à l'annuaire des lauréats
        </a>
    </nav>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex px-3 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    {{ $laureate->promotion ?? 'Lauréat Solicode' }}
                </span>
                <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $laureate->name }}</h1>
            </div>

            <div class="flex items-center gap-3 text-xs font-semibold">
                @if($laureate->linkedin_url)
                    <a href="{{ $laureate->linkedin_url }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50">
                        LinkedIn
                    </a>
                @endif
                @if($laureate->github_url)
                    <a href="{{ $laureate->github_url }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50">
                        GitHub
                    </a>
                @endif
            </div>
        </div>

        @if($laureate->bio)
            <p class="text-sm text-slate-700 leading-relaxed">{{ $laureate->bio }}</p>
        @endif
    </div>

    <div>
        <h2 class="text-xl font-bold text-slate-900 mb-4">
            Articles publiés ({{ $laureate->articles->count() }})
        </h2>

        @if($laureate->articles->isEmpty())
            <div class="bg-white border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-600">
                Cet auteur n'a pas encore publié d'article.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($laureate->articles as $article)
                    <article class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-3">
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            @if($article->category)
                                <span class="px-2.5 py-0.5 rounded-full font-semibold border {{ $article->category->badgeClasses() }}">
                                    {{ $article->category->name }}
                                </span>
                            @endif
                            <span>{{ $article->reading_time }} min de lecture</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">
                            <a href="{{ route('articles.show', $article->id) }}" class="hover:text-indigo-600">
                                {{ $article->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-slate-600 line-clamp-2">{{ $article->excerpt }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
