@extends('layouts.admin')
@section('title', 'Modération du Forum')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Modération du Forum</h1>
        <p class="text-gray-500 text-sm mt-1">Gérez les sujets et commentaires</p>
    </div>
</div>

{{-- Stats strip --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach([
        ['Sujets actifs',   $stats['active'],   'bg-green-500'],
        ['Sujets masqués',  $stats['hidden'],   'bg-gray-400'],
        ['Commentaires',    $stats['comments'], 'bg-blue-500'],
    ] as [$label, $count, $color])
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
            <div class="w-10 h-10 {{ $color }} rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500">{{ $label }}</p>
                <p class="text-2xl font-bold text-gray-900">{{ $count }}</p>
            </div>
        </div>
    @endforeach
</div>

{{-- Filter tabs --}}
<div class="flex gap-2 mb-5">
    @foreach(['all' => 'Tous', 'active' => 'Actifs', 'hidden' => 'Masqués'] as $val => $label)
        <a href="{{ route('admin.forum.index', ['filter' => $val === 'all' ? null : $val]) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition
                  {{ (request('filter', 'all') === $val)
                        ? 'bg-blue-600 text-white'
                        : 'bg-white border border-gray-200 text-gray-600 hover:border-gray-400' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

{{-- Topics table --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Sujet</th>
                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Auteur</th>
                <th class="text-center px-4 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Cat.</th>
                <th class="text-center px-4 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Rép.</th>
                <th class="text-center px-4 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Likes</th>
                <th class="text-left px-4 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                <th class="text-center px-4 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Statut</th>
                <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($topics as $topic)
                <tr class="hover:bg-gray-50/50 transition {{ !$topic->is_active ? 'opacity-60' : '' }}">
                    <td class="px-6 py-4 max-w-xs">
                        <p class="font-medium text-gray-900 truncate">{{ $topic->title }}</p>
                        <p class="text-xs text-gray-400 truncate mt-0.5">{{ Str::limit($topic->content, 60) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-gray-200 rounded-full overflow-hidden flex items-center justify-center text-xs font-semibold text-gray-600 shrink-0">
                                @if($topic->user->avatar_url)
                                    <img src="{{ $topic->user->avatar_url }}" class="w-full h-full object-cover">
                                @else
                                    {{ $topic->user->initials }}
                                @endif
                            </div>
                            <span class="text-sm text-gray-700">{{ $topic->user->first_name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $topic->category_color }}">
                            {{ $topic->category }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-center text-gray-600">{{ $topic->comments_count }}</td>
                    <td class="px-4 py-4 text-center text-gray-600">{{ $topic->likes }}</td>
                    <td class="px-4 py-4 text-gray-500 text-xs">
                        {{ $topic->created_at->format('d/m/Y') }}<br>
                        <span class="text-gray-400">{{ $topic->created_at->diffForHumans() }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        @if($topic->is_active)
                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Actif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-500 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>Masqué
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-1">
                            {{-- Toggle visibility --}}
                            <form method="POST" action="{{ route('admin.forum.toggle', $topic) }}">
                                @csrf
                                <button type="submit"
                                        class="p-2 rounded-lg transition {{ $topic->is_active
                                            ? 'text-gray-400 hover:text-amber-600 hover:bg-amber-50'
                                            : 'text-gray-400 hover:text-green-600 hover:bg-green-50' }}"
                                        title="{{ $topic->is_active ? 'Masquer' : 'Rétablir' }}">
                                    @if($topic->is_active)
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    @endif
                                </button>
                            </form>

                            {{-- View comments --}}
                            <button onclick="toggleComments({{ $topic->id }})"
                                    class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
                                    title="Voir les commentaires">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
                            </button>

                            {{-- Delete permanently --}}
                            <form method="POST" action="{{ route('admin.forum.destroy', $topic) }}"
                                  onsubmit="return confirm('Supprimer définitivement ce sujet et tous ses commentaires ?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                        title="Supprimer définitivement">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Expandable comments panel --}}
                <tr id="comments-{{ $topic->id }}" class="hidden bg-gray-50/50">
                    <td colspan="8" class="px-6 py-4">
                        <p class="text-xs font-semibold text-gray-500 mb-3 uppercase tracking-wide">
                            Commentaires ({{ $topic->comments_count }})
                        </p>
                        @forelse($topic->comments as $comment)
                            <div class="flex items-start gap-3 mb-3 last:mb-0">
                                <div class="w-7 h-7 bg-gray-200 rounded-full flex items-center justify-center text-xs font-semibold text-gray-600 shrink-0">
                                    {{ $comment->user->initials }}
                                </div>
                                <div class="flex-1 bg-white rounded-xl px-4 py-2.5 border border-gray-100 flex items-center justify-between gap-4">
                                    <div>
                                        <span class="text-xs font-semibold text-gray-700">{{ $comment->user->full_name }}</span>
                                        <span class="text-xs text-gray-400 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                                        <p class="text-sm text-gray-600 mt-0.5">{{ $comment->content }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.forum.comment.destroy', $comment) }}"
                                          onsubmit="return confirm('Supprimer ce commentaire ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="p-1.5 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition shrink-0"
                                                title="Supprimer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400">Aucun commentaire.</p>
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center text-gray-400">Aucun sujet trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $topics->withQueryString()->links() }}</div>

@push('scripts')
<script>
function toggleComments(id) {
    document.getElementById('comments-' + id).classList.toggle('hidden');
}
</script>
@endpush
@endsection
