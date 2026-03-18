<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CarNew;
use App\Models\CarUsed;
use App\Models\User;
use App\Models\ForumTopic;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'brands'   => Brand::count(),
            'vehicles' => CarNew::where('is_active', true)->count(),
            'clients'  => User::where('role', 'client')->count(),
            'listings' => CarUsed::where('status', 'approved')->count(),
            'pending'  => CarUsed::where('status', 'pending')->count(),
        ];

        // Mix recent activity: new vehicles + pending used cars + new clients
        $recentVehicles = CarNew::with('brand')->latest()->take(3)->get()
            ->map(fn($v) => [
                'type'    => 'vehicle',
                'label'   => 'Nouveau véhicule ajouté',
                'detail'  => $v->brand->name . ' ' . $v->model,
                'time'    => $v->created_at,
                'link'    => route('admin.vehicles.edit', $v),
                'color'   => 'bg-blue-100 text-blue-600',
                'icon'    => 'M12 6v6m0 0v6m0-6h6m-6 0H6',
            ]);

        $recentUsed = CarUsed::with(['brand', 'user'])->where('status', 'pending')->latest()->take(3)->get()
            ->map(fn($u) => [
                'type'    => 'used',
                'label'   => 'Annonce en attente de validation',
                'detail'  => $u->brand->name . ' ' . $u->model . ' — ' . $u->seller_name,
                'time'    => $u->created_at,
                'link'    => route('admin.used.index', ['status' => 'pending']),
                'color'   => 'bg-amber-100 text-amber-600',
                'icon'    => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            ]);

        $recentClients = User::where('role', 'client')->latest()->take(2)->get()
            ->map(fn($u) => [
                'type'    => 'client',
                'label'   => 'Nouvel inscrit',
                'detail'  => $u->full_name . ' — ' . $u->email,
                'time'    => $u->created_at,
                'link'    => route('admin.clients.index'),
                'color'   => 'bg-purple-100 text-purple-600',
                'icon'    => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z',
            ]);

        $activity = $recentVehicles->concat($recentUsed)->concat($recentClients)
            ->sortByDesc('time')
            ->take(8)
            ->values();

        return view('admin.dashboard', compact('stats', 'activity'));
    }
}
