@extends('layouts.app')
@section('title', 'Modifier mon annonce')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="flex bg-gray-100 rounded-xl p-1 max-w-xs mb-8">
        <a href="{{ route('occasions.index') }}"
           class="flex-1 text-center py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 transition">
            Voir les annonces
        </a>
        <span class="flex-1 text-center py-2.5 rounded-lg text-sm font-semibold bg-blue-600 text-white shadow">
            Modifier l'annonce
        </span>
    </div>

    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-7">Modifier votre annonce</h1>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('occasions.update', $listing) }}"
              enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Marque</label>
                    <select name="brand_id"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('brand_id') border-red-300 @enderror">
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}"
                                    {{ old('brand_id', $listing->brand_id) == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Modèle</label>
                    <input type="text" name="model" value="{{ old('model', $listing->model) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('model') border-red-300 @enderror">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Année</label>
                    <input type="number" name="year" value="{{ old('year', $listing->year) }}"
                           min="1990" max="{{ date('Y') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('year') border-red-300 @enderror">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kilométrage</label>
                    <input type="number" name="mileage" value="{{ old('mileage', $listing->mileage) }}" min="0"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('mileage') border-red-300 @enderror">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Prix (€)</label>
                    <input type="number" name="price" value="{{ old('price', $listing->price) }}" min="500"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition @error('price') border-red-300 @enderror">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Carburant</label>
                    <select name="fuel_type"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                        @foreach(['Essence','Diesel','Hybride','Électrique','GPL'] as $f)
                            <option value="{{ $f }}" {{ old('fuel_type', $listing->fuel_type) === $f ? 'selected' : '' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition resize-none">{{ old('description', $listing->description) }}</textarea>
            </div>

            {{-- Current image --}}
            @if($listing->main_image)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Photo actuelle</label>
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('storage/' . $listing->main_image) }}"
                             class="h-24 rounded-xl object-cover border border-gray-200">
                        <label class="flex items-center gap-1.5 text-xs text-red-400 hover:text-red-600 cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded">
                            Supprimer la photo
                        </label>
                    </div>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    {{ $listing->main_image ? 'Remplacer la photo' : 'Ajouter une photo' }}
                </label>
                <label class="block border-2 border-dashed border-gray-200 rounded-xl p-6 text-center
                              cursor-pointer hover:border-brand hover:bg-blue-50/30 transition group">
                    <input type="file" name="image" accept="image/*" class="hidden" id="photoInput">
                    <svg class="w-8 h-8 text-gray-300 group-hover:text-brand mx-auto mb-2 transition"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-sm text-gray-400 group-hover:text-gray-600">Cliquez pour choisir une photo</p>
                    <p class="text-xs text-gray-300 mt-1">JPG, PNG — max 2 Mo</p>
                </label>
                <div id="photoPreview" class="mt-3 hidden">
                    <img id="previewImg" src="" class="h-32 rounded-xl object-cover border border-gray-200">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom vendeur</label>
                    <input type="text" name="seller_name" value="{{ old('seller_name', $listing->seller_name) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Téléphone</label>
                    <input type="text" name="phone" value="{{ old('phone', $listing->phone) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Ville</label>
                <input type="text" name="city" value="{{ old('city', $listing->city) }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
            </div>

            <div class="flex gap-3">
                <a href="{{ route('occasions.show', $listing) }}"
                   class="flex-1 text-center border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium py-3 rounded-xl text-sm transition">
                    Annuler
                </a>
                <button type="submit"
                        class="flex-1 bg-amber-500 hover:bg-amber-400 text-white font-semibold py-3 rounded-xl text-sm transition">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('photoInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
        document.getElementById('previewImg').src = ev.target.result;
        document.getElementById('photoPreview').classList.remove('hidden');
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
@endsection
