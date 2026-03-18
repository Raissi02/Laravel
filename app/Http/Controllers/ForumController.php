<?php

namespace App\Http\Controllers;

use App\Models\ForumTopic;
use App\Models\ForumComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    public function index(Request $request)
    {
        $topics = ForumTopic::with(['user', 'comments.user', 'likedByUsers'])
            ->withCount('comments')
            ->where('is_active', true);

        // Apply category filter
        if ($request->filled('category') && $request->category !== 'Tous') {
            $topics->where('category', $request->category);
        }

        $topics = $topics->orderBy('created_at', 'desc')->get();

        return view('forum.index', compact('topics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:200',
            'category' => 'required|in:Actualités,Conseils,Avis,Questions',
            'content'  => 'required|string|max:5000',
        ]);

        ForumTopic::create([
            'user_id'  => Auth::id(),
            'title'    => $request->title,
            'category' => $request->category,
            'content'  => $request->content,
        ]);

        return back()->with('success', 'Votre sujet a été publié.');
    }

    public function comment(Request $request, ForumTopic $forumTopic)
    {
        $request->validate(['content' => 'required|string|max:1000']);

        ForumComment::create([
            'topic_id' => $forumTopic->id,
            'user_id'  => Auth::id(),
            'content'  => $request->content,
        ]);

        return back()->with('success', 'Commentaire ajouté.');
    }

    public function like(ForumTopic $forumTopic)
    {
        $user = Auth::user();

        if ($forumTopic->likedByUsers()->where('user_id', $user->id)->exists()) {
            $forumTopic->likedByUsers()->detach($user->id);
            $forumTopic->decrement('likes');
        } else {
            $forumTopic->likedByUsers()->attach($user->id);
            $forumTopic->increment('likes');
        }

        return back();
    }

    public function destroy(ForumTopic $forumTopic)
    {
        abort_unless(Auth::user()->isAdmin(), 403);
        $forumTopic->update(['is_active' => false]);

        return back()->with('success', 'Sujet masqué.');
    }
}
