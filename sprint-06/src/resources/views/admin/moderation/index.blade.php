@extends('layouts.app')

@section('title', 'Modération Éditoriale — Admin')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">File de Modération Éditoriale</h1>
        <p class="mt-1 text-sm text-slate-600">Validez pour publier ou renvoyez en brouillon avec un motif explicite.</p>
    </div>

    @error('rejection_reason')
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
            {{ $message }}
        </div>
    @enderror

    @if($articles->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center text-slate-600">
            Aucun article en attente de relecture pour le moment.
        </div>
    @else
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm divide-y divide-slate-100">
            @foreach($articles as $article)
                <div class="p-6 space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-semibold border {{ $article->status->badgeClasses() }}">
                                    {{ $article->status->label() }}
                                </span>
                                @if($article->category)
                                    <span class="px-2.5 py-0.5 rounded-full font-semibold border {{ $article->category->badgeClasses() }}">
                                        {{ $article->category->name }}
                                    </span>
                                @endif
                                <span class="text-slate-500">Par {{ $article->author_name }}</span>
                            </div>
                            <h2 class="text-lg font-bold text-slate-900">{{ $article->title }}</h2>
                            <p class="text-sm text-slate-600">{{ $article->excerpt }}</p>
                        </div>

                        <form action="{{ route('admin.moderation.publish', $article) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                Publier
                            </button>
                        </form>
                    </div>

                    <form action="{{ route('admin.moderation.reject', $article) }}" method="POST" class="flex flex-wrap items-center gap-2">
                        @csrf
                        <input
                            type="text"
                            name="rejection_reason"
                            required
                            placeholder="Motif de renvoi obligatoire (min. 5 caractères)..."
                            class="flex-1 min-w-64 rounded-lg border border-slate-300 px-3 py-1.5 text-sm"
                        >
                        <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-red-200 text-red-700 text-xs font-semibold hover:bg-red-50">
                            Renvoyer en brouillon
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    @endif
</section>
@endsection
