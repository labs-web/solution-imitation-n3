@extends('layouts.app')

@section('title', 'Accueil — Blog des Lauréats')

@section('content')
<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
            Communauté Solicode Tanger
        </span>
        <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
            Les retours d'expérience de nos lauréats en entreprise
        </h1>
        <p class="mt-3 text-base text-slate-600 max-w-2xl">
            Découvrez des conseils concrets sur les entretiens techniques, l'architecture Laravel et l'insertion professionnelle.
        </p>

        @if($featuredArticles->isNotEmpty())
            <div data-hs-carousel='{"loadingClasses": "opacity-0", "isAutoPlay": false}' class="relative mt-8">
                <div class="flex items-center justify-between gap-4 mb-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-indigo-600">
                        À la une — Derniers articles publiés
                    </h2>
                    @if($featuredArticles->count() > 1)
                        <div class="flex items-center gap-2">
                            <button type="button" class="hs-carousel-prev px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                &larr; Précédent
                            </button>
                            <button type="button" class="hs-carousel-next px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Suivant &rarr;
                            </button>
                        </div>
                    @endif
                </div>

                <div class="hs-carousel relative overflow-hidden w-full rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50/70 via-white to-slate-50">
                    <div class="hs-carousel-body flex flex-nowrap transition-transform duration-500">
                        @foreach($featuredArticles as $featured)
                            <div class="hs-carousel-slide w-full shrink-0 p-6 sm:p-8">
                                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                    @if($featured->category)
                                        <span class="inline-flex items-center px-2.5 py-0.5 font-semibold rounded-full border {{ $featured->category->badgeClasses() }}">
                                            {{ $featured->category->name }}
                                        </span>
                                    @endif
                                    <span>{{ $featured->reading_time }} min de lecture</span>
                                    <span>&bull;</span>
                                    <span>{{ $featured->published_at?->format('d/m/Y') }}</span>
                                </div>

                                <h3 class="mt-3 text-xl sm:text-2xl font-bold text-slate-900">
                                    <a href="{{ route('articles.show', $featured->id) }}" class="hover:text-indigo-600 transition">
                                        {{ $featured->title }}
                                    </a>
                                </h3>

                                <p class="mt-2 text-sm text-slate-600 max-w-3xl">
                                    {{ $featured->excerpt }}
                                </p>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-4 text-xs">
                                    <span class="font-semibold text-slate-800">Par {{ $featured->author_name }}</span>
                                    <a href="{{ route('articles.show', $featured->id) }}" class="inline-flex items-center gap-1 font-semibold text-indigo-600 hover:text-indigo-700">
                                        Lire l'article &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<section
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
    x-data="articleSearch({
        endpoint: '{{ route('api.v1.articles.index') }}',
        initialCategory: @js($activeCategorySlug ?? ''),
        initialTag: @js($activeTagSlug ?? ''),
        initialQuery: @js($searchQuery ?? ''),
        initialTotal: {{ $articles->total() }}
    })"
>
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Tous les articles</h2>
        <span class="text-sm text-slate-500" x-text="(hasLoadedSpa ? meta.total : {{ $articles->total() }}) + ' article(s)'">
            {{ $articles->total() }} article(s)
        </span>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 mb-8 space-y-4">
        <div class="flex flex-wrap items-center gap-3">
            <input
                type="search"
                x-model.debounce.300ms="q"
                @input="loadArticles(1)"
                placeholder="Rechercher un article par mot-clé (ex: Laravel, MySQL, entretien)..."
                aria-label="Rechercher un article"
                class="flex-1 min-w-64 rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
            <button
                type="button"
                x-show="q !== '' || category !== '' || tag !== ''"
                @click="resetFilters()"
                class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50"
            >
                Réinitialiser
            </button>
            <span x-show="loading" class="text-xs font-semibold text-indigo-600">Recherche en cours...</span>
        </div>

        @if($categories->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2" aria-label="Filtrer par catégorie">
                <a href="{{ route('home') }}"
                   @click.prevent="selectCategory('')"
                   :class="category === '' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $activeCategorySlug === null ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                    Tous
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('home', ['category' => $category->slug]) }}"
                       @click.prevent="selectCategory('{{ $category->slug }}')"
                       :class="category === '{{ $category->slug }}' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $activeCategorySlug === $category->slug ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                        {{ $category->name }} ({{ $category->articles_count }})
                    </a>
                @endforeach
            </div>
        @endif

        @if($tags->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2 pt-1 border-t border-slate-100" aria-label="Filtrer par tag">
                <span class="text-xs font-semibold text-slate-500">Tags :</span>
                @foreach($tags as $tag)
                    <a href="{{ route('home', ['tag' => $tag->slug]) }}"
                       @click.prevent="selectTag('{{ $tag->slug }}')"
                       :class="tag === '{{ $tag->slug }}' ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                       class="px-2.5 py-1 rounded-md text-xs font-medium border transition {{ $activeTagSlug === $tag->slug ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div x-show="error" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" x-text="error"></div>

    <!-- Rendu initial SSR (visible jusqu'au premier appel SPA) -->
    <div x-show="!hasLoadedSpa">
        @if($articles->isEmpty())
            <div class="bg-white border border-slate-200 rounded-xl p-10 text-center space-y-4">
                <p class="text-slate-700 font-medium">
                    @if($activeCategorySlug !== null || $activeTagSlug !== null || $searchQuery !== null)
                        Aucun article publié dans cette catégorie pour le moment.
                    @else
                        Aucun article publié pour le moment.
                    @endif
                </p>
                @if($activeCategorySlug !== null || $activeTagSlug !== null || $searchQuery !== null)
                    <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition">
                        Voir tous les articles
                    </a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($articles as $article)
                    <article class="flex flex-col bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200">
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                                @if($article->category)
                                    <span class="inline-flex items-center px-2.5 py-0.5 font-semibold rounded-full border {{ $article->category->badgeClasses() }}">
                                        {{ $article->category->name }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 font-semibold rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                                        Général
                                    </span>
                                @endif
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

                            @if($article->tags->isNotEmpty())
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach($article->tags as $tag)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                            #{{ $tag->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="pt-4 mt-5 border-t border-slate-100 flex items-center justify-between text-xs">
                                <div>
                                    @if($article->user)
                                        <a href="{{ route('laureates.show', $article->user->id) }}" class="font-semibold text-slate-900 hover:text-indigo-600">
                                            {{ $article->author_name ?: $article->user->name }}
                                        </a>
                                    @else
                                        <p class="font-semibold text-slate-900">{{ $article->author_name }}</p>
                                    @endif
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
    </div>

    <!-- Rendu réactif SPA Alpine.js (après appel API) -->
    <div x-show="hasLoadedSpa" x-cloak>
        <div x-show="articles.length === 0" class="bg-white border border-slate-200 rounded-xl p-10 text-center space-y-4">
            <p class="text-slate-700 font-medium">Aucun article ne correspond à votre recherche.</p>
            <button type="button" @click="resetFilters()" class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition">
                Réinitialiser les filtres
            </button>
        </div>

        <div x-show="articles.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="article in articles" :key="article.id">
                <article class="flex flex-col bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                            <span x-show="article.category"
                                  :class="article.category ? article.category.badge_classes : ''"
                                  class="inline-flex items-center px-2.5 py-0.5 font-semibold rounded-full border"
                                  x-text="article.category ? article.category.name : 'Général'">
                            </span>
                            <span x-text="article.reading_time + ' min de lecture'"></span>
                        </div>

                        <h3 class="mt-3 text-lg font-bold text-slate-900 hover:text-indigo-600 transition">
                            <a :href="article.url" x-text="article.title"></a>
                        </h3>

                        <p class="mt-2 text-sm text-slate-600 flex-1 line-clamp-3" x-text="article.excerpt"></p>

                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <template x-for="tagItem in (article.tags || [])" :key="tagItem.id">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700"
                                      x-text="'#' + tagItem.name"></span>
                            </template>
                        </div>

                        <div class="pt-4 mt-5 border-t border-slate-100 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-semibold text-slate-900" x-text="article.author_name"></p>
                                <p class="text-slate-400" x-text="article.published_date"></p>
                            </div>
                            <a :href="article.url" class="font-semibold text-indigo-600 hover:text-indigo-700">
                                Lire &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        <div x-show="meta.last_page > 1" class="mt-8 flex items-center justify-center gap-3">
            <button type="button" @click="goToPage(meta.current_page - 1)" :disabled="meta.current_page <= 1"
                    class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold disabled:opacity-50">
                Précédent
            </button>
            <span class="text-xs font-medium text-slate-600" x-text="'Page ' + meta.current_page + ' / ' + meta.last_page"></span>
            <button type="button" @click="goToPage(meta.current_page + 1)" :disabled="meta.current_page >= meta.last_page"
                    class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold disabled:opacity-50">
                Suivant
            </button>
        </div>
    </div>
</section>
@endsection
