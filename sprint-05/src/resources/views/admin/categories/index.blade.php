@extends('layouts.app')

@section('title', 'Admin Catégories SPA — Blog des Lauréats')

@section('content')
@php
    $initialCategories = \App\Http\Resources\CategoryResource::collection($categories)->resolve();
@endphp

<section
    class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6"
    x-data="categoryManager({
        endpoint: '{{ route('api.v1.admin.categories.index') }}',
        initialCategories: @js($initialCategories),
        colors: @js(\App\Models\Category::ALLOWED_COLORS)
    })"
>
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Administration des Catégories</h1>
            <p class="mt-1 text-sm text-slate-600">Gérez les catégories en SPA sans rechargement. Une catégorie liée à des articles est protégée.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}"
           x-show="!ready"
           class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
            + Nouvelle catégorie
        </a>
    </div>

    <div x-show="flash" x-cloak
         :class="flashType === 'error' ? 'border-red-200 bg-red-50 text-red-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800'"
         class="rounded-xl border px-4 py-3 text-sm font-medium flex items-center justify-between gap-4">
        <span x-text="flash"></span>
        <button type="button" @click="flash = null" class="text-xs font-bold">Fermer</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Formulaire SPA Création / Édition -->
        <div x-show="ready" x-cloak class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 h-fit">
            <h2 class="text-lg font-bold text-slate-900 mb-4" x-text="editingId ? 'Modifier la catégorie' : 'Nouvelle catégorie'"></h2>

            <form @submit.prevent="saveCategory()" class="space-y-4">
                <div>
                    <label for="spa_name" class="block text-sm font-semibold text-slate-800 mb-1">Nom de la catégorie *</label>
                    <input type="text" id="spa_name" x-model="form.name" required placeholder="Ex: Sécurité Laravel"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    <template x-if="errors.name">
                        <p class="mt-1 text-xs font-medium text-red-600" x-text="errors.name[0]"></p>
                    </template>
                </div>

                <div>
                    <label for="spa_color" class="block text-sm font-semibold text-slate-800 mb-1">Couleur du badge *</label>
                    <select id="spa_color" x-model="form.color" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                        <template x-for="(label, value) in colors" :key="value">
                            <option :value="value" x-text="label"></option>
                        </template>
                    </select>
                    <template x-if="errors.color">
                        <p class="mt-1 text-xs font-medium text-red-600" x-text="errors.color[0]"></p>
                    </template>
                </div>

                <div>
                    <label for="spa_description" class="block text-sm font-semibold text-slate-800 mb-1">Description</label>
                    <textarea id="spa_description" x-model="form.description" rows="3" placeholder="Brève description du thème..."
                              class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm"></textarea>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <button type="submit" :disabled="submitting"
                            class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 disabled:opacity-50 transition">
                        <span x-text="editingId ? 'Mettre à jour' : 'Enregistrer'"></span>
                    </button>
                    <button type="button" x-show="editingId" @click="cancelEdit()"
                            class="px-3.5 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Annuler
                    </button>
                </div>
            </form>
        </div>

        <!-- Liste SPA réactive -->
        <div x-show="ready" x-cloak class="lg:col-span-2">
            <div x-show="categories.length === 0" class="bg-white border border-slate-200 rounded-xl p-10 text-center">
                <p class="text-slate-600">Aucune catégorie enregistrée pour le moment.</p>
            </div>

            <div x-show="categories.length > 0" class="bg-white border border-slate-200 rounded-2xl shadow-sm divide-y divide-slate-100">
                <template x-for="category in categories" :key="category.id">
                    <div class="p-6 flex flex-wrap items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span :class="category.badge_classes"
                                      class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded-full border"
                                      x-text="category.name"></span>
                                <span class="text-xs font-mono text-slate-500" x-text="category.slug"></span>
                                <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full bg-slate-100 text-slate-700"
                                      x-text="(category.articles_count ?? 0) + ' article(s)'"></span>
                            </div>
                            <p x-show="category.description" class="text-sm text-slate-600" x-text="category.description"></p>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="startEdit(category)"
                                    class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Modifier
                            </button>
                            <button type="button" @click="removeCategory(category)"
                                    class="px-3 py-1.5 rounded-lg border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 transition">
                                Supprimer
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Rendu initial SSR (visible sans JavaScript et tests Blade) -->
    <div x-show="!ready">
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
    </div>
</section>
@endsection
