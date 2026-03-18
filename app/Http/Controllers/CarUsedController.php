<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CarUsed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CarUsedController extends Controller
{
    public function index(Request $request)
    {
        $brands = Brand::orderBy('name')->get();
        $query  = CarUsed::with(['brand', 'user'])->where('status', 'approved');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('model', 'like', '%' . $request->search . '%')
                  ->orWhereHas('brand', fn($b) => $b->where('name', 'like', '%' . $request->search . '%'));
            });
        }
        if ($request->filled('brand'))  $query->where('brand_id', $request->brand);
        if ($request->filled('budget')) $query->where('price', '<=', $request->budget);

        $listings = $query->latest()->paginate(9);

        return view('occasions.index', compact('listings', 'brands'));
    }

    public function show(CarUsed $carUsed)
    {
        // Allow owner to see their own pending/rejected listing, others only see approved
        if ($carUsed->status !== 'approved') {
            abort_unless(Auth::check() && (Auth::id() === $carUsed->user_id || Auth::user()->isAdmin()), 404);
        }

        $carUsed->load(['brand', 'user']);
        return view('occasions.show', ['listing' => $carUsed]);
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();
        return view('occasions.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_id'    => 'required|exists:brands,id',
            'model'       => 'required|string|max:100',
            'year'        => 'required|integer|min:1990|max:' . date('Y'),
            'mileage'     => 'required|integer|min:0',
            'price'       => 'required|numeric|min:500',
            'fuel_type'   => 'required|in:Essence,Diesel,Hybride,Électrique,GPL',
            'description' => 'nullable|string|max:2000',
            'city'        => 'nullable|string|max:100',
            'phone'       => 'nullable|string|max:20',
            'seller_name' => 'nullable|string|max:100',
            'image'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['main_image'] = $request->file('image')->store('occasions', 'public');
        }
        unset($data['image']);

        $data['user_id'] = Auth::id();
        $data['status']  = 'pending';

        CarUsed::create($data);

        return redirect()->route('occasions.index')
            ->with('success', 'Votre annonce a été soumise et sera publiée après validation.');
    }

    public function edit(CarUsed $carUsed)
    {
        abort_unless(Auth::id() === $carUsed->user_id, 403);
        $brands = Brand::orderBy('name')->get();
        return view('occasions.edit', ['listing' => $carUsed, 'brands' => $brands]);
    }

    public function update(Request $request, CarUsed $carUsed)
    {
        abort_unless(Auth::id() === $carUsed->user_id, 403);

        $data = $request->validate([
            'brand_id'    => 'required|exists:brands,id',
            'model'       => 'required|string|max:100',
            'year'        => 'required|integer|min:1990|max:' . date('Y'),
            'mileage'     => 'required|integer|min:0',
            'price'       => 'required|numeric|min:500',
            'fuel_type'   => 'required|in:Essence,Diesel,Hybride,Électrique,GPL',
            'description' => 'nullable|string|max:2000',
            'city'        => 'nullable|string|max:100',
            'phone'       => 'nullable|string|max:20',
            'seller_name' => 'nullable|string|max:100',
            'image'       => 'nullable|image|max:2048',
        ]);

        // Handle image removal
        if ($request->boolean('remove_image') && $carUsed->main_image) {
            Storage::disk('public')->delete($carUsed->main_image);
            $data['main_image'] = null;
        }

        // Handle new image upload
        if ($request->hasFile('image')) {
            if ($carUsed->main_image) {
                Storage::disk('public')->delete($carUsed->main_image);
            }
            $data['main_image'] = $request->file('image')->store('occasions', 'public');
        }
        unset($data['image']);

        // Re-submit for approval if previously rejected
        if ($carUsed->status === 'rejected') {
            $data['status'] = 'pending';
        }

        $carUsed->update($data);

        return redirect()->route('occasions.show', $carUsed)
            ->with('success', 'Annonce mise à jour avec succès.');
    }

    public function destroy(CarUsed $carUsed)
    {
        abort_unless(Auth::id() === $carUsed->user_id || Auth::user()->isAdmin(), 403);

        if ($carUsed->main_image) {
            Storage::disk('public')->delete($carUsed->main_image);
        }
        $carUsed->delete();

        return redirect()->route('occasions.index')
            ->with('success', 'Annonce supprimée.');
    }
}
