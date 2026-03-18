@extends('layouts.auth')
@section('title', 'Mot de passe oublié')

@section('content')
<h2 class="text-3xl font-bold text-gray-900 mb-1">Mot de passe oublié</h2>
<p class="text-gray-500 mb-7">Entrez votre email pour recevoir un lien de réinitialisation.</p>

@if(session('status'))
    <div class="mb-5 bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm space-y-3">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
            </svg>
            {{ session('status') }}
        </div>
        @if(session('resetUrl'))
            <div class="border-t border-green-200 pt-3">
                <p class="text-xs text-green-700 mb-2 font-medium">
                    Lien de réinitialisation (cliquez pour continuer) :
                </p>
                <a href="{{ session('resetUrl') }}"
                   class="text-xs text-blue-600 hover:underline break-all">
                    {{ session('resetUrl') }}
                </a>
            </div>
        @endif
    </div>
@endif

@if($errors->any())
    <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('password.forgot.send') }}" class="space-y-5">
    @csrf
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Adresse email</label>
        <input type="email" name="email" value="{{ old('email') }}"
               placeholder="exemple@email.com" required autofocus
               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none
                      focus:ring-2 focus:ring-brand/30 focus:border-brand transition
                      @error('email') border-red-300 @enderror">
    </div>

    <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl transition text-sm">
        Envoyer le lien
    </button>
</form>

<div class="mt-6 text-center">
    <a href="{{ route('auth.login') }}"
       class="text-sm text-gray-500 hover:text-gray-800 transition flex items-center justify-center gap-1">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour à la connexion
    </a>
</div>
@endsection
