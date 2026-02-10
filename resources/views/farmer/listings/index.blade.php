<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Product Listings</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('farmer.dashboard') }}" class="text-blue-600 hover:text-blue-800">← Back to Dashboard</a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    My Product Listings
                </h2>
            </div>
            <a href="{{ route('farmer.listings.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                + List Product for Sale
            </a>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if($listings->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batch Code</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price/kg</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Available</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Listed Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($listings as $listing)
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                @if($listing->fruitBatch->images->count() > 0)
                                                    <img src="{{ asset('storage/' . $listing->fruitBatch->images->first()->image_path) }}" 
                                                         alt="Product" 
                                                         class="w-12 h-12 rounded object-cover mr-3">
                                                @endif
                                                <span class="font-medium">{{ $listing->fruitBatch->fruitType->fruit_name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm">{{ $listing->fruitBatch->batch_code }}</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-green-600">₱{{ number_format($listing->price_per_kg, 2) }}</td>
                                        <td class="px-6 py-4 text-sm">{{ number_format($listing->available_quantity, 2) }} kg</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 rounded text-xs font-semibold
                                                @if($listing->status === 'active') bg-green-100 text-green-800
                                                @elseif($listing->status === 'paused') bg-yellow-100 text-yellow-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst($listing->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($listing->listed_at)->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 text-sm space-x-2">
                                            <a href="{{ route('farmer.listings.edit', $listing->product_id) }}" 
                                               class="text-blue-600 hover:text-blue-900">Edit</a>
                                            <form action="{{ route('farmer.listings.destroy', $listing->product_id) }}" 
                                                  method="POST" 
                                                  class="inline"
                                                  onsubmit="return confirm('Remove this listing?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">🛒</div>
                            <p class="text-gray-500 text-lg">No products listed yet.</p>
                            <p class="text-gray-400 mt-2">List your harvested batches to start selling!</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </main>

</body>
</html>