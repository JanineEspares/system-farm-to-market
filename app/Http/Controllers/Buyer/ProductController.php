<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\ProductListing;
use App\Models\FruitType;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductListing::where('status', 'active')
                               ->where('available_quantity', '>', 0)
                               ->with(['fruitBatch.fruitType', 'fruitBatch.farm', 'fruitBatch.images', 'fruitBatch.qualityGrades.gradeType']);

        // Filter by fruit type
        if ($request->has('fruit_type') && $request->fruit_type != '') {
            $query->whereHas('fruitBatch', function($q) use ($request) {
                $q->where('fruit_type_id', $request->fruit_type);
            });
        }

        // Search by keyword
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('fruitBatch', function($q) use ($search) {
                $q->whereHas('fruitType', function($qq) use ($search) {
                    $qq->where('fruit_name', 'like', "%{$search}%");
                })
                ->orWhere('batch_code', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort', 'newest');
        switch($sortBy) {
            case 'price_low':
                $query->orderBy('price_per_kg', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price_per_kg', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('listed_at', 'desc');
                break;
        }

        $products = $query->paginate(12);
        $fruitTypes = FruitType::all();

        return view('buyer.products.index', compact('products', 'fruitTypes'));
    }

    public function show(string $id)
    {
        $product = ProductListing::where('status', 'active')
                                 ->where('available_quantity', '>', 0)
                                 ->with([
                                     'fruitBatch.fruitType',
                                     'fruitBatch.farm.farmer',
                                     'fruitBatch.images',
                                     'fruitBatch.qualityGrades.gradeType'
                                 ])
                                 ->findOrFail($id);

        return view('buyer.products.show', compact('product'));
    }
}