<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CarNew;
use App\Models\CarUsed;
use App\Models\ForumTopic;

class HomeController extends Controller
{
    public function index()
    {
        $brands       = Brand::withCount('carsNew')->orderByDesc('cars_new_count')->get();
        $totalCars    = CarNew::where('is_active', true)->count();
        $totalUsed    = CarUsed::where('status', 'approved')->count();
        $totalTopics  = ForumTopic::where('is_active', true)->count();
        $latestUsed   = CarUsed::with(['brand', 'user'])
                            ->where('status', 'approved')
                            ->latest()
                            ->limit(3)
                            ->get();
        $latestTopics = ForumTopic::with('user')
                            ->where('is_active', true)
                            ->orderByDesc('likes')
                            ->limit(3)
                            ->get();

        return view('home', compact(
            'brands', 'totalCars', 'totalUsed', 'totalTopics',
            'latestUsed', 'latestTopics'
        ));
    }
}
