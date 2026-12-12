@extends('layouts.app')

@section('title', 'Mes Jetons API Sanctum — Espace Lauréat')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Mes Jetons d'API Sanctum</h1>
        <p class="mt-1 text-sm text-slate-600">Générez des Personal Access Tokens (Bearer) pour appeler les endpoints protégés `/api/v1/my-articles`.</p>
    </div>

    @if(session('plain_text_token'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 space-y-2">
            <p class="text-sm font-semibold text-emerald-900">Votre nouveau jeton Bearer (copiez-le maintenant, il ne sera plus réaffiché) :</p>
            <code class="block w-full overflow-x-auto rounded-lg border border-emerald-200 bg-white px-3.5 py-2 text-xs font-mono text-emerald-950">
                {{ session('plain_text_token') }}
            </code>
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
        <form action="{{ route('dashboard.tokens.store') }}" method="POST" class="flex flex-wrap items-end gap-4">
            @csrf
            <div class="flex-1 min-w-64">
                <label for="token_name" class="block text-sm font-semibold text-slate-800 mb-1">Nom du jeton *</label>
                <input type="text" id="token_name" name="token_name" value="{{ old('token_name') }}" required
                       placeholder="Ex: Postman Local, Application CLI"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @error('token_name')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                Générer un jeton
            </button>
        </form>
    </div>

    @if($tokens->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center text-slate-600">
            Aucun jeton API actif pour le moment.
        </div>
    @else
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm divide-y divide-slate-100">
            @foreach($tokens as $token)
                <div class="p-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="font-bold text-sm text-slate-900">{{ $token->name }}</p>
                        <p class="text-xs text-slate-500">
                            Créé le {{ $token->created_at?->format('d/m/Y H:i') }}
                            @if($token->last_used_at)
                                &bull; Dernière utilisation : {{ $token->last_used_at->format('d/m/Y H:i') }}
                            @endif
                        </p>
                    </div>
                    <form action="{{ route('dashboard.tokens.destroy', $token->id) }}" method="POST"
                          onsubmit="return confirm('Révoquer ce jeton ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50">
                            Révoquer
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
