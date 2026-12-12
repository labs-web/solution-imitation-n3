@extends('layouts.app')

@section('title', 'Connexion — Blog des Lauréats')

@section('content')
<section class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-slate-900">Connexion Lauréat</h1>
        <p class="mt-1 text-sm text-slate-600">Connectez-vous pour gérer vos articles et votre profil.</p>

        <form action="{{ route('login.attempt') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-800 mb-1">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @error('email')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-800 mb-1">Mot de passe *</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @error('password')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                Se connecter
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-slate-600">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Créer un compte</a>
        </p>
    </div>
</section>
@endsection
