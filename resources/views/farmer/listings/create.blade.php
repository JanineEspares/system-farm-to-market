<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Product for Sale</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <header class="bg-white shadow">
        <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                List Product for Sale
            </h2>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if($availableBatches->count() > 0)
                        <form method="POST" action="{{ route('farmer.listings.store') }}">
                            @csrf

                            <!-- Select Batch -->
                            <div class="mb-4">
                                <label for="batch_id" class="block text-sm font-medium text-gray-700 mb-2">Select Batch to List *</label>
                                
                                <div class="space-y-3">
                                   @foreach($availableBatches as $batch)
                                        <div class="border rounded-lg p-4 hover:border-blue-500 cursor-pointer {{ (old('batch_id', $selectedBatchId ?? null) == $batch->batch_id) ? 'border-blue-500 bg-blue-50' : '' }}">
                                            <label class="flex items-start cursor-pointer">
                                                <input type="radio" 
                                                    name="batch_id" 
                                                    value="{{ $batch->batch_id }}"
                                                    class="mt-1 mr-3"
                                                    {{ (old('batch_id', $selectedBatchId ?? null) == $batch->batch_id) ? 'checked' : '' }}
                                                    required>
                                
                                                <div class="flex-1">
                                                    <div class="flex items-center gap-3 mb-2">
                                                        @if($batch->images->count() > 0)
                                                            <img src="{{ asset('storage/' . $batch->images->first()->image_path) }}" 
                                                                 alt="Batch" 
                                                                 class="w-16 h-16 rounded object-cover">
                                                        @endif
                                                        <div>
                                                            <p class="font-semibold text-lg">{{ $batch->fruitType->fruit_name }}</p>
                                                            <p class="text-sm text-gray-600">{{ $batch->batch_code }}</p>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="grid grid-cols-3 gap-2 text-sm">
                                                        <div>
                                                            <span class="text-gray-600">Farm:</span>
                                                            <p class="font-medium">{{ $batch->farm->farm_name ?? 'N/A' }}</p>
                                                        </div>
                                                        <div>
                                                            <span class="text-gray-600">Harvest Date:</span>
                                                            <p class="font-medium">{{ $batch->harvest_date->format('M d, Y') }}</p>
                                                        </div>
                                                        <div>
                                                            <span class="text-gray-600">Available:</span>
                                                            <p class="font-medium text-green-600">
                                                                {{ number_format($batch->inventoryRecord->quantity_available ?? 0, 2) }} kg
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                @error('batch_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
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
                                       value="{{ old('price_per_kg') }}"
                                       placeholder="e.g., 50.00"
                                       required>
                                @error('price_per_kg')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Form Buttons -->
                            <div class="flex justify-end gap-4">
                                <a href="{{ route('farmer.listings.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Cancel
                                </a>
                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    List Product
                                </button>
                            </div>

                        </form>
                    @else
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">📦</div>
                            <p class="text-gray-500 text-lg">No batches available to list.</p>
                            <p class="text-gray-400 mt-2 mb-4">You need to add fruit batches first before listing them for sale.</p>
                            <a href="{{ route('farmer.batches.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Add Fruit Batch
                            </a>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </main>

</body>
</html>