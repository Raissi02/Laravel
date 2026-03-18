@extends('layouts.app')
@section('title', $carNew->brand->name . ' ' . $carNew->model)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6 flex-wrap">
        <a href="{{ route('cars.index') }}" class="hover:text-gray-600 transition">Voitures Neuves</a>
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <a href="{{ route('cars.brand', $carNew->brand) }}" class="hover:text-gray-600 transition">{{ $carNew->brand->name }}</a>
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="font-medium text-gray-700">{{ $carNew->model }}</span>
    </nav>

    <a href="{{ route('cars.brand', $carNew->brand) }}"
       class="inline-flex items-center gap-1.5 text-brand text-sm mb-6 hover:underline">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour aux modèles {{ $carNew->brand->name }}
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

        {{-- ── LEFT: Image carousel + description ── --}}
        <div>
            {{-- ── Image carousel ── --}}
            @php
                // Build image list: main_image first, then gallery images
                $allImages = [];
                if ($carNew->main_image) {
                    $allImages[] = ['type' => 'storage', 'src' => asset('storage/' . $carNew->main_image)];
                }
                foreach ($carNew->images as $img) {
                    $allImages[] = ['type' => 'storage', 'src' => asset('storage/' . $img->path)];
                }
                // If no images at all, use brand-colored placeholder
                $hasImages = count($allImages) > 0;
                $total     = max(1, count($allImages));
            @endphp

            <div class="relative rounded-2xl overflow-hidden mb-3"
                 style="background-color: {{ $carNew->brand->color ?? '#3B82F6' }}; height: 340px;"
                 id="carousel-wrap">

                {{-- Slides --}}
                @if($hasImages)
                    @foreach($allImages as $idx => $img)
                        <div class="carousel-slide absolute inset-0 transition-opacity duration-300 {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
                             data-index="{{ $idx }}">
                            <img src="{{ $img['src'] }}"
                                 alt="{{ $carNew->brand->name }} {{ $carNew->model }}"
                                 class="w-full h-full object-cover">
                        </div>
                    @endforeach
                @else
                    <div class="absolute inset-0 flex items-center justify-center text-8xl">🚗</div>
                @endif

                {{-- Nav arrows (only if multiple images) --}}
                @if($total > 1)
                    <button onclick="carouselPrev()"
                            class="absolute left-4 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 rounded-full flex items-center justify-center hover:bg-white transition shadow-sm z-10">
                        <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button onclick="carouselNext()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 rounded-full flex items-center justify-center hover:bg-white transition shadow-sm z-10">
                        <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                @endif

                <span id="carousel-counter"
                      class="absolute bottom-4 right-4 bg-black/40 text-white text-xs px-2.5 py-1 rounded-full z-10">
                    1 / {{ $total }}
                </span>
            </div>

            {{-- Thumbnails --}}
            <div class="flex gap-3 mb-8">
                @if($hasImages)
                    @foreach($allImages as $idx => $img)
                        <button onclick="carouselGoTo({{ $idx }})"
                                id="thumb-{{ $idx }}"
                                class="flex-1 h-16 rounded-xl overflow-hidden border-2 transition
                                       {{ $idx === 0 ? 'border-blue-500' : 'border-transparent opacity-60 hover:opacity-100' }}">
                            <img src="{{ $img['src'] }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                    {{-- Fill remaining slots up to 3 --}}
                    @for($i = count($allImages); $i < 3; $i++)
                        <div class="flex-1 h-16 bg-gray-100 rounded-xl"></div>
                    @endfor
                @else
                    @for($i = 0; $i < 3; $i++)
                        <div class="flex-1 h-16 bg-gray-200 rounded-xl"></div>
                    @endfor
                @endif
            </div>

            {{-- Description --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-100 mb-6">
                <h2 class="font-bold text-gray-900 mb-3">Description</h2>
                <p class="text-gray-600 text-sm leading-relaxed">{{ $carNew->description }}</p>
            </div>

            {{-- Options --}}
            @if($carNew->options)
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h2 class="font-bold text-gray-900 mb-4">Équipements & Options</h2>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($carNew->options as $opt)
                            <div class="flex items-center gap-2 text-sm text-gray-700">
                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $opt }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- ── RIGHT: Price + specs + tech sheet ── --}}
        <div class="space-y-6">

            {{-- Brand badge + price --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <span class="inline-block bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full mb-3">
                    {{ $carNew->brand->name }}
                </span>
                <h1 class="text-2xl font-bold text-gray-900 mb-0.5">
                    {{ $carNew->brand->name }} {{ $carNew->model }}
                </h1>
                <p class="text-gray-500 text-sm mb-5">{{ $carNew->year }} · {{ $carNew->fuel_type }}</p>

                <p class="text-xs text-gray-400 mb-1">Prix à partir de</p>
                <p class="text-3xl font-bold text-blue-600 mb-5">{{ $carNew->formatted_price }}</p>

                <button onclick="document.getElementById('devisModal').classList.remove('hidden')"
                        class="w-full bg-amber-500 hover:bg-amber-400 text-white font-semibold py-3.5 rounded-xl transition text-sm mb-3">
                    Demander un devis
                </button>
                <button id="compare-btn"
                        onclick="toggleComparator({{ $carNew->id }})"
                        class="w-full border border-gray-200 text-gray-700 hover:bg-gray-50 font-medium py-3 rounded-xl transition text-sm">
                    Ajouter au comparateur
                </button>
            </div>

            {{-- Key specs --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h2 class="font-bold text-gray-900 mb-4">Caractéristiques clés</h2>
                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                        ['⚡', 'Puissance',     $carNew->horsepower . ' ch'],
                        ['⛽', 'Carburant',     $carNew->fuel_type],
                        ['🔄', 'Consommation',  $carNew->consumption ? $carNew->consumption . ' L/100km' : '—'],
                        ['📅', 'Année',         $carNew->year],
                        ['👥', 'Places',        $carNew->seats ?? '—'],
                        ['🧳', 'Coffre',        $carNew->trunk_volume ? $carNew->trunk_volume . ' L' : '—'],
                    ] as [$icon, $label, $value])
                        <div>
                            <p class="text-xs text-gray-400 mb-0.5">{{ $icon }} {{ $label }}</p>
                            <p class="font-semibold text-gray-900 text-sm">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tech sheet --}}
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h2 class="font-bold text-gray-900 mb-4">Fiche Technique</h2>
                <div class="space-y-3">
                    @foreach([
                        ['Marque',          $carNew->brand->name],
                        ['Modèle',          $carNew->model],
                        ['Année',           $carNew->year],
                        ['Carburant',       $carNew->fuel_type],
                        ['Puissance',       $carNew->horsepower . ' ch'],
                        ['Couple',          $carNew->torque ? $carNew->torque . ' Nm' : '—'],
                        ['Transmission',    $carNew->transmission],
                        ['Consommation',    $carNew->consumption ? $carNew->consumption . ' L/100km' : '—'],
                        ['Nb de portes',    $carNew->doors ?? '—'],
                        ['Nb de places',    $carNew->seats ?? '—'],
                        ['Volume coffre',   $carNew->trunk_volume ? $carNew->trunk_volume . ' L' : '—'],
                        ['Couleur',         $carNew->color ?? '—'],
                        ['Kilométrage',     $carNew->mileage . ' km'],
                        ['Garantie',        $carNew->warranty_years ? $carNew->warranty_years . ' ans' : '—'],
                    ] as [$label, $value])
                        <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                            <span class="text-sm text-gray-500">{{ $label }}</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ── SIMILAR CARS ── --}}
@if($similar->isNotEmpty())
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <h2 class="text-xl font-bold text-gray-900 mb-6">Vous pourriez aussi aimer</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($similar as $car)
            @include('cars._card', compact('car'))
        @endforeach
    </div>
</div>
@endif

{{-- ── DEVIS MODAL ── --}}
<div id="devisModal"
     class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
     onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-7" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Demander un devis</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $carNew->brand->name }} {{ $carNew->model }} — {{ $carNew->formatted_price }}</p>
            </div>
            <button onclick="document.getElementById('devisModal').classList.add('hidden')"
                    class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-700 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div id="devis-success" class="hidden mb-5 bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
            </svg>
            Votre demande a bien été envoyée ! Nous vous contacterons sous 24h.
        </div>

        <form id="devis-form" class="space-y-4" onsubmit="submitDevis(event)">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Prénom *</label>
                    <input type="text" name="first_name" required
                           value="{{ auth()->check() ? auth()->user()->first_name : '' }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom *</label>
                    <input type="text" name="last_name" required
                           value="{{ auth()->check() ? auth()->user()->last_name : '' }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email *</label>
                <input type="email" name="email" required
                       value="{{ auth()->check() ? auth()->user()->email : '' }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Téléphone</label>
                <input type="text" name="phone"
                       value="{{ auth()->check() ? auth()->user()->phone : '' }}"
                       placeholder="06 12 34 56 78"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Message</label>
                <textarea name="message" rows="3" placeholder="Précisez votre demande, financement souhaité..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition resize-none"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button"
                        onclick="document.getElementById('devisModal').classList.add('hidden')"
                        class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    Annuler
                </button>
                <button type="submit"
                        class="flex-1 bg-amber-500 hover:bg-amber-400 text-white font-semibold py-2.5 rounded-xl text-sm transition">
                    Envoyer la demande
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Carousel ──────────────────────────────────────────────────────────────
const TOTAL = {{ $total ?? 1 }};
let current = 0;

function carouselGoTo(idx) {
    document.querySelectorAll('.carousel-slide').forEach((s, i) => {
        s.classList.toggle('opacity-0', i !== idx);
        s.classList.toggle('pointer-events-none', i !== idx);
        s.classList.toggle('opacity-100', i === idx);
    });
    document.querySelectorAll('[id^="thumb-"]').forEach((t, i) => {
        t.classList.toggle('border-blue-500', i === idx);
        t.classList.toggle('opacity-60', i !== idx);
        t.classList.toggle('border-transparent', i !== idx);
    });
    document.getElementById('carousel-counter').textContent = (idx + 1) + ' / ' + TOTAL;
    current = idx;
}
function carouselNext() { carouselGoTo((current + 1) % TOTAL); }
function carouselPrev() { carouselGoTo((current - 1 + TOTAL) % TOTAL); }

// Keyboard navigation
document.addEventListener('keydown', e => {
    if (e.key === 'ArrowRight') carouselNext();
    if (e.key === 'ArrowLeft')  carouselPrev();
});
</script>
<script>
// ── Comparator ──────────────────────────────────────────────────────────
const CAR_ID   = {{ $carNew->id }};
const CAR_NAME = '{{ addslashes($carNew->brand->name . ' ' . $carNew->model) }}';

function updateBtn() {
    const ids = JSON.parse(localStorage.getItem('comparator') || '[]');
    const btn = document.getElementById('compare-btn');
    if (!btn) return;
    if (ids.includes(CAR_ID)) {
        btn.textContent = '✓ Dans le comparateur — Voir la comparaison';
        btn.classList.add('bg-green-50', 'border-green-400', 'text-green-700');
        btn.classList.remove('border-gray-200', 'text-gray-700');
    } else {
        btn.textContent = 'Ajouter au comparateur';
        btn.classList.remove('bg-green-50', 'border-green-400', 'text-green-700');
        btn.classList.add('border-gray-200', 'text-gray-700');
    }
}

function toggleComparator(id) {
    let ids   = JSON.parse(localStorage.getItem('comparator') || '[]');
    let names = JSON.parse(localStorage.getItem('comparator_names') || '{}');
    if (ids.includes(id)) {
        const url = '/voitures-neuves/comparer?' + ids.map(i => 'ids[]=' + i).join('&');
        window.location.href = url;
        return;
    }
    if (ids.length >= 3) {
        alert('Vous pouvez comparer au maximum 3 véhicules. Retirez-en un depuis le comparateur.');
        return;
    }
    ids.push(id);
    names[id] = CAR_NAME;
    localStorage.setItem('comparator', JSON.stringify(ids));
    localStorage.setItem('comparator_names', JSON.stringify(names));
    updateBtn();
    if (typeof syncComparatorBar === 'function') syncComparatorBar();
}

function submitDevis(e) {
    e.preventDefault();
    document.getElementById('devis-form').classList.add('hidden');
    document.getElementById('devis-success').classList.remove('hidden');
    setTimeout(() => {
        document.getElementById('devisModal').classList.add('hidden');
        document.getElementById('devis-form').classList.remove('hidden');
        document.getElementById('devis-success').classList.add('hidden');
        document.getElementById('devis-form').reset();
    }, 3000);
}

document.addEventListener('DOMContentLoaded', updateBtn);
</script>
@endpush
