<div>
    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom de la marque *</label>
    <input type="text" name="name" value="{{ old('name') }}" required placeholder="ex: Toyota"
           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1.5">Pays *</label>
    <input type="text" name="country" value="{{ old('country') }}" required placeholder="ex: France"
           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1.5">Couleur de marque</label>
    <div class="flex items-center gap-3">
        <input type="color" name="color" value="{{ old('color', '#3B82F6') }}"
               class="h-10 w-14 rounded-lg border border-gray-200 cursor-pointer">
        <span class="text-xs text-gray-400">Utilisée pour les cartes de marque</span>
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1.5">Logo (optionnel)</label>
    <input type="file" name="logo" accept="image/*"
           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
</div>
