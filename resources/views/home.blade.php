@extends('layouts.app')
@section('title', 'Accueil')

@section('content')

{{-- ── HERO ── --}}
<section class="bg-gradient-to-br from-blue-900 via-blue-800 to-purple-900 text-white py-20">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4 leading-tight">
            Trouvez la voiture de vos rêves
        </h1>
        <p class="text-blue-200 text-lg mb-10">
            Comparez les meilleurs modèles, consultez les avis et trouvez la bonne
            affaire parmi des milliers d'annonces.
        </p>

        {{-- Live stats --}}
        <div class="flex justify-center gap-8 mb-10 text-sm">
            <div class="text-center">
                <p class="text-2xl font-bold text-white">{{ $totalCars }}</p>
                <p class="text-blue-300 text-xs mt-0.5">Voitures neuves</p>
            </div>
            <div class="w-px bg-blue-700"></div>
            <div class="text-center">
                <p class="text-2xl font-bold text-white">{{ $totalUsed }}</p>
                <p class="text-blue-300 text-xs mt-0.5">Occasions</p>
            </div>
            <div class="w-px bg-blue-700"></div>
            <div class="text-center">
                <p class="text-2xl font-bold text-white">{{ $totalTopics }}</p>
                <p class="text-blue-300 text-xs mt-0.5">Sujets forum</p>
            </div>
        </div>

        {{-- Search bar --}}
        <form action="{{ route('cars.index') }}" method="GET"
              class="bg-white rounded-2xl p-3 flex flex-col sm:flex-row gap-3 shadow-2xl">
            <select name="brand"
                    class="flex-1 px-4 py-3 text-gray-700 text-sm bg-transparent border-0 focus:outline-none focus:ring-0">
                <option value="">Toutes les marques</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                @endforeach
            </select>
            <div class="w-px bg-gray-200 hidden sm:block"></div>
            <select name="budget"
                    class="flex-1 px-4 py-3 text-gray-700 text-sm bg-transparent border-0 focus:outline-none focus:ring-0">
                <option value="">Budget max</option>
                <option value="15000">15 000 €</option>
                <option value="25000">25 000 €</option>
                <option value="40000">40 000 €</option>
                <option value="60000">60 000 €</option>
                <option value="100000">100 000 €</option>
            </select>
            <div class="w-px bg-gray-200 hidden sm:block"></div>
            <select name="fuel"
                    class="flex-1 px-4 py-3 text-gray-700 text-sm bg-transparent border-0 focus:outline-none focus:ring-0">
                <option value="">Carburant</option>
                <option value="Essence">Essence</option>
                <option value="Diesel">Diesel</option>
                <option value="Hybride">Hybride</option>
                <option value="Électrique">Électrique</option>
            </select>
            <button type="submit"
                    class="bg-amber-500 hover:bg-amber-400 text-white font-semibold px-8 py-3 rounded-xl transition flex items-center gap-2 justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                </svg>
                Rechercher
            </button>
        </form>
    </div>
</section>

{{-- ── BRANDS GRID ── --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="text-2xl font-bold text-gray-900 mb-1">Voitures Neuves</h2>
    <p class="text-gray-500 text-sm mb-8">Sélectionnez une marque pour explorer les modèles disponibles</p>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($brands as $brand)
            <a href="{{ route('cars.brand', $brand) }}"
               class="bg-white border border-gray-100 rounded-2xl p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                {{-- Brand logo / letter --}}
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 text-white font-bold text-lg"
                     style="background-color: {{ $brand->color }}">
                    @if($brand->logo)
                        <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="w-8 h-8 object-contain">
                    @else
                        {{ strtoupper(substr($brand->name, 0, 1)) }}
                    @endif
                </div>

                <h3 class="font-semibold text-gray-900 text-sm">{{ $brand->name }}</h3>
                <p class="text-gray-400 text-xs mb-3">{{ $brand->country }}</p>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                        {{ $brand->cars_new_count }} modèle{{ $brand->cars_new_count > 1 ? 's' : '' }}
                    </span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-brand transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- ── LATEST OCCASIONS ── --}}
@if($latestUsed->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Dernières occasions</h2>
            <p class="text-gray-500 text-sm mt-1">Les annonces les plus récentes</p>
        </div>
        <a href="{{ route('occasions.index') }}"
           class="text-sm font-medium text-brand hover:underline flex items-center gap-1">
            Voir toutes les annonces
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($latestUsed as $car)
            <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition-all duration-200">
        <a href="{{ route('occasions.show', $car) }}"
           class="block relative h-40 flex items-center justify-center"
                 style="background-color: {{ $car->brand->color ?? '#6B7280' }}">
                    @if($car->main_image)
                        <img src="{{ asset('storage/' . $car->main_image) }}" class="h-full w-full object-cover">
                    @else
                        <span class="text-5xl">🚙</span>
                    @endif
                    <span class="absolute top-2 left-2 bg-black/40 text-white text-xs px-2 py-0.5 rounded-full">
                        {{ $car->created_at->diffForHumans() }}
                    </span>
                </a>
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-bold text-gray-900 text-sm">{{ $car->brand->name }} {{ $car->model }}</h3>
                        <span class="text-amber-500 font-bold shrink-0 ml-2">{{ $car->formatted_price }}</span>
                    </div>
                    <div class="flex gap-3 text-xs text-gray-400 mb-3">
                        <span>{{ $car->year }}</span>
                        <span>{{ $car->formatted_mileage }}</span>
                        <span>{{ $car->fuel_type }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">{{ $car->seller_name }}</span>
                        @if($car->phone)
                            <a href="tel:{{ $car->phone }}" class="text-xs text-brand font-semibold hover:underline">Contacter</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ── FORUM HIGHLIGHTS ── --}}
@if($latestTopics->isNotEmpty())
<section class="bg-gray-50 border-t border-gray-100 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Forum — Sujets populaires</h2>
                <p class="text-gray-500 text-sm mt-1">Rejoignez la discussion</p>
            </div>
            <a href="{{ route('forum.index') }}"
               class="text-sm font-medium text-brand hover:underline flex items-center gap-1">
                Voir le forum
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($latestTopics as $topic)
                <a href="{{ route('forum.index') }}#topic-{{ $topic->id }}"
                   class="bg-white rounded-2xl border border-gray-100 p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 block">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $topic->category_color }}">
                            {{ $topic->category }}
                        </span>
                        <div class="flex items-center gap-1 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                            </svg>
                            {{ $topic->likes }}
                        </div>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2">{{ $topic->title }}</h3>
                    <p class="text-xs text-gray-400 line-clamp-2">{{ $topic->content }}</p>
                    <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-50">
                        <div class="w-6 h-6 bg-gray-200 rounded-full overflow-hidden flex items-center justify-center text-xs font-semibold text-gray-600 shrink-0">
                            @if($topic->user->avatar_url)
                                <img src="{{ $topic->user->avatar_url }}" class="w-full h-full object-cover">
                            @else
                                {{ $topic->user->initials }}
                            @endif
                        </div>
                        <span class="text-xs text-gray-500">{{ $topic->user->first_name }}</span>
                        <span class="text-xs text-gray-300 ml-auto">{{ $topic->created_at->diffForHumans() }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── WHY US ── --}}
<section class="bg-white border-t border-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-12">Pourquoi nous choisir ?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
            @foreach([
                ['🛡️', 'Garantie Certifiée', 'Tous nos véhicules sont inspectés et garantis pour votre tranquillité.', 'bg-blue-50'],
                ['🚚', 'Livraison à Domicile', 'Recevez votre nouvelle voiture directement chez vous, partout en France.', 'bg-green-50'],
                ['🎧', 'Service Client 24/7', 'Une équipe d\'experts à votre écoute pour vous accompagner.', 'bg-yellow-50'],
            ] as [$icon, $title, $desc, $bg])
                <div class="flex flex-col items-center">
                    <div class="w-14 h-14 {{ $bg }} rounded-2xl flex items-center justify-center text-2xl mb-4">
                        {{ $icon }}
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">{{ $title }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
