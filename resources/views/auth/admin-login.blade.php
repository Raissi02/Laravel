<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoAdmin — Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 min-h-screen flex items-center justify-center font-sans antialiased">

<div class="w-full max-w-md px-4">
    <div class="bg-gray-900 rounded-3xl p-10 shadow-2xl">

        {{-- Logo --}}
        <div class="flex flex-col items-center mb-8">
            <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-9 h-9 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0M5 9l1.5-5h11L19 9H5z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white">AutoAdmin</h1>
            <p class="text-gray-400 text-sm mt-1">Accès réservé aux administrateurs</p>
        </div>

        @if($errors->any())
            <div class="mb-5 bg-red-900/40 border border-red-700 text-red-300 rounded-xl px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('auth.admin-login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@auto.com') }}"
                       class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-400 text-white font-semibold py-3.5 rounded-xl transition text-sm mt-2">
                Se connecter
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-gray-300 transition">← Retour au site client</a>
        </p>
    </div>
</div>
</body>
</html>
