@extends('layouts.app')

@section('title', 'Annuaire des Lauréats — Blog des Lauréats')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">Annuaire des Lauréats</h1>
        <p class="mt-2 text-sm text-slate-600">Découvrez les diplômés de Solicode Tanger, leurs parcours et leurs articles publiés.</p>
    </div>

    @if($laureates->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center">
            <p class="text-slate-600">Aucun lauréat inscrit pour le moment.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($laureates as $laureate)
                <article class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded-full font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                {{ $laureate->promotion ?? 'Lauréat Solicode' }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full font-medium bg-slate-100 text-slate-700">
                                {{ $laureate->articles_count }} article(s)
                            </span>
                        </div>

                        <h2 class="mt-3 text-lg font-bold text-slate-900">
                            <a href="{{ route('laureates.show', $laureate->id) }}" class="hover:text-indigo-600 transition">
                                {{ $laureate->name }}
                            </a>
                        </h2>

                        @if($laureate->bio)
                            <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $laureate->bio }}</p>
                        @endif
                    </div>

                    <div class="pt-4 mt-5 border-t border-slate-100 flex items-center justify-between text-xs font-semibold">
                        <div class="flex items-center gap-3 text-slate-600">
                            @if($laureate->linkedin_url)
                                <a href="{{ $laureate->linkedin_url }}" target="_blank" rel="noopener" class="hover:text-indigo-600">LinkedIn</a>
                            @endif
                            @if($laureate->github_url)
                                <a href="{{ $laureate->github_url }}" target="_blank" rel="noopener" class="hover:text-indigo-600">GitHub</a>
                            @endif
                        </div>
                        <a href="{{ route('laureates.show', $laureate->id) }}" class="text-indigo-600 hover:text-indigo-700">
                            Voir le profil &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
