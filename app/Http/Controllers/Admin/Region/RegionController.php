<?php

namespace App\Http\Controllers\Admin\Region;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Region;

class RegionController extends Controller
{
    // Show all regions
    public function index()
    {
        $regions = Region::latest()->get();
        return view('admin.regions.all_regions', compact('regions'));
    }

    // Show add form
    public function create()
    {
        return view('admin.regions.add_region');
    }

    // Store a new region
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->only('name', 'description', 'status');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('regions', 'public');
            $data['image'] = $path; // sirf regions/filename.jpg
        }


        Region::create($data);

        return redirect()->route('regions.index')->with('success', 'Region added successfully.');
    }


    public function edit(Region $region)
    {
        return view('admin.regions.edit_region', compact('region'));
    }

    // Update an existing region
    public function update(Request $request, Region $region)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->only('name', 'description', 'status');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('regions', 'public');
            $data['image'] = $path; // ✅ sirf relative path save hoga (regions/xyz.jpg)
        }

        $region->update($data);

        return redirect()->route('regions.index')->with('success', 'Region updated successfully.');
    }

    // Delete region
    public function destroy(Region $region)
    {
        $region->delete();
        return redirect()->route('regions.index')->with('success', 'Region deleted successfully.');
    }
}
