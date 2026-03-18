@extends('layouts.app')
@section('title', $brand->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('cars.index') }}" class="hover:text-gray-600 transition">Voitures Neuves</a>
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="font-medium text-gray-700">{{ $brand->name }}</span>
    </nav>

    {{-- Brand header --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('cars.index') }}" class="p-2 hover:bg-gray-100 rounded-full transition">
            <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white font-bold text-2xl shrink-0"
             style="background-color: {{ $brand->color }}">
            @if($brand->logo)
                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="w-9 h-9 object-contain">
            @else
                {{ strtoupper(substr($brand->name, 0, 1)) }}
            @endif
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $brand->name }}</h1>
            <p class="text-gray-500 text-sm">{{ $brand->country }} · {{ $cars->count() }} modèle{{ $cars->count() > 1 ? 's' : '' }} disponible{{ $cars->count() > 1 ? 's' : '' }}</p>
        </div>
    </div>

    {{-- Vehicle cards --}}
    @if($cars->isEmpty())
        <div class="text-center py-20 text-gray-400">
            <p>Aucun modèle disponible pour cette marque.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($cars as $car)
                @include('cars._card', compact('car'))
            @endforeach
        </div>
    @endif
</div>
@endsection
