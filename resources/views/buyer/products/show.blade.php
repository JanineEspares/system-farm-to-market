<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->fruitBatch->fruitType->fruit_name }} - Product Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <header class="bg-white shadow">
        <div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('buyer.products.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Products</a>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        <!-- Left: Images -->
                        <div>
                            @if($product->fruitBatch->images->count() > 0)
                                <div class="mb-4">
                                    <img id="mainImage" 
                                         src="{{ asset('storage/' . $product->fruitBatch->images->first()->image_path) }}" 
                                         alt="Product" 
                                         class="w-full h-80 object-cover rounded-lg border">
                                </div>

                                @if($product->fruitBatch->images->count() > 1)
                                    <div class="grid grid-cols-4 gap-2">
                                        @foreach($product->fruitBatch->images as $image)
                                            <img src="{{ asset('storage/' . $image->image_path) }}" 
                                                 alt="Thumbnail" 
                                                 class="w-full h-20 object-cover rounded cursor-pointer border hover:border-blue-500"
                                                 onclick="document.getElementById('mainImage').src='{{ asset('storage/' . $image->image_path) }}'">
                                        @endforeach
                                    </div>
                                @endif
                            @else
                                <div class="w-full h-80 bg-gray-200 flex items-center justify-center rounded-lg">
                                    <span class="text-gray-400 text-6xl">🍎</span>
                                </div>
                            @endif
                        </div>

                        <!-- Right: Product Info -->
                        <div>
                            <h1 class="text-3xl font-bold mb-2">{{ $product->fruitBatch->fruitType->fruit_name }}</h1>
                            
                            <!-- Quality Grade -->
                            @if($product->fruitBatch->qualityGrades->count() > 0)
                                <div class="mb-4">
                                    @foreach($product->fruitBatch->qualityGrades as $grade)
                                        <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded">
                                            Grade {{ $grade->gradeType->grade_label }}
                                        </span>
                                        <p class="text-xs text-gray-600 mt-1">{{ $grade->gradeType->description }}</p>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Price -->
                            <div class="mb-6">
                                <p class="text-4xl font-bold text-green-600">₱{{ number_format($product->price_per_kg, 2) }}</p>
                                <p class="text-gray-600">per kilogram</p>
                            </div>

                            <!-- Product Details -->
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between border-b pb-2">
                                    <span class="text-gray-600">Batch Code:</span>
                                    <span class="font-medium">{{ $product->fruitBatch->batch_code }}</span>
                                </div>
                                <div class="flex justify-between border-b pb-2">
                                    <span class="text-gray-600">Available Quantity:</span>
                                    <span class="font-medium text-green-600">{{ number_format($product->available_quantity, 2) }} kg</span>
                                </div>
                                <div class="flex justify-between border-b pb-2">
                                    <span class="text-gray-600">Harvest Date:</span>
                                    <span class="font-medium">{{ $product->fruitBatch->harvest_date->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between border-b pb-2">
                                    <span class="text-gray-600">Farm Location:</span>
                                    <span class="font-medium">{{ $product->fruitBatch->farm->location }}</span>
                                </div>
                            </div>

                            <!-- Order Form -->
                            <form method="POST" action="{{ route('buyer.orders.checkout') }}" class="bg-gray-50 p-4 rounded-lg">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->product_id }}">

                                <div class="mb-4">
                                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                        Quantity (kg) *
                                    </label>
                                    <input type="number" 
                                           name="quantity" 
                                           id="quantity"
                                           step="0.01"
                                           min="0.01"
                                           max="{{ $product->available_quantity }}"
                                           value="1.00"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md"
                                           required
                                           oninput="calculateTotal()">
                                    @error('quantity')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Total Price Preview -->
                                <div class="mb-4 p-3 bg-white rounded border">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-700 font-medium">Estimated Total:</span>
                                        <span id="totalPrice" class="text-2xl font-bold text-green-600">₱{{ number_format($product->price_per_kg, 2) }}</span>
                                    </div>
                                </div>

                                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-700 text-white font-bold py-3 rounded-lg text-lg">
                                    Proceed to Checkout
                                </button>
                            </form>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </main>

    <script>
        const pricePerKg = {{ $product->price_per_kg }};
        
        function calculateTotal() {
            const quantity = parseFloat(document.getElementById('quantity').value) || 0;
            const total = quantity * pricePerKg;
            document.getElementById('totalPrice').textContent = '₱' + total.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }
    </script>

</body>
</html>