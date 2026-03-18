@extends('layouts.admin')
@section('title', 'Gestion des Occasions')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Gestion des Occasions</h1>
        <p class="text-gray-500 text-sm mt-1">Modérez les annonces déposées par les utilisateurs</p>
    </div>
    @if($pending > 0)
        <span class="inline-flex items-center gap-2 bg-amber-100 text-amber-800 text-sm font-semibold px-4 py-2 rounded-xl">
            <span class="w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span>
            {{ $pending }} annonce{{ $pending > 1 ? 's' : '' }} en attente
        </span>
    @endif
</div>

{{-- Status filter tabs --}}
<div class="flex gap-2 mb-6">
    @foreach(['all' => 'Toutes', 'pending' => 'En attente', 'approved' => 'Approuvées', 'rejected' => 'Refusées'] as $val => $label)
        <a href="{{ route('admin.used.index', ['status' => $val === 'all' ? null : $val]) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition
                  {{ (request('status', 'all') === $val)
                        ? 'bg-blue-600 text-white'
                        : 'bg-white border border-gray-200 text-gray-600 hover:border-gray-400' }}">
            {{ $label }}
            @if($val === 'pending' && $pending > 0)
                <span class="ml-1 bg-amber-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">{{ $pending }}</span>
            @endif
        </a>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Véhicule</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Vendeur</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Prix</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                <th class="text-center px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Statut</th>
                <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($listings as $listing)
                <tr class="hover:bg-gray-50/50 transition">
                    {{-- Vehicle info --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-lg shrink-0"
                                 style="background-color: {{ $listing->brand->color ?? '#6B7280' }}">
                                🚗
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $listing->brand->name }} {{ $listing->model }}</p>
                                <p class="text-xs text-gray-400">{{ $listing->year }} · {{ $listing->fuel_type }} · {{ number_format($listing->mileage, 0, ',', ' ') }} km</p>
                            </div>
                        </div>
                    </td>

                    {{-- Seller --}}
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $listing->seller_name ?? $listing->user->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $listing->user->email }}</p>
                        @if($listing->city)
                            <p class="text-xs text-gray-400">{{ $listing->city }}</p>
                        @endif
                    </td>

                    {{-- Price --}}
                    <td class="px-6 py-4">
                        <span class="font-bold text-gray-900">{{ $listing->formatted_price }}</span>
                    </td>

                    {{-- Date --}}
                    <td class="px-6 py-4 text-gray-500">
                        {{ $listing->created_at->format('d/m/Y') }}
                        <p class="text-xs text-gray-400">{{ $listing->created_at->diffForHumans() }}</p>
                    </td>

                    {{-- Status badge --}}
                    <td class="px-6 py-4 text-center">
                        @if($listing->status === 'approved')
                            <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                Approuvée
                            </span>
                        @elseif($listing->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                En attente
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                Refusée
                            </span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            @if($listing->status === 'pending')
                                {{-- Approve --}}
                                <form method="POST" action="{{ route('admin.used.approve', $listing) }}">
                                    @csrf
                                    <button type="submit"
                                            class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition"
                                            title="Approuver">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                </form>
                                {{-- Reject --}}
                                <form method="POST" action="{{ route('admin.used.reject', $listing) }}">
                                    @csrf
                                    <button type="submit"
                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                            title="Refuser">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>
                            @elseif($listing->status === 'approved')
                                {{-- Re-pend / reject approved --}}
                                <form method="POST" action="{{ route('admin.used.reject', $listing) }}">
                                    @csrf
                                    <button type="submit"
                                            class="p-2 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition"
                                            title="Dépublier">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                        </svg>
                                    </button>
                                </form>
                            @else
                                {{-- Re-approve rejected --}}
                                <form method="POST" action="{{ route('admin.used.approve', $listing) }}">
                                    @csrf
                                    <button type="submit"
                                            class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition"
                                            title="Approuver quand même">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif

                            {{-- Delete --}}
                            <form method="POST" action="{{ route('admin.used.destroy', $listing) }}"
                                  onsubmit="return confirm('Supprimer définitivement cette annonce ?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                        title="Supprimer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                        Aucune annonce trouvée.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $listings->withQueryString()->links() }}</div>

@endsection
