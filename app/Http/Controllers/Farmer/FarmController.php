<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Farm;
use Illuminate\Http\Request;

class FarmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $farmer = auth()->user()->farmerProfile;
        $farms = Farm::where('farmer_id', $farmer->farmer_id)->get();
        
        return view('farmer.farms.index', compact('farms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('farmer.farms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'farm_name' => 'nullable|string|max:100',
            'location' => 'required|string|max:255',
        ]);

        $farmer = auth()->user()->farmerProfile;

        Farm::create([
            'farmer_id' => $farmer->farmer_id,
            'farm_name' => $request->farm_name,
            'location' => $request->location,
        ]);

        return redirect()->route('farmer.farms.index')
            ->with('success', 'Farm added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Find the farm
        $farm = Farm::findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('farmer.farms.edit', compact('farm'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Find the farm
        $farm = Farm::findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'farm_name' => 'nullable|string|max:100',
            'location' => 'required|string|max:255',
        ]);

        $farm->update($request->only(['farm_name', 'location']));

        return redirect()->route('farmer.farms.index')
            ->with('success', 'Farm updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Find the farm
        $farm = Farm::findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        $farm->delete();

        return redirect()->route('farmer.farms.index')
            ->with('success', 'Farm deleted successfully!');
    }
}