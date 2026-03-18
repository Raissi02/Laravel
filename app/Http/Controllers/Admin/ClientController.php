<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'client')->withCount('carsUsed');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name',  'like', '%' . $request->search . '%')
                  ->orWhere('email',      'like', '%' . $request->search . '%');
            });
        }

        $clients = $query->orderBy('created_at')->paginate(20);

        return view('admin.clients.index', compact('clients'));
    }

    public function show(User $client)
    {
        $client->load(['carsUsed.brand', 'forumTopics']);
        return view('admin.clients.show', compact('client'));
    }

    public function toggleStatus(User $client)
    {
        $client->update(['is_active' => !$client->is_active]);
        $msg = $client->is_active ? 'Compte activé.' : 'Compte désactivé.';

        return back()->with('success', $msg);
    }
}
