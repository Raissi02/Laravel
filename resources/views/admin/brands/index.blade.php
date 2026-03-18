@extends('layouts.admin')
@section('title', 'Gestion des Marques')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Gestion des Marques</h1>
        <p class="text-gray-500 text-sm mt-1">Gérez le catalogue des constructeurs</p>
    </div>
    <button onclick="document.getElementById('addBrandModal').classList.remove('hidden')"
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm flex items-center gap-2 transition">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        Ajouter une marque
    </button>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Logo</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Nom</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pays</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Modèles</th>
                <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($brands as $brand)
                <tr class="hover:bg-gray-50/50 transition">
                    <td class="px-6 py-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-sm"
                             style="background-color: {{ $brand->color }}">
                            @if($brand->logo)
                                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="w-7 h-7 object-contain">
                            @else
                                {{ strtoupper(substr($brand->name, 0, 1)) }}
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $brand->name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $brand->country }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                            {{ $brand->cars_new_count }} modèle{{ $brand->cars_new_count > 1 ? 's' : '' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick='openEditBrand({{ json_encode(["id"=>$brand->id,"name"=>$brand->name,"country"=>$brand->country,"color"=>$brand->color]) }})'
                                    class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}"
                                  onsubmit="return confirm('Supprimer {{ $brand->name }} ?')">
                                @csrf @method('DELETE')
                                <button class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition">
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
                    <td colspan="5" class="px-6 py-16 text-center text-gray-400">Aucune marque enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ── ADD MODAL ── --}}
<div id="addBrandModal"
     class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
     onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-7" onclick="event.stopPropagation()">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Ajouter une marque</h2>
        <form method="POST" action="{{ route('admin.brands.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @include('admin.brands._form')
            <div class="flex gap-3 justify-end pt-2">
                <button type="button" onclick="document.getElementById('addBrandModal').classList.add('hidden')"
                        class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    Annuler
                </button>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition">
                    Ajouter
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── EDIT MODAL ── --}}
<div id="editBrandModal"
     class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
     onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-7" onclick="event.stopPropagation()">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Modifier la marque</h2>
        <form method="POST" id="editBrandForm" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            @include('admin.brands._form')
            <div class="flex gap-3 justify-end pt-2">
                <button type="button" onclick="document.getElementById('editBrandModal').classList.add('hidden')"
                        class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    Annuler
                </button>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditBrand(data) {
        const form = document.getElementById('editBrandForm');
        form.action = '/admin/marques/' + data.id;
        form.querySelector('[name="name"]').value   = data.name;
        form.querySelector('[name="country"]').value = data.country;
        form.querySelector('[name="color"]').value  = data.color;
        document.getElementById('editBrandModal').classList.remove('hidden');
    }
</script>
@endpush
@endsection
