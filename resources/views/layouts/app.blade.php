<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AutoMoto') — La plateforme automobile N°1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#2563EB', dark: '#1D4ED8' },
                        accent: '#F59E0B',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .fade-in { animation: fadeIn .25s ease; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:none; } }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

{{-- ── NAVBAR ── --}}
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-xl text-brand">
                <div class="w-8 h-8 bg-brand rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0M5 9l1.5-5h11L19 9H5zm0 0H3m16 0h2"/>
                    </svg>
                </div>
                AutoMoto
            </a>

            {{-- Nav links (desktop) --}}
            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('cars.index') }}"
                   class="text-sm font-medium {{ request()->routeIs('cars.*') ? 'text-brand' : 'text-gray-600 hover:text-brand' }} transition">
                    Voitures Neuves
                </a>
                <a href="{{ route('cars.compare') }}"
                   id="nav-compare-link"
                   class="text-sm font-medium {{ request()->routeIs('cars.compare') ? 'text-brand' : 'text-gray-600 hover:text-brand' }} transition"
                   onclick="navigateToComparator(event)">
                    Comparer
                </a>
                <a href="{{ route('occasions.index') }}"
                   class="text-sm font-medium {{ request()->routeIs('occasions.*') ? 'text-brand' : 'text-gray-600 hover:text-brand' }} transition">
                    Occasions
                </a>
                <a href="{{ route('forum.index') }}"
                   class="text-sm font-medium {{ request()->routeIs('forum.*') ? 'text-brand' : 'text-gray-600 hover:text-brand' }} transition">
                    Forum
                </a>
            </div>

            {{-- Auth area --}}
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('account') }}" class="flex items-center gap-2 text-sm text-gray-700 hover:text-brand transition">
                        <div class="w-8 h-8 bg-brand/10 rounded-full overflow-hidden flex items-center justify-center text-brand font-semibold text-xs shrink-0">
                            @if(auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}"
                                     class="w-full h-full object-cover"
                                     alt="{{ auth()->user()->initials }}">
                            @else
                                {{ auth()->user()->initials }}
                            @endif
                        </div>
                        <span class="hidden sm:block">Mon compte</span>
                    </a>
                    <form method="POST" action="{{ route('auth.logout') }}">
                        @csrf
                        <button class="hidden sm:flex items-center gap-1 text-sm text-red-500 hover:text-red-700 font-medium transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Déconnexion
                        </button>
                    </form>
                @else
                    <a href="{{ route('auth.login') }}"
                       class="hidden sm:block text-sm font-medium text-gray-600 hover:text-brand transition">
                        Connexion
                    </a>
                    <a href="{{ route('auth.register') }}"
                       class="hidden sm:block bg-brand text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-brand-dark transition">
                        S'inscrire
                    </a>
                @endauth

                {{-- Mobile hamburger --}}
                <button id="mobile-menu-btn"
                        onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                        class="md:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white">
        <div class="max-w-7xl mx-auto px-4 py-3 space-y-1">
            <a href="{{ route('cars.index') }}"
               class="block px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('cars.*') ? 'bg-brand/10 text-brand' : 'text-gray-600 hover:bg-gray-50' }} transition">
                Voitures Neuves
            </a>
            <a href="{{ route('cars.compare') }}"
               class="block px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('cars.compare') ? 'bg-brand/10 text-brand' : 'text-gray-600 hover:bg-gray-50' }} transition"
               onclick="navigateToComparator(event)">
                Comparer
            </a>
            <a href="{{ route('occasions.index') }}"
               class="block px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('occasions.*') ? 'bg-brand/10 text-brand' : 'text-gray-600 hover:bg-gray-50' }} transition">
                Occasions
            </a>
            <a href="{{ route('forum.index') }}"
               class="block px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('forum.*') ? 'bg-brand/10 text-brand' : 'text-gray-600 hover:bg-gray-50' }} transition">
                Forum
            </a>
            <div class="border-t border-gray-100 pt-2 mt-2">
                @auth
                    <a href="{{ route('account') }}"
                       class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        Mon compte
                    </a>
                    <form method="POST" action="{{ route('auth.logout') }}">
                        @csrf
                        <button class="block w-full text-left px-3 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition">
                            Déconnexion
                        </button>
                    </form>
                @else
                    <a href="{{ route('auth.login') }}"
                       class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        Connexion
                    </a>
                    <a href="{{ route('auth.register') }}"
                       class="block px-3 py-2.5 rounded-xl text-sm font-medium text-brand hover:bg-brand/5 transition">
                        S'inscrire
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- Flash messages --}}
@if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm fade-in flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
            </svg>
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm fade-in flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
            </svg>
            {{ session('error') }}
        </div>
    </div>
@endif

{{-- Main content --}}
<main>
    @yield('content')
</main>

{{-- Footer --}}
<footer class="bg-gray-900 text-gray-400 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-2 text-white font-bold text-lg mb-3">
                    <div class="w-7 h-7 bg-brand rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0M5 9l1.5-5h11L19 9H5z"/>
                        </svg>
                    </div>
                    AutoMoto
                </div>
                <p class="text-sm">La plateforme numéro 1 pour acheter, vendre et comparer vos véhicules préférés.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Navigation</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('cars.index') }}" class="hover:text-white transition">Voitures Neuves</a></li>
                    <li><a href="{{ route('occasions.index') }}" class="hover:text-white transition">Occasions</a></li>
                    <li><a href="{{ route('forum.index') }}" class="hover:text-white transition">Forum</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Compte</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('auth.login') }}" class="hover:text-white transition">Connexion</a></li>
                    <li><a href="{{ route('auth.register') }}" class="hover:text-white transition">Inscription</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">Contact</h4>
                <p class="text-sm">contact@automoto.fr</p>
                <p class="text-sm mt-1">01 23 45 67 89</p>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-10 pt-6 text-sm text-center">
            © {{ date('Y') }} AutoMoto. Tous droits réservés.
        </div>
    </div>
</footer>

@stack('scripts')

{{-- ── FLOATING COMPARATOR BAR ── --}}
<div id="comparator-bar"
     class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-50 bg-gray-900 text-white rounded-2xl shadow-2xl px-6 py-4 flex items-center gap-5 transition-all duration-300">
    <div class="flex items-center gap-2">
        <svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        <span class="text-sm font-medium">Comparateur</span>
        <span id="comparator-count" class="bg-amber-500 text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">0</span>
    </div>
    <div id="comparator-names" class="flex gap-2 text-xs text-gray-400"></div>
    <a id="comparator-link" href="/voitures-neuves/comparer"
       class="bg-amber-500 hover:bg-amber-400 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shrink-0">
        Comparer
    </a>
    <button onclick="clearComparatorBar()" class="text-gray-500 hover:text-white transition ml-1">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>

<script>
function navigateToComparator(e) {
    const ids = getComparator();
    if (ids.length > 0) {
        e.preventDefault();
        window.location.href = '/voitures-neuves/comparer?' + ids.map(i => 'ids[]=' + i).join('&');
    }
    // If empty, fall through to normal href (shows empty state page)
}

function getComparator() {
    return JSON.parse(localStorage.getItem('comparator') || '[]');
}
function getComparatorNames() {
    return JSON.parse(localStorage.getItem('comparator_names') || '{}');
}

function clearComparatorBar() {
    localStorage.removeItem('comparator');
    localStorage.removeItem('comparator_names');
    document.getElementById('comparator-bar').classList.add('hidden');
    syncAllCardButtons();
}

function syncComparatorBar() {
    const ids = getComparator();
    const names = getComparatorNames();
    const bar = document.getElementById('comparator-bar');
    if (ids.length === 0) { bar.classList.add('hidden'); return; }
    bar.classList.remove('hidden');
    document.getElementById('comparator-count').textContent = ids.length;
    const url = '/voitures-neuves/comparer?' + ids.map(i => 'ids[]=' + i).join('&');
    document.getElementById('comparator-link').href = url;
    const namesEl = document.getElementById('comparator-names');
    if (namesEl) {
        namesEl.innerHTML = ids.map(id => `<span class="bg-gray-700 px-2 py-0.5 rounded-lg text-xs">${names[id] || 'Véhicule'}</span>`).join('');
    }
}

function syncAllCardButtons() {
    const ids = getComparator();
    document.querySelectorAll('[id^="cmp-btn-"]').forEach(btn => {
        const id = parseInt(btn.id.replace('cmp-btn-', ''));
        if (ids.includes(id)) {
            btn.classList.add('text-blue-600', 'border-blue-400', 'bg-blue-50');
            btn.classList.remove('text-gray-400');
            btn.title = 'Dans le comparateur';
        } else {
            btn.classList.remove('text-blue-600', 'border-blue-400', 'bg-blue-50');
            btn.classList.add('text-gray-400');
            btn.title = 'Ajouter au comparateur';
        }
    });
}

function toggleComparatorCard(id, name) {
    let ids = getComparator();
    let names = getComparatorNames();
    if (ids.includes(id)) {
        ids = ids.filter(i => i !== id);
        delete names[id];
    } else {
        if (ids.length >= 3) {
            alert('Vous pouvez comparer au maximum 3 véhicules.');
            return;
        }
        ids.push(id);
        names[id] = name;
    }
    localStorage.setItem('comparator', JSON.stringify(ids));
    localStorage.setItem('comparator_names', JSON.stringify(names));
    syncComparatorBar();
    syncAllCardButtons();
}

document.addEventListener('DOMContentLoaded', () => { syncComparatorBar(); syncAllCardButtons(); });
window.addEventListener('storage', () => { syncComparatorBar(); syncAllCardButtons(); });
</script>
</body>
</html>
