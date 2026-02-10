<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product Listing</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <header class="bg-white shadow">
        <div class="max-w-2xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Product Listing
            </h2>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form method="POST" action="{{ route('farmer.listings.update', $listing->product_id) }}">
                        @csrf
                        @method('PUT')

                        <!-- Product Info (Read-only) -->
                        <div class="mb-6 p-4 bg-gray-50 rounded">
                            <p class="text-sm text-gray-600 mb-2">Product:</p>
                            <div class="flex items-center gap-3">
                                @if($listing->fruitBatch->images->count() > 0)
                                    <img src="{{ asset('storage/' . $listing->fruitBatch->images->first()->image_path) }}" 
                                         alt="Product" 
                                         class="w-16 h-16 rounded object-cover">
                                @endif
                                <div>
                                    <p class="font-semibold text-lg">{{ $listing->fruitBatch->fruitType->fruit_name }}</p>
                                    <p class="text-sm text-gray-600">{{ $listing->fruitBatch->batch_code }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Price Per Kg -->
                        <div class="mb-4">
                            <label for="price_per_kg" class="block text-sm font-medium text-gray-700">Price per Kilogram (₱) *</label>
                            <input type="number" 
                                   name="price_per_kg" 
                                   id="price_per_kg"
                                   step="0.01"
                                   min="0.01"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('price_per_kg', $listing->price_per_kg) }}"
                                   required>
                            @error('price_per_kg')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                            <select name="status" 
                                    id="status"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="active" {{ old('status', $listing->status) == 'active' ? 'selected' : '' }}>Active (Visible to buyers)</option>
                                <option value="paused" {{ old('status', $listing->status) == 'paused' ? 'selected' : '' }}>Paused (Hidden from buyers)</option>
                                <option value="sold_out" {{ old('status', $listing->status) == 'sold_out' ? 'selected' : '' }}>Sold Out</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Available Quantity (Read-only info) -->
                        <div class="mb-4 p-3 bg-blue-50 rounded">
                            <p class="text-sm text-gray-600">Available Quantity:</p>
                            <p class="text-lg font-semibold text-blue-600">{{ number_format($listing->available_quantity, 2) }} kg</p>
                            <p class="text-xs text-gray-500 mt-1">This updates automatically when orders are placed.</p>
                        </div>

                        <!-- Form Buttons -->
                        <div class="flex justify-end gap-4">
                            <a href="{{ route('farmer.listings.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Listing
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </main>

</body>
</html>