@extends('layouts.app')
@section('title', 'Voitures Neuves')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Header + filters --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Voitures Neuves</h1>
            <p class="text-gray-500 text-sm">
                @if(request()->hasAny(['brand','fuel','budget']))
                    {{ $cars->total() }} modèle{{ $cars->total() > 1 ? 's' : '' }} trouvé{{ $cars->total() > 1 ? 's' : '' }}
                @else
                    {{ $brands->sum('cars_new_count') }} modèles disponibles
                @endif
            </p>
        </div>

        <form method="GET" class="flex flex-wrap gap-3">
            <select name="brand" onchange="this.form.submit()"
                    class="border border-gray-200 rounded-xl px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand/30">
                <option value="">Toutes les marques</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
            <select name="fuel" onchange="this.form.submit()"
                    class="border border-gray-200 rounded-xl px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand/30">
                <option value="">Carburant</option>
                @foreach(['Essence','Diesel','Hybride','Électrique','GPL'] as $f)
                    <option value="{{ $f }}" {{ request('fuel') === $f ? 'selected' : '' }}>{{ $f }}</option>
                @endforeach
            </select>
            <select name="budget" onchange="this.form.submit()"
                    class="border border-gray-200 rounded-xl px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand/30">
                <option value="">Budget max</option>
                @foreach([20000 => '20 000 €', 30000 => '30 000 €', 50000 => '50 000 €', 80000 => '80 000 €'] as $val => $label)
                    <option value="{{ $val }}" {{ request('budget') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @if(request()->hasAny(['brand','fuel','budget']))
                <a href="{{ route('cars.index') }}"
                   class="border border-gray-200 text-gray-500 hover:bg-gray-50 px-4 py-2 rounded-xl text-sm transition flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Effacer
                </a>
            @endif
        </form>
    </div>

    @if(request()->hasAny(['brand','fuel','budget']))
        {{-- ── FILTERED RESULTS ── --}}
        @if($cars->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="font-medium text-gray-500 mb-2">Aucun véhicule trouvé</p>
                <p class="text-sm mb-4">Essayez d'élargir vos critères de recherche.</p>
                <a href="{{ route('cars.index') }}" class="text-brand hover:underline text-sm">Voir tous les modèles</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($cars as $car)
                    @include('cars._card', compact('car'))
                @endforeach
            </div>
            <div class="mt-8">{{ $cars->withQueryString()->links() }}</div>
        @endif

    @else
        {{-- ── BRAND GRID ── --}}
        <h2 class="text-lg font-semibold text-gray-800 mb-1">Sélectionnez une marque</h2>
        <p class="text-gray-400 text-sm mb-6">Explorez les modèles disponibles par constructeur</p>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-14">
            @foreach($brands as $brand)
                <a href="{{ route('cars.brand', $brand) }}"
                   class="bg-white border border-gray-100 rounded-2xl p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 text-white font-bold text-lg shrink-0"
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

        {{-- ── ALL MODELS GRID ── --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-800">Tous les modèles</h2>
            <span class="text-sm text-gray-400">{{ $cars->total() }} véhicule{{ $cars->total() > 1 ? 's' : '' }}</span>
        </div>

        @if($cars->isEmpty())
            <div class="text-center py-16 text-gray-400">Aucun véhicule disponible.</div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($cars as $car)
                    @include('cars._card', compact('car'))
                @endforeach
            </div>
            <div class="mt-8">{{ $cars->withQueryString()->links() }}</div>
        @endif
    @endif

</div>
@endsection
