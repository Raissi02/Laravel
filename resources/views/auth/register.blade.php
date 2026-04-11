@extends('layouts.auth')
@section('title', 'Inscription')

@section('content')
<h2 class="text-3xl font-bold text-gray-900 mb-1">Créer un compte</h2>
<p class="text-gray-500 mb-7">Rejoignez notre communauté de passionnés.</p>

{{-- Tab switcher --}}
<div class="flex bg-gray-100 rounded-xl p-1 mb-7">
    <a href="{{ route('auth.login') }}"
       class="flex-1 text-center py-2 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 transition">
        Connexion
    </a>
    <a href="{{ route('auth.register') }}"
       class="flex-1 text-center py-2 rounded-lg text-sm font-semibold bg-white shadow text-gray-900 transition">
        Inscription
    </a>
</div>

@if($errors->any())
    <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('auth.register') }}" class="space-y-5">
    @csrf

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Prénom</label>
            <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="Jean"
                   class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('first_name') border-red-300 @enderror">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom</label>
            <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Dupont"
                   class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('last_name') border-red-300 @enderror">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="exemple@email.com"
               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('email') border-red-300 @enderror">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Mot de passe</label>
        <div class="relative password-field">
            <input type="password" name="password" placeholder="••••••••"
                   class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('password') border-red-300 @enderror">
            <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirmer le mot de passe</label>
        <div class="relative password-field">
            <input type="password" name="password_confirmation" placeholder="••••••••"
                   class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
            <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit"
    class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-semibold py-3.5 rounded-xl transition-colors duration-200 text-sm shadow-sm hover:shadow-md focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 active:scale-[0.98]">
        Créer mon compte
    </button>   
</form>

@endsection