<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Fruit Batch</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Fruit Batch
            </h2>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form method="POST" action="{{ route('farmer.batches.update', $batch->batch_id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Farm Selection -->
                        <div class="mb-4">
                            <label for="farm_id" class="block text-sm font-medium text-gray-700">Select Farm *</label>
                            <select name="farm_id" 
                                    id="farm_id"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">-- Select Farm --</option>
                                @foreach($farms as $farm)
                                    <option value="{{ $farm->farm_id }}" {{ old('farm_id', $batch->farm_id) == $farm->farm_id ? 'selected' : '' }}>
                                        {{ $farm->farm_name ?? 'Farm #' . $farm->farm_id }} - {{ $farm->location }}
                                    </option>
                                @endforeach
                            </select>
                            @error('farm_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fruit Type Selection -->
                        <div class="mb-4">
                            <label for="fruit_type_id" class="block text-sm font-medium text-gray-700">Fruit Type *</label>
                            <select name="fruit_type_id" 
                                    id="fruit_type_id"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">-- Select Fruit Type --</option>
                                @foreach($fruitTypes as $type)
                                    <option value="{{ $type->fruit_type_id }}" {{ old('fruit_type_id', $batch->fruit_type_id) == $type->fruit_type_id ? 'selected' : '' }}>
                                        {{ $type->fruit_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('fruit_type_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Batch Code -->
                        <div class="mb-4">
                            <label for="batch_code" class="block text-sm font-medium text-gray-700">Batch Code</label>
                            <input type="text" 
                                   name="batch_code" 
                                   id="batch_code"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('batch_code', $batch->batch_code) }}">
                            @error('batch_code')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harvest Date -->
                        <div class="mb-4">
                            <label for="harvest_date" class="block text-sm font-medium text-gray-700">Harvest Date *</label>
                            <input type="date" 
                                   name="harvest_date" 
                                   id="harvest_date"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('harvest_date', $batch->harvest_date->format('Y-m-d')) }}"
                                   required>
                            @error('harvest_date')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Quantity -->
                        <div class="mb-4">
                            <label for="quantity_kg" class="block text-sm font-medium text-gray-700">Quantity (kg) *</label>
                            <input type="number" 
                                   name="quantity_kg" 
                                   id="quantity_kg"
                                   step="0.01"
                                   min="0.01"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('quantity_kg', $batch->quantity_kg) }}"
                                   required>
                            @error('quantity_kg')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price per Kg -->
                        <div class="mb-4">
                            <label for="price_per_kg" class="block text-sm font-medium text-gray-700">Price per Kg (₱) *</label>
                            <input type="number" 
                                   name="price_per_kg" 
                                   id="price_per_kg"
                                   step="0.01"
                                   min="0.01"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   value="{{ old('price_per_kg', $batch->price_per_kg) }}"
                                   required>
                            @error('price_per_kg')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Add More Images -->
                        <div class="mb-4">
                            <label for="images" class="block text-sm font-medium text-gray-700">Add More Images (Optional)</label>
                            <input type="file" 
                                   name="images[]" 
                                   id="images"
                                   multiple
                                   accept="image/jpeg,image/png,image/jpg"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('images.*')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">Existing images will be kept. You can delete them from the detail view.</p>
                        </div>

                        <!-- Form Buttons -->
                        <div class="flex justify-end gap-4">
                            <a href="{{ route('farmer.batches.show', $batch->batch_id) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Batch
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </main>

</body>
</html>