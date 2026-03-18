@extends('layouts.admin')
@section('title', 'Modifier ' . $vehicle->brand->name . ' ' . $vehicle->model)

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.vehicles.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-800 transition mb-4">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour aux véhicules
    </a>
    <h1 class="text-2xl font-bold text-gray-900">Modifier — {{ $vehicle->brand->name }} {{ $vehicle->model }}</h1>
</div>

<div class="max-w-3xl bg-white rounded-2xl border border-gray-100 shadow-sm p-8">

    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm space-y-1">
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}"
          enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div>
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Identité</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Marque *</label>
                    <select name="brand_id" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id', $vehicle->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Modèle *</label>
                    <input type="text" name="model" required value="{{ old('model', $vehicle->model) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Année *</label>
                    <input type="number" name="year" required min="2000" max="{{ date('Y') + 1 }}" value="{{ old('year', $vehicle->year) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Couleur</label>
                    <input type="text" name="color" value="{{ old('color', $vehicle->color) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Motorisation</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Carburant *</label>
                    <select name="fuel_type" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                        @foreach(['Essence','Diesel','Hybride','Électrique','GPL'] as $f)
                            <option value="{{ $f }}" {{ old('fuel_type', $vehicle->fuel_type) === $f ? 'selected' : '' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Transmission *</label>
                    <select name="transmission" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                        @foreach(['Manuelle','Automatique'] as $t)
                            <option value="{{ $t }}" {{ old('transmission', $vehicle->transmission) === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Puissance (ch) *</label>
                    <input type="number" name="horsepower" required min="50" value="{{ old('horsepower', $vehicle->horsepower) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Couple (Nm)</label>
                    <input type="number" name="torque" value="{{ old('torque', $vehicle->torque) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Consommation (L/100km)</label>
                    <input type="number" name="consumption" step="0.1" value="{{ old('consumption', $vehicle->consumption) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kilométrage (km)</label>
                    <input type="number" name="mileage" min="0" value="{{ old('mileage', $vehicle->mileage) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Dimensions & Prix</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Prix (€) *</label>
                    <input type="number" name="price" required min="1000" step="100" value="{{ old('price', $vehicle->price) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Garantie (années)</label>
                    <input type="number" name="warranty_years" min="0" max="10" value="{{ old('warranty_years', $vehicle->warranty_years) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nb de portes</label>
                    <input type="number" name="doors" min="2" max="6" value="{{ old('doors', $vehicle->doors) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nb de places</label>
                    <input type="number" name="seats" min="1" max="9" value="{{ old('seats', $vehicle->seats) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Volume coffre (L)</label>
                    <input type="number" name="trunk_volume" min="0" value="{{ old('trunk_volume', $vehicle->trunk_volume) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Description & Équipements</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                    <textarea name="description" rows="4" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition resize-none">{{ old('description', $vehicle->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Options (une par ligne)</label>
                    <textarea name="options_text" rows="4" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition resize-none font-mono">{{ old('options_text', $vehicle->options ? implode("\n", $vehicle->options) : '') }}</textarea>
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Photos</h2>

            {{-- Main image --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Photo principale
                    <span class="text-gray-400 font-normal">(couverture)</span>
                </label>
                @if($vehicle->main_image)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $vehicle->main_image) }}" alt="" class="h-20 rounded-xl object-cover border border-gray-200">
                        <span class="text-xs text-gray-400">Actuelle — choisir une nouvelle pour remplacer</span>
                    </div>
                @endif
                <input type="file" name="main_image" accept="image/*" id="mainImageInput"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                <div id="mainPreview" class="hidden mt-2">
                    <img id="mainPreviewImg" src="" class="h-24 rounded-xl object-cover border border-gray-200">
                </div>
            </div>

            {{-- Existing gallery --}}
            @if($vehicle->images->isNotEmpty())
                <div class="mb-3">
                    <p class="text-sm font-medium text-gray-700 mb-2">Photos du carousel actuelles</p>
                    <div class="flex gap-2 flex-wrap">
                        @foreach($vehicle->images as $img)
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $img->path) }}"
                                     class="h-20 w-28 rounded-xl object-cover border border-gray-200">
                                <form method="POST"
                                      action="{{ route('admin.vehicles.image.delete', $img) }}"
                                      class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow"
                                            title="Supprimer cette photo">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Add gallery photos --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Ajouter des photos au carousel
                    <span class="text-gray-400 font-normal">(jusqu'à 2)</span>
                </label>
                <input type="file" name="gallery[]" accept="image/*" multiple id="galleryInput"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                <div id="galleryPreviews" class="flex gap-2 mt-2"></div>
            </div>
        </div>

        <div class="flex gap-4 pt-2">
            <a href="{{ route('admin.vehicles.index') }}"
               class="px-6 py-3 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                Annuler
            </a>
            <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.querySelector('form').addEventListener('submit', function() {
        const textarea = this.querySelector('[name="options_text"]');
        const lines    = textarea.value.split('\n').map(l => l.trim()).filter(Boolean);
        lines.forEach((line, i) => {
            const inp = document.createElement('input');
            inp.type  = 'hidden';
            inp.name  = 'options[' + i + ']';
            inp.value = line;
            this.appendChild(inp);
        });
        textarea.name = '_options_text_ignore';
    });

    document.getElementById('mainImageInput')?.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('mainPreviewImg').src = e.target.result;
            document.getElementById('mainPreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('galleryInput')?.addEventListener('change', function() {
        const wrap = document.getElementById('galleryPreviews');
        wrap.innerHTML = '';
        Array.from(this.files).slice(0, 2).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'h-20 w-28 rounded-xl object-cover border border-gray-200';
                wrap.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
@endsection
