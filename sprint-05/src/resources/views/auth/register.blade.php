@extends('layouts.app')

@section('title', 'Inscription — Blog des Lauréats')

@section('content')
<section class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-slate-900">Créer un compte Lauréat</h1>
        <p class="mt-1 text-sm text-slate-600">Partagez vos retours d'expérience avec les apprenants.</p>

        <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-800 mb-1">Nom complet *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @error('name')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-800 mb-1">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @error('email')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="promotion" class="block text-sm font-semibold text-slate-800 mb-1">Promotion</label>
                <input type="text" id="promotion" name="promotion" value="{{ old('promotion') }}" placeholder="Ex: Promo 2025"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @error('promotion')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-800 mb-1">Mot de passe * (8 caractères minimum)</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @error('password')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-800 mb-1">Confirmer le mot de passe *</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                S'inscrire
            </button>
        </form>
    </div>
</section>
@endsection
