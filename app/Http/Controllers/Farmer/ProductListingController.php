<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\FruitBatch;
use App\Models\ProductListing;
use Illuminate\Http\Request;

class ProductListingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $farmer = auth()->user()->farmerProfile;
        
        $listings = ProductListing::whereHas('fruitBatch.farm', function($query) use ($farmer) {
            $query->where('farmer_id', $farmer->farmer_id);
        })
        ->with(['fruitBatch.fruitType', 'fruitBatch.farm'])
        ->orderBy('listed_at', 'desc')
        ->get();
        
        return view('farmer.listings.index', compact('listings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $farmer = auth()->user()->farmerProfile;
        
        // Check if batch_id is provided (from batch detail page)
        $selectedBatchId = $request->get('batch_id');
        
        // Get batches that are NOT already listed
        $availableBatches = FruitBatch::whereHas('farm', function($query) use ($farmer) {
            $query->where('farmer_id', $farmer->farmer_id);
        })
        ->whereDoesntHave('productListing')
        ->where('status', '!=', 'sold_out')
        ->with(['fruitType', 'farm', 'images'])
        ->get();
        
        // If batch_id provided, verify it's available
        if ($selectedBatchId) {
            $selectedBatch = $availableBatches->firstWhere('batch_id', $selectedBatchId);
            if (!$selectedBatch) {
                return redirect()->route('farmer.listings.create')
                    ->withErrors(['batch_id' => 'This batch is already listed or not available.']);
            }
        }
        
        return view('farmer.listings.create', compact('availableBatches', 'selectedBatchId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|exists:fruit_batches,batch_id|unique:product_listings,batch_id',
            'price_per_kg' => 'required|numeric|min:0.01',
        ]);

        $farmer = auth()->user()->farmerProfile;
        $batch = FruitBatch::findOrFail($request->batch_id);

        // Verify ownership
        if ($batch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }

        // Get available quantity from inventory
        $inventory = $batch->inventoryRecord;
        if (!$inventory || $inventory->quantity_available <= 0) {
            return back()->withErrors(['batch_id' => 'This batch has no available quantity.']);
        }

        // Create listing
        ProductListing::create([
            'batch_id' => $request->batch_id,
            'price_per_kg' => $request->price_per_kg,
            'available_quantity' => $inventory->quantity_available,
            'status' => 'active',
        ]);

        // Update batch status
        $batch->update(['status' => 'available']);

        return redirect()->route('farmer.listings.index')
            ->with('success', 'Product listed successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $listing = ProductListing::with(['fruitBatch.fruitType', 'fruitBatch.farm', 'fruitBatch.images'])
                                 ->findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($listing->fruitBatch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('farmer.listings.show', compact('listing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $listing = ProductListing::findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($listing->fruitBatch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('farmer.listings.edit', compact('listing'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $listing = ProductListing::findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($listing->fruitBatch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'price_per_kg' => 'required|numeric|min:0.01',
            'status' => 'required|in:active,paused,sold_out',
        ]);

        $listing->update([
            'price_per_kg' => $request->price_per_kg,
            'status' => $request->status,
        ]);

        return redirect()->route('farmer.listings.index')
            ->with('success', 'Listing updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $listing = ProductListing::findOrFail($id);
        
        // Check ownership
        $farmer = auth()->user()->farmerProfile;
        
        if ($listing->fruitBatch->farm->farmer_id !== $farmer->farmer_id) {
            abort(403, 'Unauthorized action.');
        }
        
        // Update batch status back to available
        $listing->fruitBatch->update(['status' => 'available']);
        
        $listing->delete();

        return redirect()->route('farmer.listings.index')
            ->with('success', 'Listing removed successfully!');
    }
}