<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\ProductListing;
use App\Models\InventoryRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display buyer's orders
     */
    public function index()
    {
        $buyer = auth()->user()->buyerProfile;

        $orders = Order::where('buyer_id', $buyer->buyer_id)
                      ->with(['orderItems.product.fruitBatch.fruitType', 'statuses'])
                      ->orderBy('created_at', 'desc')
                      ->get();

        return view('buyer.orders.index', compact('orders'));
    }

    /**
     * Show order details
     */
    public function show(string $id)
    {
        $buyer = auth()->user()->buyerProfile;

        $order = Order::where('buyer_id', $buyer->buyer_id)
                     ->with([
                         'orderItems.product.fruitBatch.fruitType',
                         'orderItems.product.fruitBatch.farm.farmer',
                         'orderItems.product.fruitBatch.images',
                         'statuses'
                     ])
                     ->findOrFail($id);

        return view('buyer.orders.show', compact('order'));
    }

    /**
     * Show checkout page
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:product_listings,product_id',
            'quantity' => 'required|numeric|min:0.01',
        ]);

        $product = ProductListing::where('status', 'active')
                                 ->where('available_quantity', '>', 0)
                                 ->with(['fruitBatch.fruitType', 'fruitBatch.farm', 'fruitBatch.images'])
                                 ->findOrFail($request->product_id);

        // Check if quantity is available
        if ($request->quantity > $product->available_quantity) {
            return back()->withErrors(['quantity' => 'Requested quantity exceeds available stock.']);
        }

        $quantity = $request->quantity;
        $subtotal = $quantity * $product->price_per_kg;

        return view('buyer.orders.checkout', compact('product', 'quantity', 'subtotal'));
    }

    /**
     * Place order
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:product_listings,product_id',
            'quantity' => 'required|numeric|min:0.01',
            'delivery_address' => 'required|string|max:500',
            'contact_number' => 'required|string|max:20',
        ]);

        $buyer = auth()->user()->buyerProfile;
        $product = ProductListing::findOrFail($request->product_id);

        // Check availability
        if ($request->quantity > $product->available_quantity) {
            return back()->withErrors(['quantity' => 'Requested quantity exceeds available stock.']);
        }

        DB::beginTransaction();

        try {
            // Calculate total
            $totalAmount = $request->quantity * $product->price_per_kg;

            // Create order
            $order = Order::create([
                'buyer_id' => $buyer->buyer_id,
                'total_amount' => $totalAmount,
            ]);

            // Create order item
            OrderItem::create([
                'order_id' => $order->order_id,
                'product_id' => $product->product_id,
                'quantity' => $request->quantity,
                'price_per_kg' => $product->price_per_kg,
            ]);

            // Update product availability
            $newQuantity = $product->available_quantity - $request->quantity;
            $product->update([
                'available_quantity' => $newQuantity,
                'status' => $newQuantity <= 0 ? 'sold_out' : 'active',
            ]);

            // Update inventory
            $inventory = InventoryRecord::where('batch_id', $product->batch_id)->first();
            if ($inventory) {
                $inventory->update([
                    'quantity_available' => $inventory->quantity_available - $request->quantity,
                ]);
            }

            // Update batch status if sold out
            if ($newQuantity <= 0) {
                $product->fruitBatch->update(['status' => 'sold_out']);
            }

            // Create initial order status
            OrderStatus::create([
                'order_id' => $order->order_id,
                'status' => 'Pending',
            ]);

            DB::commit();

            return redirect()->route('buyer.orders.show', $order->order_id)
                           ->with('success', 'Order placed successfully! Waiting for farmer confirmation.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Order creation failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to place order. Please try again.']);
        }
    }

    /**
     * Cancel order (only if pending)
     */
    public function cancel(string $id)
    {
        $buyer = auth()->user()->buyerProfile;

        $order = Order::where('buyer_id', $buyer->buyer_id)->findOrFail($id);

        // Check if order can be cancelled
        $currentStatus = $order->statuses()->latest('updated_at')->first();
        if ($currentStatus && $currentStatus->status !== 'Pending') {
            return back()->withErrors(['error' => 'Cannot cancel order. It has already been processed.']);
        }

        DB::beginTransaction();

        try {
            // Restore inventory
            foreach ($order->orderItems as $item) {
                $product = $item->product;
                $product->update([
                    'available_quantity' => $product->available_quantity + $item->quantity,
                    'status' => 'active',
                ]);

                $inventory = InventoryRecord::where('batch_id', $product->batch_id)->first();
                if ($inventory) {
                    $inventory->update([
                        'quantity_available' => $inventory->quantity_available + $item->quantity,
                    ]);
                }
            }

            // Update order status
            OrderStatus::create([
                'order_id' => $order->order_id,
                'status' => 'Cancelled',
            ]);

            DB::commit();

            return redirect()->route('buyer.orders.index')
                           ->with('success', 'Order cancelled successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to cancel order.']);
        }
    }
}