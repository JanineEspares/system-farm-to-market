@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<!-- Page Header -->
<div class="bg-gradient-to-r from-accent-600 to-accent-700 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold">
            <i class="fas fa-shopping-cart mr-2"></i>
            Checkout
        </h1>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('buyer.orders.store') }}" class="space-y-6">
        @csrf
        
        <input type="hidden" name="product_id" value="{{ $product->product_id }}">
        <input type="hidden" name="quantity" value="{{ $quantity }}">

        <!-- Product Details -->
        <div class="bg-white rounded-xl shadow-soft p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h2>

            <div class="flex items-start gap-4">
                @if($product->fruitBatch->images->count() > 0)
                    <img src="{{ asset('storage/' . $product->fruitBatch->images->first()->image_path) }}" 
                         alt="Product" 
                         class="w-24 h-24 rounded-lg object-cover">
                @endif

                <div class="flex-1">
                    <h3 class="font-bold text-lg">{{ $product->fruitBatch->fruitType->fruit_name }}</h3>
                    <p class="text-sm text-gray-600">From {{ $product->fruitBatch->farm->location }}</p>
                    <div class="mt-2 text-sm">
                        <p><strong>Quantity:</strong> {{ number_format($quantity, 2) }} kg</p>
                        <p><strong>Price:</strong> ₱{{ number_format($product->price_per_kg, 2) }} per kg</p>
                    </div>
                </div>

                <div class="text-right">
                    <p class="text-sm text-gray-500">Total</p>
                    <p class="text-3xl font-bold text-accent-600">₱{{ number_format($subtotal, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Delivery Information -->
        <div class="bg-white rounded-xl shadow-soft p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Delivery Information</h2>

            <div class="space-y-4">
                <div>
                    <label for="delivery_address" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>Delivery Address *
                    </label>
                    <textarea name="delivery_address" 
                              id="delivery_address"
                              rows="3"
                              class="input-modern"
                              placeholder="Enter complete delivery address"
                              required>{{ old('delivery_address') }}</textarea>
                </div>

                <div>
                    <label for="contact_number" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-phone text-gray-400 mr-2"></i>Contact Number *
                    </label>
                    <input type="text" 
                           name="contact_number" 
                           id="contact_number"
                           class="input-modern"
                           placeholder="e.g., 09XX XXX XXXX"
                           value="{{ old('contact_number') }}"
                           required>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-between items-center">
            <a href="{{ route('buyer.products.show', $product->product_id) }}" class="btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Back to Product
            </a>
            <button type="submit" class="btn-accent text-lg">
                <i class="fas fa-check mr-2"></i> Place Order - ₱{{ number_format($subtotal, 2) }}
            </button>
        </div>

    </form>

</div>

@endsection