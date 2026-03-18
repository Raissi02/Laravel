<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::withCount('carsNew')->orderBy('name')->get();
        return view('admin.brands.index', compact('brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100|unique:brands',
            'country' => 'required|string|max:100',
            'color'   => 'required|string|max:7',
            'logo'    => 'nullable|image|max:1024',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        }

        Brand::create($data);

        return back()->with('success', 'Marque ajoutée.');
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100|unique:brands,name,' . $brand->id,
            'country' => 'required|string|max:100',
            'color'   => 'required|string|max:7',
            'logo'    => 'nullable|image|max:1024',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        }

        $brand->update($data);

        return back()->with('success', 'Marque mise à jour.');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return back()->with('success', 'Marque supprimée.');
    }
}
