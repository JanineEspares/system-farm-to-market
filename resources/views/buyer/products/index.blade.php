<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('buyer.dashboard') }}" class="text-blue-600 hover:text-blue-800">← Back to Dashboard</a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Browse Products
                </h2>
            </div>
            <a href="{{ route('buyer.orders.index') }}" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                My Orders
            </a>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <form method="GET" action="{{ route('buyer.products.index') }}" class="flex flex-wrap gap-4">
                    
                    <!-- Search -->
                    <div class="flex-1 min-w-[200px]">
                        <input type="text" 
                               name="search" 
                               placeholder="Search fruits..." 
                               value="{{ request('search') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>

                    <!-- Fruit Type Filter -->
                    <div class="min-w-[150px]">
                        <select name="fruit_type" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                            <option value="">All Fruits</option>
                            @foreach($fruitTypes as $type)
                                <option value="{{ $type->fruit_type_id }}" {{ request('fruit_type') == $type->fruit_type_id ? 'selected' : '' }}>
                                    {{ $type->fruit_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="min-w-[150px]">
                        <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                        Filter
                    </button>
                    <a href="{{ route('buyer.products.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded">
                        Reset
                    </a>
                </form>
            </div>

            <!-- Products Grid -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if($products->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                            @foreach($products as $listing)
    @php
        $batch = $listing->fruitBatch;
    @endphp
    
    <div class="border rounded-lg overflow-hidden shadow hover:shadow-xl transition card-hover">
        
        <!-- Product Image -->
        <a href="{{ route('buyer.products.show', $listing->product_id) }}">
            <div class="h-48 bg-gray-200 flex items-center justify-center">
                @if($batch->images->count() > 0)
                            <img src="{{ asset('storage/' . $batch->images->first()->image_path) }}" 
                                alt="{{ $batch->fruitType->fruit_name }}" 
                                class="w-full h-full object-cover">
                        @else
                            <span class="text-gray-400 text-5xl">🍎</span>
                        @endif
                    </div>
                </a>

                <!-- Product Info -->
                <div class="p-4">
                    <h3 class="font-bold text-lg mb-1">{{ $batch->fruitType->fruit_name }}</h3>
                    
                    <!-- Quality Grade Badge -->
                    @if($batch->qualityGrades->count() > 0)
                        <div class="mb-2">
                            <span class="badge badge-{{ $batch->qualityGrades->first()->gradeType->grade_label === 'A' ? 'success' : ($batch->qualityGrades->first()->gradeType->grade_label === 'B' ? 'info' : 'warning') }}">
                                Grade {{ $batch->qualityGrades->first()->gradeType->grade_label }}
                            </span>
                        </div>
                    @else
                        <div class="mb-2">
                            <span class="badge bg-gray-100 text-gray-600 border border-gray-300">
                                <i class="fas fa-hourglass-half text-xs mr-1"></i> Grading Soon
                            </span>
                        </div>
                    @endif

                    <p class="text-sm text-gray-600 mb-2">
                        <i class="fas fa-map-marker-alt mr-1"></i>{{ $batch->farm->location }}
                    </p>

                    <div class="flex justify-between items-center mb-3">
                        <div>
                            <p class="text-2xl font-bold text-green-600">₱{{ number_format($listing->price_per_kg, 2) }}</p>
                            <p class="text-xs text-gray-500">per kg</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Available</p>
                            <p class="font-semibold">{{ number_format($listing->available_quantity, 2) }} kg</p>
                        </div>
                    </div>

                    <a href="{{ route('buyer.products.show', $listing->product_id) }}" 
                    class="block w-full bg-orange-500 hover:bg-orange-700 text-white text-center py-2 rounded font-semibold">
                        View Details
                    </a>
                </div>
            </div>
        @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">🔍</div>
                            <p class="text-gray-500 text-lg">No products found.</p>
                            <p class="text-gray-400 mt-2">Try adjusting your filters or check back later.</p>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </main>

</body>
</html>