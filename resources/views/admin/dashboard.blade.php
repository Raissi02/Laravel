@extends('layouts.admin')
@section('title', 'Tableau de bord')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Tableau de bord</h1>
    <p class="text-gray-500 text-sm mt-1">Vue d'ensemble de votre activité</p>
</div>

{{-- ── STATS CARDS ── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
    @foreach([
        ['Marques',   $stats['brands'],   'bg-blue-500',   'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z', null],
        ['Véhicules', $stats['vehicles'], 'bg-green-500',  'M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0M5 9l1.5-5h11L19 9H5z', null],
        ['Clients',   $stats['clients'],  'bg-purple-500', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v2h5m-5-2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0', null],
    ] as [$label, $value, $color, $icon, $sub])
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center gap-5">
            <div class="w-12 h-12 {{ $color }} rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium">{{ $label }}</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($value, 0, ',', ' ') }}</p>
            </div>
        </div>
    @endforeach

    {{-- Annonces card with pending badge --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex items-center gap-5">
        <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-medium">Annonces</p>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['listings'], 0, ',', ' ') }}</p>
            @if($stats['pending'] > 0)
                <a href="{{ route('admin.used.index', ['status' => 'pending']) }}"
                   class="text-xs text-amber-600 font-semibold hover:underline">
                    {{ $stats['pending'] }} en attente →
                </a>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ── RECENT ACTIVITY ── --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h2 class="font-bold text-gray-900 mb-5">Activité récente</h2>

        <div class="space-y-3">
            @forelse($activity as $item)
                <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
                    <div class="w-10 h-10 {{ $item['color'] }} rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">{{ $item['label'] }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $item['detail'] }} • {{ $item['time']->diffForHumans() }}</p>
                    </div>
                    <a href="{{ $item['link'] }}" class="text-gray-300 hover:text-brand transition shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                </div>
            @empty
                <p class="text-sm text-gray-400 text-center py-6">Aucune activité récente.</p>
            @endforelse
        </div>
    </div>

    {{-- ── QUICK ACTIONS + NOTE ── --}}
    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-bold text-gray-900 mb-4">Actions rapides</h2>
            <div class="space-y-3">
                <a href="{{ route('admin.vehicles.create') }}"
                   class="flex items-center gap-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-3 rounded-xl text-sm transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter un véhicule
                </a>
                <a href="{{ route('admin.brands.index') }}"
                   class="flex items-center gap-3 border border-gray-200 text-gray-700 hover:bg-gray-50 font-medium px-4 py-3 rounded-xl text-sm transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    Ajouter une marque
                </a>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
            <p class="text-sm font-semibold text-amber-800 mb-1">Note système</p>
            <p class="text-sm text-amber-700">La maintenance du serveur est prévue ce soir à 23h00.</p>
        </div>
    </div>

</div>
@endsection
