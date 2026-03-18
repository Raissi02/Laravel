@extends('layouts.admin')
@section('title', 'Profil — ' . $client->full_name)

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.clients.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition mb-4">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour aux clients
    </a>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Profil client</h1>
        <form method="POST" action="{{ route('admin.clients.toggle', $client) }}">
            @csrf
            <button type="submit"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition
                           {{ $client->is_active
                               ? 'bg-red-50 text-red-600 hover:bg-red-100 border border-red-200'
                               : 'bg-green-50 text-green-700 hover:bg-green-100 border border-green-200' }}">
                {{ $client->is_active ? 'Désactiver le compte' : 'Activer le compte' }}
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ── Profile card ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-20 h-20 rounded-2xl flex items-center justify-center text-white font-bold text-2xl mb-3"
                 style="background: {{ $client->is_active ? '#2563EB' : '#9CA3AF' }}">
                @if($client->avatar_url)
                    <img src="{{ $client->avatar_url }}"
                         class="w-full h-full object-cover rounded-2xl"
                         alt="{{ $client->initials }}">
                @else
                    {{ $client->initials }}
                @endif
            </div>
            <h2 class="text-lg font-bold text-gray-900">{{ $client->full_name }}</h2>
            <p class="text-sm text-gray-500">{{ $client->email }}</p>
            @if($client->phone)
                <p class="text-sm text-gray-400 mt-0.5">{{ $client->phone }}</p>
            @endif
            <div class="mt-3">
                @if($client->is_active)
                    <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Actif
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-600 text-xs font-semibold px-3 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>Inactif
                    </span>
                @endif
            </div>
        </div>

        <div class="space-y-3 text-sm border-t border-gray-100 pt-5">
            <div class="flex justify-between">
                <span class="text-gray-500">ID</span>
                <span class="font-semibold text-gray-900">#{{ $client->id }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Inscrit le</span>
                <span class="font-semibold text-gray-900">{{ $client->created_at->format('d/m/Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Annonces</span>
                <span class="font-semibold text-gray-900">{{ $client->carsUsed->count() }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Sujets forum</span>
                <span class="font-semibold text-gray-900">{{ $client->forumTopics->count() }}</span>
            </div>
        </div>
    </div>

    {{-- ── Listings ── --}}
    <div class="lg:col-span-2 space-y-6">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-bold text-gray-900 mb-4">Annonces déposées</h2>

            @if($client->carsUsed->isEmpty())
                <p class="text-sm text-gray-400 text-center py-6">Aucune annonce.</p>
            @else
                <div class="space-y-3">
                    @foreach($client->carsUsed as $listing)
                        <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-sm shrink-0"
                                     style="background-color: {{ $listing->brand->color ?? '#6B7280' }}">
                                    🚙
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">
                                        {{ $listing->brand->name }} {{ $listing->model }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $listing->year }} · {{ $listing->formatted_mileage }} · {{ $listing->formatted_price }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                @php
                                    $badges = [
                                        'pending'  => 'bg-amber-100 text-amber-700',
                                        'approved' => 'bg-green-100 text-green-700',
                                        'rejected' => 'bg-red-100 text-red-600',
                                    ];
                                    $labels = ['pending' => 'En attente', 'approved' => 'Publiée', 'rejected' => 'Refusée'];
                                @endphp
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $badges[$listing->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $labels[$listing->status] ?? $listing->status }}
                                </span>
                                <span class="text-xs text-gray-400">{{ $listing->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        @if($client->forumTopics->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-bold text-gray-900 mb-4">Sujets forum</h2>
                <div class="space-y-3">
                    @foreach($client->forumTopics->take(5) as $topic)
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $topic->title }}</p>
                                <p class="text-xs text-gray-400">{{ $topic->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full ml-3 {{ $topic->category_color }}">
                                {{ $topic->category }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

@endsection
