@extends('layouts.admin')
@section('title', 'Gestion des Clients')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Gestion des Clients</h1>
        <p class="text-gray-500 text-sm mt-1">Liste des utilisateurs inscrits</p>
    </div>

    {{-- Search --}}
    <form method="GET" class="flex items-center gap-2">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher un client..."
                   class="pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition w-64">
        </div>
        <button type="submit" class="bg-brand text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-blue-700 transition">
            Rechercher
        </button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Client</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Contact</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Inscription</th>
                <th class="text-center px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Annonces</th>
                <th class="text-center px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Statut</th>
                <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($clients as $client)
                <tr class="hover:bg-gray-50/50 transition">
                    {{-- Avatar + name --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full overflow-hidden flex items-center justify-center font-semibold text-sm text-blue-700 shrink-0">
                                @if($client->avatar_url)
                                    <img src="{{ $client->avatar_url }}" class="w-full h-full object-cover" alt="{{ $client->initials }}">
                                @else
                                    {{ $client->initials }}
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $client->full_name }}</p>
                                <p class="text-xs text-gray-400">ID: #{{ $client->id }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Contact --}}
                    <td class="px-6 py-4">
                        <p class="text-gray-700">{{ $client->email }}</p>
                        @if($client->phone)
                            <p class="text-xs text-gray-400">{{ $client->phone }}</p>
                        @endif
                    </td>

                    {{-- Date --}}
                    <td class="px-6 py-4 text-gray-500">
                        {{ $client->created_at->format('d/m/Y') }}
                    </td>

                    {{-- Listings count --}}
                    <td class="px-6 py-4 text-center">
                        <span class="font-semibold text-gray-900">{{ $client->cars_used_count }}</span>
                    </td>

                    {{-- Status --}}
                    <td class="px-6 py-4 text-center">
                        @if($client->is_active)
                            <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                Actif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                Inactif
                            </span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            {{-- View profile --}}
                            <a href="{{ route('admin.clients.show', $client) }}"
                               class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
                               title="Voir le profil">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>

                            {{-- Toggle active --}}
                            <form method="POST" action="{{ route('admin.clients.toggle', $client) }}">
                                @csrf
                                <button type="submit"
                                        class="p-2 rounded-lg transition {{ $client->is_active ? 'text-gray-400 hover:text-red-600 hover:bg-red-50' : 'text-gray-400 hover:text-green-600 hover:bg-green-50' }}"
                                        title="{{ $client->is_active ? 'Désactiver' : 'Activer' }}">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        @if($client->is_active)
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        @endif
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-gray-400">Aucun client trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $clients->withQueryString()->links() }}</div>
@endsection
