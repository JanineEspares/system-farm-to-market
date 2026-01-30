<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FruitBatch;
use App\Models\Order;

class FarmerDashboardController extends Controller
{
    public function index()
    {
        $farmer = auth()->user()->farmerProfile;
        
        $stats = [
            'total_batches' => FruitBatch::whereHas('farm', function($query) use ($farmer) {
                $query->where('farmer_id', $farmer->farmer_id);
            })->count(),
            
            'active_listings' => FruitBatch::whereHas('farm', function($query) use ($farmer) {
                $query->where('farmer_id', $farmer->farmer_id);
            })->where('status', 'listed')->count(),
        ];
        
        return view('farmer.dashboard', compact('stats'));
    }
}
