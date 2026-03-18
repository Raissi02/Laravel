<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CarNew;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $brands = Brand::orderBy('name')->get();
        $query  = CarNew::with('brand');

        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }

        $vehicles = $query->latest()->paginate(12);

        return view('admin.vehicles.index', compact('vehicles', 'brands'));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();
        return view('admin.vehicles.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_id'       => 'required|exists:brands,id',
            'model'          => 'required|string|max:100',
            'year'           => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'fuel_type'      => 'required|in:Essence,Diesel,Hybride,Électrique,GPL',
            'horsepower'     => 'required|integer|min:50',
            'price'          => 'required|numeric|min:1000',
            'description'    => 'nullable|string',
            'consumption'    => 'nullable|numeric',
            'torque'         => 'nullable|integer',
            'transmission'   => 'required|in:Manuelle,Automatique',
            'doors'          => 'nullable|integer',
            'seats'          => 'nullable|integer',
            'trunk_volume'   => 'nullable|integer',
            'color'          => 'nullable|string|max:100',
            'mileage'        => 'nullable|integer',
            'warranty_years' => 'nullable|integer',
            'options'        => 'nullable|array',
            'main_image'     => 'nullable|image|max:2048',
            'gallery.*'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('vehicles', 'public');
        }

        // Remove gallery from $data before creating the model (not a DB column)
        $galleryFiles = $request->file('gallery', []);
        unset($data['gallery']);

        $car = CarNew::create($data);

        foreach ($galleryFiles as $i => $img) {
            if (!$img || !$img->isValid()) continue;
            CarImage::create([
                'car_new_id' => $car->id,
                'path'       => $img->store('vehicles/gallery', 'public'),
                'order'      => $i,
            ]);
        }

        return redirect()->route('admin.vehicles.index')->with('success', 'Véhicule ajouté.');
    }

    public function edit(CarNew $vehicle)
    {
        $brands = Brand::orderBy('name')->get();
        $vehicle->load('brand', 'images');
        return view('admin.vehicles.edit', compact('vehicle', 'brands'));
    }

    public function update(Request $request, CarNew $vehicle)
    {
        $data = $request->validate([
            'brand_id'       => 'required|exists:brands,id',
            'model'          => 'required|string|max:100',
            'year'           => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'fuel_type'      => 'required|in:Essence,Diesel,Hybride,Électrique,GPL',
            'horsepower'     => 'required|integer|min:50',
            'price'          => 'required|numeric|min:1000',
            'description'    => 'nullable|string',
            'consumption'    => 'nullable|numeric',
            'torque'         => 'nullable|integer',
            'transmission'   => 'required|in:Manuelle,Automatique',
            'doors'          => 'nullable|integer',
            'seats'          => 'nullable|integer',
            'trunk_volume'   => 'nullable|integer',
            'color'          => 'nullable|string|max:100',
            'mileage'        => 'nullable|integer',
            'warranty_years' => 'nullable|integer',
            'options'        => 'nullable|array',
            'main_image'     => 'nullable|image|max:2048',
            'gallery.*'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('main_image')) {
            if ($vehicle->main_image) Storage::disk('public')->delete($vehicle->main_image);
            $data['main_image'] = $request->file('main_image')->store('vehicles', 'public');
        }

        // Remove gallery from $data before updating the model (not a DB column)
        $galleryFiles = $request->file('gallery', []);
        unset($data['gallery']);

        $vehicle->update($data);

        // Add new gallery images (up to 2 total across existing + new)
        $existingCount = $vehicle->images()->count();
        foreach ($galleryFiles as $i => $img) {
            if (!$img || !$img->isValid()) continue;
            if ($existingCount + $i >= 2) break;
            CarImage::create([
                'car_new_id' => $vehicle->id,
                'path'       => $img->store('vehicles/gallery', 'public'),
                'order'      => $existingCount + $i,
            ]);
        }

        return redirect()->route('admin.vehicles.index')->with('success', 'Véhicule mis à jour.');
    }

    public function deleteImage(CarImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();
        return back()->with('success', 'Photo supprimée.');
    }

    public function destroy(CarNew $vehicle)
    {
        if ($vehicle->main_image) Storage::disk('public')->delete($vehicle->main_image);
        $vehicle->images->each(fn($img) => Storage::disk('public')->delete($img->path));
        $vehicle->delete();

        return back()->with('success', 'Véhicule supprimé.');
    }

    public function toggle(CarNew $vehicle)
    {
        $vehicle->update(['is_active' => !$vehicle->is_active]);
        $msg = $vehicle->is_active ? 'Véhicule publié.' : 'Véhicule masqué.';
        return back()->with('success', $msg);
    }

    public function indexUsed(Request $request)
    {
        $query = \App\Models\CarUsed::with(['brand', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $listings = $query->paginate(15);
        $pending  = \App\Models\CarUsed::where('status', 'pending')->count();

        return view('admin.occasions.index', compact('listings', 'pending'));
    }

    public function destroyUsed(\App\Models\CarUsed $carUsed)
    {
        if ($carUsed->main_image) {
            Storage::disk('public')->delete($carUsed->main_image);
        }
        $carUsed->delete();

        return back()->with('success', 'Annonce supprimée.');
    }

    // Approve used car listing
    public function approveUsed(\App\Models\CarUsed $carUsed)
    {
        $carUsed->update(['status' => 'approved']);
        return back()->with('success', 'Annonce approuvée.');
    }

    public function rejectUsed(\App\Models\CarUsed $carUsed)
    {
        $carUsed->update(['status' => 'rejected']);
        return back()->with('success', 'Annonce refusée.');
    }
}
