@extends('layouts.app')
@section('title', 'Comparateur de véhicules')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Header --}}
    <div class="mb-8">
        <nav class="flex items-center gap-2 text-sm text-gray-400 mb-3">
            <a href="{{ route('cars.index') }}" class="hover:text-gray-600 transition">Voitures Neuves</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-700 font-medium">Comparateur</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900">Comparer les véhicules</h1>
        <p class="text-gray-500 text-sm mt-1">Comparez jusqu'à 3 modèles côte à côte</p>
    </div>

    @if($cars->isEmpty())
        {{-- Empty state --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Aucun véhicule sélectionné</h2>
            <p class="text-gray-500 text-sm mb-6">
                Parcourez les fiches véhicules et cliquez sur <strong>« Ajouter au comparateur »</strong> pour commencer.
            </p>
            <a href="{{ route('cars.index') }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Voir les voitures neuves
            </a>
        </div>

    @else
        {{-- Comparison table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                {{-- ── Vehicle header cards ── --}}
                <thead>
                    <tr>
                        <td class="w-44 pr-4"></td>
                        @foreach($cars as $car)
                            <td class="px-3 pb-4 align-top">
                                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                                    {{-- Image --}}
                                    <div class="h-36 flex items-center justify-center relative"
                                         style="background-color: {{ $car->brand->color ?? '#3B82F6' }}">
                                        <span class="text-5xl">🚗</span>
                                        {{-- Remove from comparator button --}}
                                        <button onclick="removeFromComparator({{ $car->id }})"
                                                class="absolute top-2 right-2 w-7 h-7 bg-white/80 hover:bg-white rounded-full flex items-center justify-center text-gray-500 hover:text-red-500 transition shadow-sm"
                                                title="Retirer du comparateur">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="p-4">
                                        <span class="text-xs text-blue-600 font-semibold">{{ $car->brand->name }}</span>
                                        <h3 class="font-bold text-gray-900 text-base mt-0.5">{{ $car->model }}</h3>
                                        <p class="text-xs text-gray-400 mb-2">{{ $car->year }} · {{ $car->fuel_type }}</p>
                                        <p class="text-xl font-bold text-blue-600 mb-3">{{ $car->formatted_price }}</p>
                                        <a href="{{ route('cars.show', $car) }}"
                                           class="block text-center bg-amber-500 hover:bg-amber-400 text-white font-semibold py-2 rounded-xl text-xs transition">
                                            Voir la fiche
                                        </a>
                                    </div>
                                </div>
                            </td>
                        @endforeach
                        {{-- Empty slot(s) if < 3 cars --}}
                        @for($i = $cars->count(); $i < 3; $i++)
                            <td class="px-3 pb-4 align-top">
                                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 h-full min-h-[270px] flex flex-col items-center justify-center text-center p-6">
                                    <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center mb-3">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs text-gray-400 mb-3">Ajouter un véhicule</p>
                                    <a href="{{ route('cars.index') }}"
                                       class="text-xs text-blue-600 hover:underline font-medium">Parcourir →</a>
                                </div>
                            </td>
                        @endfor
                    </tr>
                </thead>

                <tbody>
                    @php
                        $rows = [
                            ['section' => true, 'label' => 'Motorisation'],
                            ['label' => 'Puissance',      'key' => fn($c) => $c->horsepower . ' ch'],
                            ['label' => 'Carburant',      'key' => fn($c) => $c->fuel_type],
                            ['label' => 'Transmission',   'key' => fn($c) => $c->transmission],
                            ['label' => 'Consommation',   'key' => fn($c) => $c->consumption ? $c->consumption . ' L/100km' : '—'],
                            ['label' => 'Couple',         'key' => fn($c) => $c->torque ? $c->torque . ' Nm' : '—'],

                            ['section' => true, 'label' => 'Dimensions & habitacle'],
                            ['label' => 'Nb de portes',  'key' => fn($c) => $c->doors ?? '—'],
                            ['label' => 'Nb de places',  'key' => fn($c) => $c->seats ?? '—'],
                            ['label' => 'Volume coffre', 'key' => fn($c) => $c->trunk_volume ? $c->trunk_volume . ' L' : '—'],

                            ['section' => true, 'label' => 'Infos générales'],
                            ['label' => 'Année',          'key' => fn($c) => $c->year],
                            ['label' => 'Couleur',        'key' => fn($c) => $c->color ?? '—'],
                            ['label' => 'Kilométrage',    'key' => fn($c) => $c->mileage . ' km'],
                            ['label' => 'Garantie',       'key' => fn($c) => $c->warranty_years ? $c->warranty_years . ' an(s)' : '—'],
                            ['label' => 'Prix',           'key' => fn($c) => $c->formatted_price, 'highlight' => true],
                        ];
                    @endphp

                    @foreach($rows as $row)
                        @if(isset($row['section']))
                            <tr>
                                <td colspan="{{ $cars->count() + 1 }}" class="pt-6 pb-2 px-3">
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $row['label'] }}</span>
                                </td>
                            </tr>
                        @else
                            <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50/50 transition">
                                <td class="py-3 pr-4 text-sm text-gray-500 font-medium whitespace-nowrap">{{ $row['label'] }}</td>
                                @foreach($cars as $car)
                                    @php $val = ($row['key'])($car); @endphp
                                    <td class="py-3 px-3 text-sm font-semibold text-center
                                        {{ isset($row['highlight']) ? 'text-blue-600 text-base' : 'text-gray-900' }}">
                                        {{ $val }}
                                    </td>
                                @endforeach
                                @for($i = $cars->count(); $i < 3; $i++)
                                    <td class="py-3 px-3 text-center text-gray-300">—</td>
                                @endfor
                            </tr>
                        @endif
                    @endforeach

                    {{-- Options comparison --}}
                    <tr>
                        <td colspan="{{ $cars->count() + 1 }}" class="pt-6 pb-2 px-3">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Équipements</span>
                        </td>
                    </tr>
                    @php
                        // Collect all unique options across all compared cars
                        $allOptions = $cars->flatMap(fn($c) => $c->options ?? [])->unique()->sort()->values();
                    @endphp
                    @foreach($allOptions as $opt)
                        <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                            <td class="py-3 pr-4 text-sm text-gray-500">{{ $opt }}</td>
                            @foreach($cars as $car)
                                <td class="py-3 px-3 text-center">
                                    @if(in_array($opt, $car->options ?? []))
                                        <svg class="w-5 h-5 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5 text-gray-200 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    @endif
                                </td>
                            @endforeach
                            @for($i = $cars->count(); $i < 3; $i++)
                                <td></td>
                            @endfor
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        <div class="mt-8 text-center">
            <button onclick="clearComparatorBar(); window.location.href='{{ route('cars.index') }}'"
                    class="inline-flex items-center gap-2 border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium px-5 py-2.5 rounded-xl text-sm transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Réinitialiser le comparateur
            </button>
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
function removeFromComparator(id) {
    let ids   = JSON.parse(localStorage.getItem('comparator') || '[]');
    let names = JSON.parse(localStorage.getItem('comparator_names') || '{}');
    ids = ids.filter(i => i !== id);
    delete names[id];
    localStorage.setItem('comparator', JSON.stringify(ids));
    localStorage.setItem('comparator_names', JSON.stringify(names));
    if (ids.length === 0) {
        window.location.href = '{{ route("cars.compare") }}';
    } else {
        window.location.href = '{{ route("cars.compare") }}?' + ids.map(i => 'ids[]=' + i).join('&');
    }
}
</script>
@endpush
