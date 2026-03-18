@extends('layouts.admin')
@section('title', 'Gestion des Véhicules')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Gestion des Véhicules</h1>
        <p class="text-gray-500 text-sm mt-1">Gérez votre inventaire automobile</p>
    </div>
    <div class="flex items-center gap-3">
        {{-- Brand filter --}}
        <form method="GET" class="flex gap-2">
            <select name="brand" onchange="this.form.submit()"
                    class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand/30 transition">
                <option value="">Toutes les marques</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('admin.vehicles.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm flex items-center gap-2 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            Ajouter
        </a>
    </div>
</div>

@if($vehicles->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-20 text-center text-gray-400">
        <p>Aucun véhicule enregistré.</p>
        <a href="{{ route('admin.vehicles.create') }}" class="text-brand hover:underline text-sm mt-2 inline-block">Ajouter le premier</a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($vehicles as $vehicle)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition">
                {{-- Image --}}
                <div class="relative h-40 flex items-center justify-center overflow-hidden"
                     style="background-color: {{ $vehicle->brand->color ?? '#3B82F6' }}">
                    @if($vehicle->main_image)
                        <img src="{{ asset('storage/' . $vehicle->main_image) }}"
                             alt="{{ $vehicle->model }}"
                             class="h-full w-full object-cover {{ $vehicle->is_active ? '' : 'opacity-50' }}">
                    @else
                        <span class="text-5xl {{ $vehicle->is_active ? '' : 'opacity-40' }}">🚗</span>
                    @endif

                    {{-- Inactive overlay --}}
                    @if(!$vehicle->is_active)
                        <div class="absolute inset-0 bg-gray-900/40 flex items-center justify-center">
                            <span class="bg-gray-800 text-white text-xs font-semibold px-3 py-1 rounded-full">Masqué</span>
                        </div>
                    @endif

                    {{-- Actions --}}
                    <div class="absolute top-3 right-3 flex gap-1.5">
                        {{-- Toggle active --}}
                        <form method="POST" action="{{ route('admin.vehicles.toggle', $vehicle) }}">
                            @csrf
                            <button type="submit"
                                    class="w-8 h-8 bg-white/90 hover:bg-white rounded-lg flex items-center justify-center shadow-sm transition"
                                    title="{{ $vehicle->is_active ? 'Masquer' : 'Publier' }}">
                                @if($vehicle->is_active)
                                    <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                @endif
                            </button>
                        </form>
                        <a href="{{ route('admin.vehicles.edit', $vehicle) }}"
                           class="w-8 h-8 bg-white/90 hover:bg-white rounded-lg flex items-center justify-center shadow-sm transition">
                            <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}"
                              onsubmit="return confirm('Supprimer {{ $vehicle->brand->name }} {{ $vehicle->model }} ?')">
                            @csrf @method('DELETE')
                            <button class="w-8 h-8 bg-white/90 hover:bg-white rounded-lg flex items-center justify-center shadow-sm transition">
                                <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="p-5">
                    {{-- Brand badge + price --}}
                    <div class="flex items-start justify-between mb-2">
                        <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full">
                            {{ $vehicle->brand->name }}
                        </span>
                        <span class="font-bold text-gray-900">{{ $vehicle->formatted_price }}</span>
                    </div>

                    <h3 class="font-bold text-gray-900 text-lg">{{ $vehicle->model }}</h3>

                    {{-- Meta --}}
                    <div class="flex gap-4 text-xs text-gray-500 mt-1.5 mb-4">
                        <span>Année: {{ $vehicle->year }}</span>
                        <span>{{ $vehicle->fuel_type }}</span>
                        <span>{{ $vehicle->horsepower }} ch</span>
                        <span>{{ number_format($vehicle->mileage, 0, ',', ' ') }} km</span>
                    </div>

                    {{-- Options --}}
                    @if($vehicle->options)
                        <div class="flex flex-wrap gap-1.5">
                            @foreach(array_slice($vehicle->options, 0, 3) as $opt)
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-md">{{ $opt }}</span>
                            @endforeach
                            @if(count($vehicle->options) > 3)
                                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-md">
                                    +{{ count($vehicle->options) - 3 }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">{{ $vehicles->withQueryString()->links() }}</div>
@endif
@endsection
