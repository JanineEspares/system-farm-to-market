<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use App\Models\FruitBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FarmerDashboardController extends Controller
{
    public function index()
    {
        $farmer = auth()->user()->farmerProfile;
        
        // Statistics
        $stats = [
            'total_farms' => Farm::where('farmer_id', $farmer->farmer_id)->count(),
            
            'available_batches' => FruitBatch::whereHas('farm', function($query) use ($farmer) {
                $query->where('farmer_id', $farmer->farmer_id);
            })->where('status', 'available')->count(),
            
            'total_kg' => FruitBatch::whereHas('farm', function($query) use ($farmer) {
                $query->where('farmer_id', $farmer->farmer_id);
            })->where('status', 'available')->sum('quantity_kg'),
        ];
        
        // Recent batches with relationships
        $recentBatches = FruitBatch::whereHas('farm', function($query) use ($farmer) {
            $query->where('farmer_id', $farmer->farmer_id);
        })
        ->with(['fruitType', 'farm', 'images', 'qualityGrades.gradeType'])
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
        
        return view('farmer.dashboard', compact('stats', 'recentBatches'));
    }
}