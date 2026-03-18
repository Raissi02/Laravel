@extends('layouts.app')
@section('title', 'Forum AutoMoto')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Forum AutoMoto</h1>
            <p class="text-gray-500 text-sm">Échangez avec la communauté</p>
        </div>
        @auth
            <button onclick="document.getElementById('newTopicModal').classList.remove('hidden')"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm flex items-center gap-2 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Nouveau sujet
            </button>
        @endauth
    </div>

    {{-- Category filters --}}
    <div class="flex gap-2 flex-wrap mt-6 mb-8">
        @foreach(['Tous','Actualités','Conseils','Avis','Questions'] as $cat)
            <a href="{{ route('forum.index', ['category' => $cat]) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition
                      {{ (request('category', 'Tous') === $cat)
                            ? 'bg-gray-900 text-white'
                            : 'bg-white border border-gray-200 text-gray-600 hover:border-gray-400' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    {{-- Topics list --}}
    <div class="space-y-4">
        @forelse($topics as $topic)
            <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-sm transition" id="topic-{{ $topic->id }}">

                {{-- Topic row --}}
                <div class="p-5">
                    <div class="flex items-start gap-4">
                        {{-- Avatar --}}
                        <div class="w-10 h-10 bg-gray-200 rounded-full overflow-hidden flex items-center justify-center font-semibold text-sm text-gray-600 shrink-0">
                            @if($topic->user->avatar_url)
                                <img src="{{ $topic->user->avatar_url }}" class="w-full h-full object-cover" alt="{{ $topic->user->initials }}">
                            @else
                                {{ $topic->user->initials }}
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-3 flex-wrap">
                                <div>
                                    <h3 class="font-bold text-gray-900 hover:text-brand cursor-pointer"
                                        onclick="toggleComments({{ $topic->id }})">
                                        {{ $topic->title }}
                                    </h3>
                                    <div class="flex items-center gap-2 text-xs text-gray-400 mt-0.5">
                                        <span>{{ $topic->user->first_name }}</span>
                                        <span>•</span>
                                        <span>{{ $topic->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full shrink-0 {{ $topic->category_color }}">
                                    {{ $topic->category }}
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ $topic->content }}</p>

                            {{-- Stats + actions --}}
                            <div class="flex items-center gap-4 mt-3">
                                <button onclick="toggleComments({{ $topic->id }})"
                                        class="flex items-center gap-1.5 text-xs text-gray-400 hover:text-brand transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    {{ $topic->comments_count }} réponse{{ $topic->comments_count !== 1 ? 's' : '' }}
                                </button>

                                @auth
                                    <form method="POST" action="{{ route('forum.like', $topic) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="flex items-center gap-1.5 text-xs transition
                                                    {{ $topic->likedByUsers->contains(auth()->id()) ? 'text-brand font-semibold' : 'text-gray-400 hover:text-brand' }}">
                                            <svg class="w-4 h-4" fill="{{ $topic->likedByUsers->contains(auth()->id()) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                                            </svg>
                                            {{ $topic->likes }} like{{ $topic->likes !== 1 ? 's' : '' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="flex items-center gap-1.5 text-xs text-gray-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                                        </svg>
                                        {{ $topic->likes }} like{{ $topic->likes !== 1 ? 's' : '' }}
                                    </span>
                                @endauth

                                @auth
                                    @if(auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('forum.destroy', $topic) }}" class="inline"
                                              onsubmit="return confirm('Masquer ce sujet ?')">
                                            @csrf @method('DELETE')
                                            <button class="text-xs text-red-400 hover:text-red-600 transition">Masquer</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Collapsible comments --}}
                <div id="comments-{{ $topic->id }}" class="hidden border-t border-gray-100 bg-gray-50">
                    <div class="px-5 py-4 space-y-3">
                        <p class="text-xs font-semibold text-gray-500 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            Commentaires
                        </p>

                        @forelse($topic->comments as $comment)
                            <div class="flex gap-3 items-start">
                                <div class="w-8 h-8 bg-gray-200 rounded-full overflow-hidden flex items-center justify-center text-xs font-semibold text-gray-600 shrink-0">
                                    @if($comment->user->avatar_url)
                                        <img src="{{ $comment->user->avatar_url }}" class="w-full h-full object-cover" alt="{{ $comment->user->initials }}">
                                    @else
                                        {{ $comment->user->initials }}
                                    @endif
                                </div>
                                <div class="flex-1 bg-white rounded-xl px-4 py-3 border border-gray-100">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-semibold text-gray-700">{{ $comment->user->full_name }}</span>
                                        <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $comment->content }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400 text-center py-2">Aucun commentaire — soyez le premier !</p>
                        @endforelse

                        {{-- Add comment --}}
                        @auth
                            <form method="POST" action="{{ route('forum.comment', $topic) }}"
                                  class="flex gap-3 items-start pt-2">
                                @csrf
                                <div class="w-8 h-8 bg-brand/10 rounded-full overflow-hidden flex items-center justify-center text-xs font-semibold text-brand shrink-0">
                                    @if(auth()->user()->avatar_url)
                                        <img src="{{ auth()->user()->avatar_url }}" class="w-full h-full object-cover">
                                    @else
                                        {{ auth()->user()->initials }}
                                    @endif
                                </div>
                                <div class="flex-1 relative">
                                    <input type="text" name="content" placeholder="Ajouter un commentaire..."
                                           required maxlength="1000"
                                           class="w-full border border-gray-200 rounded-xl px-4 py-3 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition bg-white">
                                    <button type="submit"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-brand hover:text-blue-700 transition">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        @else
                            <p class="text-sm text-center text-gray-400 py-2">
                                <a href="{{ route('auth.login') }}" class="text-brand hover:underline">Connectez-vous</a> pour commenter.
                            </p>
                        @endauth
                    </div>
                </div>

            </div>
        @empty
            <div class="text-center py-20 text-gray-400">
                <p class="text-lg">Aucun sujet pour le moment.</p>
                @auth
                    <p class="text-sm mt-2">Lancez la discussion !</p>
                @endauth
            </div>
        @endforelse
    </div>
</div>

{{-- ── NEW TOPIC MODAL ── --}}
@auth
<div id="newTopicModal"
     class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
     onclick="if(event.target===this) this.classList.add('hidden')">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-7" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Nouveau sujet</h2>
            <button onclick="document.getElementById('newTopicModal').classList.add('hidden')"
                    class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition text-gray-400 hover:text-gray-700">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        @if($errors->has('title') || $errors->has('category') || $errors->has('content'))
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('forum.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Titre du sujet *</label>
                <input type="text" name="title" value="{{ old('title') }}" required maxlength="200"
                       placeholder="Ex: Meilleure voiture pour famille de 4 ?"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Catégorie *</label>
                <select name="category"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition">
                    @foreach(['Questions','Conseils','Avis','Actualités'] as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Contenu *</label>
                <textarea name="content" rows="5" required maxlength="5000"
                          placeholder="Décrivez votre sujet en détail..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition resize-none">{{ old('content') }}</textarea>
            </div>

            <div class="flex gap-3 justify-end pt-2">
                <button type="button"
                        onclick="document.getElementById('newTopicModal').classList.add('hidden')"
                        class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    Annuler
                </button>
                <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold flex items-center gap-2 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Publier
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Auto-open modal if validation failed
    @if($errors->has('title') || $errors->has('category') || $errors->has('content'))
        document.getElementById('newTopicModal').classList.remove('hidden');
    @endif
</script>
@endpush
@endauth

@push('scripts')
<script>
    function toggleComments(topicId) {
        const el = document.getElementById('comments-' + topicId);
        el.classList.toggle('hidden');
    }
</script>
@endpush

@endsection
