<div class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col">
    {{-- Image area --}}
    <div class="relative h-44 flex items-center justify-center shrink-0"
         style="background-color: {{ $car->brand->color ?? '#3B82F6' }}">
        @if($car->main_image)
            <img src="{{ asset('storage/' . $car->main_image) }}"
                 alt="{{ $car->brand->name }} {{ $car->model }}"
                 class="h-full w-full object-cover">
        @else
            <span class="text-6xl">🚗</span>
        @endif
        <span class="absolute top-3 right-3 bg-white/90 text-gray-700 text-xs font-semibold px-2.5 py-1 rounded-full">
            {{ $car->year }}
        </span>
    </div>

    <div class="p-5 flex flex-col flex-1">
        <div class="flex-1">
            <p class="text-xs text-blue-600 font-semibold mb-0.5">{{ $car->brand->name }}</p>
            <h3 class="font-bold text-gray-900 text-lg leading-tight">{{ $car->model }}</h3>

            <div class="flex items-center gap-3 mt-1.5 mb-4 text-xs text-gray-500">
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    {{ $car->horsepower }} ch
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                    </svg>
                    {{ $car->fuel_type }}
                </span>
                @if($car->consumption)
                    <span>{{ $car->consumption }} L/100</span>
                @endif
            </div>
        </div>

        <div class="flex items-center justify-between pt-3 border-t border-gray-50 mt-auto">
            <span class="text-blue-600 font-bold text-xl">{{ $car->formatted_price }}</span>
            <div class="flex items-center gap-2">
                {{-- Add to comparator --}}
                <button onclick="toggleComparatorCard({{ $car->id }}, '{{ addslashes($car->brand->name . ' ' . $car->model) }}')"
                        id="cmp-btn-{{ $car->id }}"
                        class="p-2 rounded-lg border border-gray-200 text-gray-400 hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50 transition"
                        title="Ajouter au comparateur">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </button>
                <a href="{{ route('cars.show', $car) }}"
                   class="flex items-center gap-1 text-sm text-gray-500 hover:text-brand font-medium transition">
                    Voir la fiche
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
