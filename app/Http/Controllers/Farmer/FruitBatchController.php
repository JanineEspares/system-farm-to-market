<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\FruitBatch;
use App\Models\Farm;
use App\Models\FruitType;
use App\Models\FruitImage;
use App\Models\InventoryRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FruitBatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $farmer = auth()->user()->farmerProfile;
        
        // Get all batches from farmer's farms
        $batches = FruitBatch::whereHas('farm', function($query) use ($farmer) {
            $query->where('farmer_id', $farmer->farmer_id);
        })
        ->with(['farm', 'fruitType', 'images', 'qualityGrades.gradeType', 'productListing'])
        ->orderBy('created_at', 'desc')
        ->get();
        
        return view('farmer.batches.index', compact('batches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $farmer = auth()->user()->farmerProfile;
        
        // Get farmer's farms
        $farms = Farm::where('farmer_id', $farmer->farmer_id)->get();
        
        // Check if farmer has farms
        if ($farms->count() === 0) {
            return redirect()->route('farmer.farms.create')
                ->with('warning', 'You need to add a farm first before creating batches.')
                ->with('redirect_from', 'batches');
        }
        
        // Get all fruit types
        $fruitTypes = FruitType::all();
        
        return view('farmer.batches.create', compact('farms', 'fruitTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'farm_id' => 'required|exists:farms,farm_id',
            'fruit_type_id' => 'required|exists:fruit_types,fruit_type_id',
            'harvest_date' => 'required|date|before_or_equal:today',
            'quantity_kg' => 'required|numeric|min:0.01|max:999999.99',
            'price_per_kg' => 'required|numeric|min:0.01|max:999999.99', // ← ADDED
            'batch_code' => 'nullable|string|max:50|unique:fruit_batches,batch_code',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // Changed from 'images.*'
        ], [
            'harvest_date.before_or_equal' => 'Harvest date cannot be in the future.',
            'image.required' => 'Please upload a fruit image.',
        ]);

        $farmer = auth()->user()->farmerProfile;
        
        // Verify farm belongs to farmer
        $farm = Farm::where('farm_id', $request->farm_id)
                    ->where('farmer_id', $farmer->farmer_id)
                    ->first();

        if (!$farm) {
            return back()->withErrors(['farm_id' => 'Invalid farm selected.'])->withInput();
        }

        DB::beginTransaction();

        try {
            // Generate batch code if not provided
            $batchCode = $request->batch_code ?? 'BATCH-' . strtoupper(uniqid());

            // ✅ CREATE FRUIT BATCH WITH PRICE_PER_KG
            $batch = FruitBatch::create([
                'farm_id' => $validated['farm_id'],
                'fruit_type_id' => $validated['fruit_type_id'],
                'batch_code' => $batchCode,
                'harvest_date' => $validated['harvest_date'],
                'quantity_kg' => $validated['quantity_kg'],
                'price_per_kg' => $validated['price_per_kg'], // ← CRITICAL LINE
                'status' => 'available', // Changed from 'harvested'
            ]);

            Log::info('Batch created successfully', [
                'batch_id' => $batch->batch_id,
                'batch_code' => $batchCode,
            ]);

            // Create inventory record
            InventoryRecord::create([
                'batch_id' => $batch->batch_id,
                'quantity_available' => $validated['quantity_kg'],
                'source' => 'batch',
            ]);

            // Handle single image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('fruit_images', 'public');
                
                FruitImage::create([
                    'batch_id' => $batch->batch_id,
                    'image_path' => $imagePath,
                    'type' => 'raw',
                ]);

                Log::info('Image uploaded successfully', ['path' => $imagePath]);
            }

            DB::commit();

            return redirect()->route('farmer.batches.index')
                ->with('success', 'Fruit batch added successfully! You can now create a product listing for this batch.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Batch creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()
                ->withErrors(['error' => 'Failed to create batch: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $batch = FruitBatch::with([
            'farm',
            'fruitType',
            'images',
            'qualityGrades.gradeType',
            'inventoryRecord',
            'productListing'
        ])->findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($batch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('farmer.batches.show', compact('batch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $batch = FruitBatch::findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($batch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        $farms = Farm::where('farmer_id', $farmer->farmer_id)->get();
        $fruitTypes = FruitType::all();
        
        return view('farmer.batches.edit', compact('batch', 'farms', 'fruitTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $batch = FruitBatch::findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($batch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        $validated = $request->validate([
            'farm_id' => 'required|exists:farms,farm_id',
            'fruit_type_id' => 'required|exists:fruit_types,fruit_type_id',
            'harvest_date' => 'required|date|before_or_equal:today',
            'quantity_kg' => 'required|numeric|min:0.01|max:999999.99',
            'price_per_kg' => 'required|numeric|min:0.01|max:999999.99', // ← ADDED
            'batch_code' => 'nullable|string|max:50|unique:fruit_batches,batch_code,' . $id . ',batch_id',
        ]);

        // Verify farm belongs to farmer
        $farm = Farm::where('farm_id', $request->farm_id)
                    ->where('farmer_id', $farmer->farmer_id)
                    ->firstOrFail();

        $batch->update([
            'farm_id' => $validated['farm_id'],
            'fruit_type_id' => $validated['fruit_type_id'],
            'harvest_date' => $validated['harvest_date'],
            'quantity_kg' => $validated['quantity_kg'],
            'price_per_kg' => $validated['price_per_kg'], // ← ADDED
            'batch_code' => $request->batch_code ?? $batch->batch_code,
        ]);

        return redirect()->route('farmer.batches.index')
            ->with('success', 'Fruit batch updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $batch = FruitBatch::findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($batch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        // Check if batch has a listing
        if ($batch->productListing) {
            return back()->withErrors([
                'error' => 'Cannot delete batch with an active listing. Please remove the listing first.'
            ]);
        }
        
        // Delete associated images from storage
        foreach ($batch->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        $batch->delete();

        return redirect()->route('farmer.batches.index')
            ->with('success', 'Fruit batch deleted successfully!');
    }

    /**
     * Delete a specific image
     */
    public function deleteImage(string $imageId)
    {
        $image = FruitImage::findOrFail($imageId);
        $batch = $image->fruitBatch;
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($batch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        // Delete from storage
        Storage::disk('public')->delete($image->image_path);
        
        // Delete from database
        $image->delete();

        return redirect()->back()->with('success', 'Image deleted successfully!');
    }
}