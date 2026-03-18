<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Connexion') — AutoMoto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="font-sans antialiased h-screen flex">

    {{-- Left panel --}}
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-900 via-blue-800 to-purple-900 flex-col items-center justify-center p-12 text-white">
        <div class="w-16 h-16 border-2 border-blue-400 rounded-2xl flex items-center justify-center mb-6">
            <svg class="w-9 h-9 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0M5 9l1.5-5h11L19 9H5z"/>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-center mb-3">Bienvenue sur AutoMoto</h1>
        <p class="text-blue-200 text-center text-lg leading-relaxed">
            La plateforme numéro 1 pour acheter, vendre et comparer vos véhicules préférés.
        </p>
    </div>

    {{-- Right panel --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 sm:px-16 lg:px-20 bg-white overflow-y-auto">
        <div class="max-w-md w-full mx-auto">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-gray-500 hover:text-gray-800 text-sm mb-8 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Retour
            </a>

            @yield('content')

            <p class="mt-8 text-center text-xs text-gray-400">
                <a href="{{ route('auth.admin-login') }}" class="hover:text-gray-600 transition">Accès administration</a>
            </p>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.password-toggle').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.closest('.password-field').querySelector('input');
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
});
</script>
</body>
</html>
