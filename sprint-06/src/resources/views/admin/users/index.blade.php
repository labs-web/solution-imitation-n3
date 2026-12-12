@extends('layouts.app')

@section('title', 'Administration des Rôles Utilisateurs — Blog des Lauréats')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Administration des Rôles Utilisateurs</h1>
            <p class="mt-1 text-sm text-slate-600">Attribuez les rôles natifs Laravel (Admin, Modérateur, Lauréat, Apprenant) aux comptes inscrits.</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm divide-y divide-slate-100">
        @foreach($users as $managedUser)
            <div class="p-5 flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="font-bold text-slate-900">{{ $managedUser->name }}</span>
                        @php($currentRole = $managedUser->role ?? \App\Enums\UserRole::Laureate)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $currentRole->badgeClasses() }}">
                            {{ $currentRole->label() }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">
                        {{ $managedUser->email }}
                        @if($managedUser->promotion)
                            &bull; {{ $managedUser->promotion }}
                        @endif
                        &bull; {{ $managedUser->articles_count ?? 0 }} article(s)
                    </p>
                </div>

                <form action="{{ route('admin.users.updateRole', $managedUser) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    @method('PUT')
                    <label for="role-{{ $managedUser->id }}" class="sr-only">Rôle pour {{ $managedUser->name }}</label>
                    <select id="role-{{ $managedUser->id }}" name="role"
                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm bg-white">
                        @foreach($roles as $roleOption)
                            <option value="{{ $roleOption->value }}" @selected($currentRole === $roleOption)>
                                {{ $roleOption->label() }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="px-3.5 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition">
                        Enregistrer
                    </button>
                </form>
            </div>
        @endforeach
    </div>

    <div>
        {{ $users->links() }}
    </div>
</section>
@endsection
