@extends('layouts.app')

@section('title', 'Mon Profil Lauréat — Blog des Lauréats')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mon Profil Lauréat</h1>
            <p class="mt-1 text-sm text-slate-600">Ces informations apparaissent dans l'annuaire public des lauréats.</p>
        </div>
        <a href="{{ route('laureates.show', $user->id) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
            Voir ma fiche publique &rarr;
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-800 mb-1">Nom complet *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    @error('name')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="promotion" class="block text-sm font-semibold text-slate-800 mb-1">Promotion</label>
                    <input type="text" id="promotion" name="promotion" value="{{ old('promotion', $user->promotion) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm" placeholder="Ex: Promo 2025">
                    @error('promotion')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="linkedin_url" class="block text-sm font-semibold text-slate-800 mb-1">Profil LinkedIn</label>
                    <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $user->linkedin_url) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm" placeholder="https://linkedin.com/in/...">
                    @error('linkedin_url')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="github_url" class="block text-sm font-semibold text-slate-800 mb-1">Profil GitHub</label>
                    <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $user->github_url) }}"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm" placeholder="https://github.com/...">
                    @error('github_url')
                        <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="bio" class="block text-sm font-semibold text-slate-800 mb-1">Biographie</label>
                <textarea id="bio" name="bio" rows="4"
                          class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('bio', $user->bio) }}</textarea>
                @error('bio')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                Enregistrer mon profil
            </button>
        </form>
    </div>
</section>
@endsection
