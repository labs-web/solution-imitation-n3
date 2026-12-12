@extends('layouts.app')

@section('title', 'Admin Catégories — Blog des Lauréats')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Administration des Catégories</h1>
            <p class="mt-1 text-sm text-slate-600">Gérez les catégories du blog. Une catégorie liée à des articles ne peut pas être supprimée.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
            + Nouvelle catégorie
        </a>
    </div>

    @if($categories->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center">
            <p class="text-slate-600">Aucune catégorie enregistrée pour le moment.</p>
        </div>
    @else
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm divide-y divide-slate-100">
            @foreach($categories as $category)
                <div class="p-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded-full border {{ $category->badgeClasses() }}">
                                {{ $category->name }}
                            </span>
                            <span class="text-xs font-mono text-slate-500">{{ $category->slug }}</span>
                            <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full bg-slate-100 text-slate-700">
                                {{ $category->articles_count }} article(s)
                            </span>
                        </div>
                        @if($category->description)
                            <p class="text-sm text-slate-600">{{ $category->description }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                            Modifier
                        </a>

                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                              onsubmit="return confirm('Supprimer cette catégorie ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 transition">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
