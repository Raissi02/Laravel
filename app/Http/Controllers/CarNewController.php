<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CarNew;
use Illuminate\Http\Request;

class CarNewController extends Controller
{
    public function index(Request $request)
    {
        $brands = Brand::withCount('carsNew')->get();

        $query = CarNew::with('brand')->where('is_active', true);

        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }

        if ($request->filled('fuel')) {
            $query->where('fuel_type', $request->fuel);
        }

        if ($request->filled('budget')) {
            $query->where('price', '<=', $request->budget);
        }

        $cars = $query->latest()->paginate(12);

        return view('cars.index', compact('brands', 'cars'));
    }

    public function brand(Brand $brand)
    {
        $cars = CarNew::with('brand')
            ->where('brand_id', $brand->id)
            ->where('is_active', true)
            ->get();

        return view('cars.brand', compact('brand', 'cars'));
    }

    public function show(CarNew $carNew)
    {
        $carNew->load('brand', 'images');

        $similar = CarNew::with('brand')
            ->where('brand_id', $carNew->brand_id)
            ->where('id', '!=', $carNew->id)
            ->where('is_active', true)
            ->limit(3)
            ->get();

        // If not enough from same brand, fill with same fuel type
        if ($similar->count() < 3) {
            $extra = CarNew::with('brand')
                ->where('fuel_type', $carNew->fuel_type)
                ->where('id', '!=', $carNew->id)
                ->whereNotIn('id', $similar->pluck('id'))
                ->where('is_active', true)
                ->limit(3 - $similar->count())
                ->get();
            $similar = $similar->concat($extra);
        }

        return view('cars.show', compact('carNew', 'similar'));
    }

    public function compare(Request $request)
    {
        $ids  = $request->input('ids', []);
        $cars = CarNew::with('brand')->whereIn('id', $ids)->get();

        return view('cars.compare', compact('cars'));
    }
}
