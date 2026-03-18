@extends('layouts.auth')
@section('title', 'Nouveau mot de passe')

@section('content')
<h2 class="text-3xl font-bold text-gray-900 mb-1">Nouveau mot de passe</h2>
<p class="text-gray-500 mb-7">Choisissez un nouveau mot de passe sécurisé.</p>

@if($errors->any())
    <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('password.reset.update') }}" class="space-y-5">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
        <input type="email" value="{{ $email }}" disabled
               class="w-full px-4 py-3 border border-gray-100 rounded-xl text-sm bg-gray-50 text-gray-400 cursor-not-allowed">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nouveau mot de passe</label>
        <div class="relative password-field">
            <input type="password" name="password" placeholder="••••••••" minlength="8" required
                   class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl text-sm focus:outline-none
                          focus:ring-2 focus:ring-brand/30 focus:border-brand transition
                          @error('password') border-red-300 @enderror">
            <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2
                                         text-gray-400 hover:text-gray-600 focus:outline-none">
                <i class="fas fa-eye"></i>
            </button>
        </div>
        <p class="text-xs text-gray-400 mt-1">Minimum 8 caractères</p>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirmer le mot de passe</label>
        <div class="relative password-field">
            <input type="password" name="password_confirmation" placeholder="••••••••" required
                   class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl text-sm focus:outline-none
                          focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
            <button type="button" class="password-toggle absolute right-3 top-1/2 -translate-y-1/2
                                         text-gray-400 hover:text-gray-600 focus:outline-none">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl transition text-sm">
        Réinitialiser le mot de passe
    </button>
</form>
@endsection
