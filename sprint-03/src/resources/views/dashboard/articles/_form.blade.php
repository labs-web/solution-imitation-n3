@php
    $selectedTagIds = old('tags', isset($article) ? $article->tags->pluck('id')->all() : []);
@endphp

<div class="space-y-5">
    <div>
        <label for="title" class="block text-sm font-semibold text-slate-800 mb-1">Titre de l'article *</label>
        <input type="text" id="title" name="title" value="{{ old('title', $article->title ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        @error('title')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-semibold text-slate-800 mb-1">Catégorie *</label>
        <select id="category_id" name="category_id" required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            <option value="">Choisir une catégorie...</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $article->category_id ?? 0) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <span class="block text-sm font-semibold text-slate-800 mb-2">Tags associés</span>
        <div class="flex flex-wrap gap-2">
            @foreach($tags as $tag)
                <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                           @checked(in_array($tag->id, $selectedTagIds))
                           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>#{{ $tag->name }}</span>
                </label>
            @endforeach
        </div>
        @error('tags')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="excerpt" class="block text-sm font-semibold text-slate-800 mb-1">Résumé (Excerpt) *</label>
        <textarea id="excerpt" name="excerpt" rows="2" required
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
        @error('excerpt')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="content" class="block text-sm font-semibold text-slate-800 mb-1">Contenu de l'article *</label>
        <textarea id="content" name="content" rows="8" required
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('content', $article->content ?? '') }}</textarea>
        @error('content')
            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-1">
        <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-800 cursor-pointer">
            <input type="checkbox" name="is_published" value="1"
                   @checked((bool) old('is_published', $article->is_published ?? false))
                   class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <span>Publier immédiatement sur le blog public</span>
        </label>
    </div>
</div>
