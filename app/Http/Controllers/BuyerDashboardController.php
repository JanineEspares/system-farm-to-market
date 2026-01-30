<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\ProductListing;

class BuyerDashboardController extends Controller
{
    public function index()
    {
        $buyer = auth()->user()->buyerProfile;
        
        $stats = [
            'total_orders' => Order::where('buyer_id', $buyer->buyer_id)->count(),
            'available_products' => ProductListing::where('status', 'active')->count(),
        ];
        
        return view('buyer.dashboard', compact('stats'));
    }
}
