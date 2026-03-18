<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumTopic;
use App\Models\ForumComment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ForumController extends Controller
{
    public function index(Request $request)
    {
        $query = ForumTopic::with(['user', 'comments.user'])
            ->withCount('comments')
            ->latest();

        if ($request->filter === 'active') {
            $query->where('is_active', true);
        } elseif ($request->filter === 'hidden') {
            $query->where('is_active', false);
        }

        $topics = $query->paginate(20);

        $stats = [
            'active'   => ForumTopic::where('is_active', true)->count(),
            'hidden'   => ForumTopic::where('is_active', false)->count(),
            'comments' => ForumComment::count(),
        ];

        return view('admin.forum.index', compact('topics', 'stats'));
    }

    public function toggle(ForumTopic $topic)
    {
        $topic->update(['is_active' => !$topic->is_active]);
        $msg = $topic->is_active ? 'Sujet rétabli.' : 'Sujet masqué.';
        return back()->with('success', $msg);
    }

    public function destroy(ForumTopic $topic)
    {
        $topic->delete(); // cascades to comments + likes via migration
        return back()->with('success', 'Sujet supprimé définitivement.');
    }

    public function destroyComment(ForumComment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Commentaire supprimé.');
    }
}
