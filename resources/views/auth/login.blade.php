@extends('layouts.auth')
@section('title', 'Connexion')

@section('content')
<h2 class="text-3xl font-bold text-gray-900 mb-1">Connexion</h2>
<p class="text-gray-500 mb-7">Heureux de vous revoir !</p>

{{-- Tab switcher --}}
<div class="flex bg-gray-100 rounded-xl p-1 mb-7">
    <a href="{{ route('auth.login') }}"
       class="flex-1 text-center py-2 rounded-lg text-sm font-semibold bg-white shadow text-gray-900 transition">
        Connexion
    </a>
    <a href="{{ route('auth.register') }}"
       class="flex-1 text-center py-2 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 transition">
        Inscription
    </a>
</div>

@if($errors->any())
    <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('auth.login') }}" class="space-y-5">
    @csrf

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="exemple@email.com"
               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('email') border-red-300 @enderror">
    </div>

    <div>
        <div class="flex justify-between items-center mb-1.5">
            <label class="text-sm font-medium text-gray-700">Mot de passe</label>
            <a href="{{ route('password.forgot.form') }}" class="text-sm text-blue-600 hover:underline">Oublié ?</a>
        </div>
        <div class="relative password-field">
            <input type="password" name="password" placeholder="••••••••"
                   class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('password') border-red-300 @enderror">
            <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl transition text-sm">
        Se connecter
    </button>
</form>

@endsection