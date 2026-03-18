@extends('layouts.app')
@section('title', 'Mon compte')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Header --}}
    <div class="flex items-center gap-4 mb-8">
        {{-- Avatar display --}}
        <div class="relative shrink-0">
            @if($user->avatar_url)
                <img src="{{ $user->avatar_url }}"
                     alt="{{ $user->full_name }}"
                     class="w-16 h-16 rounded-2xl object-cover border border-gray-100">
            @else
                <div class="w-16 h-16 bg-brand/10 rounded-2xl flex items-center justify-center text-brand font-bold text-xl">
                    {{ $user->initials }}
                </div>
            @endif
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $user->full_name }}</h1>
            <p class="text-gray-500 text-sm">{{ $user->email }} · Membre depuis {{ $user->created_at->format('F Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- ── LEFT: Edit profile form ── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Profile form --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-bold text-gray-900 mb-5">Informations personnelles</h2>

                <form method="POST" action="{{ route('account.update') }}"
                      enctype="multipart/form-data" class="space-y-5">
                    @csrf @method('PUT')

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    {{-- Avatar upload --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Photo de profil</label>
                        <div class="flex items-center gap-4">
                            {{-- Current avatar / preview --}}
                            <div id="avatarWrap"
                                 class="w-16 h-16 rounded-2xl overflow-hidden shrink-0 border border-gray-200 bg-gray-100 flex items-center justify-center">
                                @if($user->avatar_url)
                                    <img id="avatarPreview" src="{{ $user->avatar_url }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span id="avatarInitials"
                                          class="text-lg font-bold text-gray-400">{{ $user->initials }}</span>
                                @endif
                            </div>

                            <div class="flex-1 space-y-2">
                                <label for="avatarInput"
                                       class="inline-flex items-center gap-2 cursor-pointer bg-white border border-gray-200 hover:border-brand hover:bg-blue-50 text-gray-600 hover:text-brand px-4 py-2 rounded-xl text-sm font-medium transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Choisir une photo
                                </label>
                                <input type="file" id="avatarInput" name="avatar"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="hidden">
                                <p class="text-xs text-gray-400">JPG, PNG ou WebP · max 2 Mo</p>
                                @if($user->avatar_url)
                                    <label class="flex items-center gap-1.5 cursor-pointer text-xs text-red-400 hover:text-red-600 transition">
                                        <input type="checkbox" name="remove_avatar" value="1" class="rounded">
                                        Supprimer la photo actuelle
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Name --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Prénom</label>
                            <input type="text" name="first_name"
                                   value="{{ old('first_name', $user->first_name) }}"
                                   required maxlength="50"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom</label>
                            <input type="text" name="last_name"
                                   value="{{ old('last_name', $user->last_name) }}"
                                   required maxlength="50"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                        </div>
                    </div>

                    {{-- Email (read-only) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled
                               class="w-full border border-gray-100 rounded-xl px-4 py-3 text-sm bg-gray-50 text-gray-400 cursor-not-allowed">
                        <p class="text-xs text-gray-400 mt-1">L'adresse email ne peut pas être modifiée.</p>
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Téléphone</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="06 12 34 56 78" maxlength="20"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                    </div>

                    {{-- Password --}}
                    <div class="border-t border-gray-100 pt-4">
                        <p class="text-sm font-medium text-gray-700 mb-3">
                            Changer le mot de passe
                            <span class="text-gray-400 font-normal">(laisser vide pour conserver l'actuel)</span>
                        </p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1.5">Nouveau mot de passe</label>
                                <input type="password" name="password"
                                       placeholder="••••••••" minlength="8"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1.5">Confirmer</label>
                                <input type="password" name="password_confirmation"
                                       placeholder="••••••••"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                                class="bg-brand hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl text-sm transition">
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>

            {{-- My listings --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-bold text-gray-900">Mes annonces</h2>
                    <a href="{{ route('occasions.create') }}"
                       class="text-sm text-brand font-medium hover:underline">+ Déposer une annonce</a>
                </div>

                @forelse($listings as $listing)
                    <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl overflow-hidden shrink-0 flex items-center justify-center text-xl"
                                 style="background-color: {{ $listing->brand->color ?? '#6B7280' }}">
                                @if($listing->main_image)
                                    <img src="{{ asset('storage/' . $listing->main_image) }}"
                                         class="w-full h-full object-cover">
                                @else
                                    🚙
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">
                                    {{ $listing->brand->name }} {{ $listing->model }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $listing->year }} · {{ $listing->formatted_mileage }} · {{ $listing->formatted_price }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            @php
                                $statusMap = [
                                    'pending'  => ['bg-amber-100 text-amber-700',  'En attente'],
                                    'approved' => ['bg-green-100 text-green-700',  'Publiée'],
                                    'rejected' => ['bg-red-100 text-red-600',      'Refusée'],
                                ];
                                [$cls, $label] = $statusMap[$listing->status]
                                    ?? ['bg-gray-100 text-gray-600', $listing->status];
                            @endphp
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $cls }}">
                                {{ $label }}
                            </span>
                            <a href="{{ route('occasions.edit', $listing) }}"
                               class="text-xs text-brand hover:underline transition">Modifier</a>
                            <form method="POST" action="{{ route('occasions.destroy', $listing) }}"
                                  onsubmit="return confirm('Supprimer cette annonce ?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-400 hover:text-red-600 transition">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-gray-400">
                        <p class="text-sm">Vous n'avez aucune annonce pour le moment.</p>
                        <a href="{{ route('occasions.create') }}"
                           class="text-brand text-sm hover:underline mt-1 inline-block">
                            Déposer une annonce
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ── RIGHT: Stats sidebar ── --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-4">Résumé</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Annonces publiées</span>
                        <span class="font-bold text-gray-900">
                            {{ $listings->where('status', 'approved')->count() }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">En attente</span>
                        <span class="font-bold text-amber-600">
                            {{ $listings->where('status', 'pending')->count() }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Membre depuis</span>
                        <span class="font-bold text-gray-900">
                            {{ $user->created_at->format('d/m/Y') }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Statut</span>
                        @if($user->is_active)
                            <span class="text-xs font-semibold bg-green-100 text-green-700 px-2.5 py-1 rounded-full">
                                Actif
                            </span>
                        @else
                            <span class="text-xs font-semibold bg-red-100 text-red-600 px-2.5 py-1 rounded-full">
                                Inactif
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Quick links --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-4">Accès rapides</h3>
                <div class="space-y-2">
                    <a href="{{ route('occasions.index') }}"
                       class="flex items-center gap-2 text-sm text-gray-600 hover:text-brand transition py-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0M5 9l1.5-5h11L19 9H5z"/>
                        </svg>
                        Voir les occasions
                    </a>
                    <a href="{{ route('cars.index') }}"
                       class="flex items-center gap-2 text-sm text-gray-600 hover:text-brand transition py-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                        </svg>
                        Explorer les voitures neuves
                    </a>
                    <a href="{{ route('forum.index') }}"
                       class="flex items-center gap-2 text-sm text-gray-600 hover:text-brand transition py-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        Forum
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
document.getElementById('avatarInput')?.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const wrap = document.getElementById('avatarWrap');
        // Replace initials span with preview image (or update existing img)
        let img = document.getElementById('avatarPreview');
        const initials = document.getElementById('avatarInitials');
        if (initials) initials.remove();
        if (!img) {
            img = document.createElement('img');
            img.id = 'avatarPreview';
            img.className = 'w-full h-full object-cover';
            wrap.innerHTML = '';
            wrap.appendChild(img);
        }
        img.src = e.target.result;
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
@endsection
