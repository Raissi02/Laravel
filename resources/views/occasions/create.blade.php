@extends('layouts.app')
@section('title', 'Déposer une annonce')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Tab switcher --}}
    <div class="flex bg-gray-100 rounded-xl p-1 max-w-xs mb-8">
        <a href="{{ route('occasions.index') }}"
           class="flex-1 text-center py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 transition">
            Voir les annonces
        </a>
        <a href="{{ route('occasions.create') }}"
           class="flex-1 text-center py-2.5 rounded-lg text-sm font-semibold bg-blue-600 text-white shadow transition">
            Déposer une annonce
        </a>
    </div>

    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-7">Vendez votre véhicule</h1>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('occasions.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Brand + Model --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Marque</label>
                    <select name="brand_id"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('brand_id') border-red-300 @enderror">
                        <option value="">Sélectionner</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Modèle</label>
                    <input type="text" name="model" value="{{ old('model') }}" placeholder="ex: Clio, Golf..."
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('model') border-red-300 @enderror">
                </div>
            </div>

            {{-- Year + Mileage --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Année</label>
                    <input type="number" name="year" value="{{ old('year') }}" placeholder="{{ date('Y') }}" min="1990" max="{{ date('Y') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('year') border-red-300 @enderror">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kilométrage</label>
                    <input type="number" name="mileage" value="{{ old('mileage') }}" placeholder="ex: 45000" min="0"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('mileage') border-red-300 @enderror">
                </div>
            </div>

            {{-- Price + Fuel --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Prix (€)</label>
                    <input type="number" name="price" value="{{ old('price') }}" placeholder="ex: 12000" min="500"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('price') border-red-300 @enderror">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Carburant</label>
                    <select name="fuel_type"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('fuel_type') border-red-300 @enderror">
                        @foreach(['Essence','Diesel','Hybride','Électrique','GPL'] as $f)
                            <option value="{{ $f }}" {{ old('fuel_type') === $f ? 'selected' : '' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                <textarea name="description" rows="4" placeholder="État du véhicule, options, historique..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition resize-none @error('description') border-red-300 @enderror">{{ old('description') }}</textarea>
            </div>

            {{-- Photos --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Photos</label>
                <label class="block border-2 border-dashed border-gray-200 rounded-xl p-8 text-center cursor-pointer hover:border-brand hover:bg-blue-50/30 transition group">
                    <input type="file" name="image" accept="image/*" class="hidden" id="photoInput">
                    <svg class="w-10 h-10 text-gray-300 group-hover:text-brand mx-auto mb-3 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-sm text-gray-400 group-hover:text-gray-600 transition">Cliquez pour ajouter des photos</p>
                    <p class="text-xs text-gray-300 mt-1">JPG, PNG — max 2 Mo</p>
                </label>
                <div id="photoPreview" class="mt-3 hidden">
                    <img id="previewImg" src="" alt="Aperçu" class="h-32 rounded-xl object-cover">
                </div>
            </div>

            {{-- Seller info --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Vos coordonnées</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <input type="text" name="seller_name" value="{{ old('seller_name', auth()->user()->full_name) }}"
                               placeholder="Nom"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                    </div>
                    <div>
                        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                               placeholder="Téléphone"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                    </div>
                </div>
            </div>

            {{-- City --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Ville</label>
                <input type="text" name="city" value="{{ old('city') }}" placeholder="ex: Paris, Lyon..."
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
            </div>

            <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-400 text-white font-semibold py-4 rounded-xl transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                Publier l'annonce
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('photoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('previewImg').src = ev.target.result;
            document.getElementById('photoPreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
@endsection
