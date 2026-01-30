<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Farm</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-2xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Farm
            </h2>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form method="POST" action="{{ route('farmer.farms.update', $farm->farm_id) }}">
                        @csrf
                        @method('PUT')

                        <!-- Farm Name (Optional) -->
                        <div class="mb-4">
                            <label for="farm_name" class="block text-sm font-medium text-gray-700">Farm Name (Optional)</label>
                            <input type="text" name="farm_name" id="farm_name" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border" 
                                   value="{{ old('farm_name', $farm->farm_name) }}">
                            @error('farm_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Location (Required) -->
                        <div class="mb-4">
                            <label for="location" class="block text-sm font-medium text-gray-700">Location *</label>
                            <input type="text" name="location" id="location" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border" 
                                   value="{{ old('location', $farm->location) }}" required>
                            @error('location')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Form Buttons -->
                        <div class="flex justify-end gap-4">
                            <a href="{{ route('farmer.farms.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Farm
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </main>

</body>
</html>