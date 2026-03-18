@extends('layouts.app')
@section('title', $listing->brand->name . ' ' . $listing->model)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6 flex-wrap">
        <a href="{{ route('occasions.index') }}" class="hover:text-gray-600 transition">Occasions</a>
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-700 font-medium">{{ $listing->brand->name }} {{ $listing->model }}</span>
    </nav>

    <a href="{{ route('occasions.index') }}"
       class="inline-flex items-center gap-1.5 text-brand text-sm mb-6 hover:underline">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour aux annonces
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

        {{-- ── LEFT: Image + details ── --}}
        <div class="lg:col-span-3 space-y-5">

            {{-- Image --}}
            <div class="rounded-2xl overflow-hidden h-72 flex items-center justify-center"
                 style="background-color: {{ $listing->brand->color ?? '#6B7280' }}">
                @if($listing->main_image)
                    <img src="{{ asset('storage/' . $listing->main_image) }}"
                         alt="{{ $listing->brand->name }} {{ $listing->model }}"
                         class="w-full h-full object-cover">
                @else
                    <span class="text-8xl">🚙</span>
                @endif
            </div>

            {{-- Description --}}
            @if($listing->description)
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h2 class="font-bold text-gray-900 mb-3">Description</h2>
                    <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">{{ $listing->description }}</p>
                </div>
            @endif

            {{-- Specs grid --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-bold text-gray-900 mb-4">Caractéristiques</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    @foreach([
                        ['Marque',       $listing->brand->name],
                        ['Modèle',       $listing->model],
                        ['Année',        $listing->year],
                        ['Kilométrage',  $listing->formatted_mileage],
                        ['Carburant',    $listing->fuel_type],
                        ['Ville',        $listing->city ?? '—'],
                    ] as [$label, $value])
                        <div class="flex flex-col gap-0.5">
                            <span class="text-gray-400 text-xs">{{ $label }}</span>
                            <span class="font-semibold text-gray-900">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── RIGHT: Price + seller ── --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Price card --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-semibold bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full">
                        {{ $listing->brand->name }}
                    </span>
                    <span class="text-xs text-gray-400">{{ $listing->created_at->diffForHumans() }}</span>
                </div>
                <h1 class="text-xl font-bold text-gray-900 mt-2">
                    {{ $listing->brand->name }} {{ $listing->model }}
                </h1>
                <p class="text-gray-400 text-sm mb-4">{{ $listing->year }} · {{ $listing->fuel_type }}</p>
                <p class="text-3xl font-bold text-amber-500 mb-5">{{ $listing->formatted_price }}</p>

                {{-- Contact --}}
                @if($listing->phone)
                    <a href="tel:{{ $listing->phone }}"
                       class="w-full bg-brand hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition text-sm flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        Contacter — {{ $listing->phone }}
                    </a>
                @endif
            </div>

            {{-- Seller card --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-bold text-gray-900 mb-4">Vendeur</h2>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center font-semibold text-gray-600">
                        @if($listing->user->avatar_url)
                            <img src="{{ $listing->user->avatar_url }}" class="w-full h-full object-cover rounded-full">
                        @else
                            {{ $listing->user->initials }}
                        @endif
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $listing->seller_name ?? $listing->user->full_name }}</p>
                        @if($listing->city)
                            <p class="text-xs text-gray-400 flex items-center gap-1 mt-0.5">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                {{ $listing->city }}
                            </p>
                        @endif
                    </div>
                </div>
                <p class="text-xs text-gray-400">Annonce publiée {{ $listing->created_at->diffForHumans() }}</p>
            </div>

            {{-- Owner actions --}}
            @auth
                @if(auth()->id() === $listing->user_id)
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 space-y-3">
                        <h2 class="font-bold text-gray-900">Gérer mon annonce</h2>
                        <a href="{{ route('occasions.edit', $listing) }}"
                           class="w-full flex items-center justify-center gap-2 border border-gray-200 text-gray-700 hover:bg-gray-50 font-medium py-2.5 rounded-xl text-sm transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Modifier l'annonce
                        </a>
                        <form method="POST" action="{{ route('occasions.destroy', $listing) }}"
                              onsubmit="return confirm('Supprimer définitivement cette annonce ?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="w-full flex items-center justify-center gap-2 border border-red-200 text-red-500 hover:bg-red-50 font-medium py-2.5 rounded-xl text-sm transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Supprimer l'annonce
                            </button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
