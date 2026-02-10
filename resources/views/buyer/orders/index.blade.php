@extends('layouts.app')

@section('title', 'My Orders')

@section('content')

<!-- Page Header -->
<div class="bg-gradient-to-r from-purple-600 to-purple-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-receipt mr-2"></i>
                    My Orders
                </h1>
                <p class="text-purple-100">Track and manage your purchases</p>
            </div>
            <a href="{{ route('buyer.products.index') }}" class="bg-white text-purple-600 hover:bg-purple-50 font-semibold py-3 px-6 rounded-lg transition">
                <i class="fas fa-shopping-basket mr-2"></i> Continue Shopping
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($orders->count() > 0)
        <div class="space-y-4">
            
            @foreach($orders as $order)
                @php
                    $latestStatus = $order->statuses()->latest('updated_at')->first();
                    $statusColor = match($latestStatus?->status) {
                        'Pending' => 'yellow',
                        'Confirmed' => 'blue',
                        'Processing' => 'indigo',
                        'Shipped' => 'purple',
                        'Delivered' => 'green',
                        'Cancelled' => 'red',
                        default => 'gray'
                    };
                @endphp

                <div class="bg-white rounded-xl shadow-soft overflow-hidden hover:shadow-lg transition card-hover">
                    <div class="p-6">
                        
                        <!-- Order Header -->
                        <div class="flex flex-wrap items-center justify-between mb-4 gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">
                                    Order #{{ str_pad($order->order_id, 6, '0', STR_PAD_LEFT) }}
                                </h3>
                                <p class="text-sm text-gray-500">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    {{ $order->created_at->format('M d, Y - h:i A') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="badge badge-{{ $statusColor == 'yellow' ? 'warning' : ($statusColor == 'green' ? 'success' : ($statusColor == 'red' ? 'danger' : 'info')) }}">
                                    {{ $latestStatus?->status ?? 'Unknown' }}
                                </span>
                                <span class="text-2xl font-bold text-gray-800">
                                    ₱{{ number_format($order->total_amount, 2) }}
                                </span>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="border-t pt-4 mb-4">
                            @foreach($order->orderItems as $item)
                                <div class="flex items-center gap-4 mb-3">
                                    @if($item->product->fruitBatch->images->count() > 0)
                                        <img src="{{ asset('storage/' . $item->product->fruitBatch->images->first()->image_path) }}" 
                                             alt="Product" 
                                             class="w-16 h-16 rounded-lg object-cover">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-2xl">
                                            🍎
                                        </div>
                                    @endif

                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800">{{ $item->product->fruitBatch->fruitType->fruit_name }}</p>
                                        <p class="text-sm text-gray-600">
                                            {{ number_format($item->quantity, 2) }} kg × ₱{{ number_format($item->price_per_kg, 2) }}
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="font-bold text-gray-800">₱{{ number_format($item->quantity * $item->price_per_kg, 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('buyer.orders.show', $order->order_id) }}" class="btn-secondary text-sm py-2">
                                <i class="fas fa-eye mr-1"></i> View Details
                            </a>

                            @if($latestStatus?->status === 'Pending')
                                <form action="{{ route('buyer.orders.cancel', $order->order_id) }}" 
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to cancel this order?')">
                                    @csrf
                                    <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 font-semibold py-2 px-4 rounded-lg transition text-sm">
                                        <i class="fas fa-times mr-1"></i> Cancel Order
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-soft p-12 text-center">
            <div class="text-6xl mb-4 opacity-50">📦</div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">No Orders Yet</h3>
            <p class="text-gray-600 mb-6">Start shopping and your orders will appear here</p>
            <a href="{{ route('buyer.products.index') }}" class="btn-accent inline-flex items-center">
                <i class="fas fa-shopping-basket mr-2"></i> Browse Products
            </a>
        </div>
    @endif

</div>

@endsection