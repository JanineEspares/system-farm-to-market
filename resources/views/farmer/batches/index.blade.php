<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Fruit Batches</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('farmer.dashboard') }}" class="text-blue-600 hover:text-blue-800">← Back to Dashboard</a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    My Fruit Batches
                </h2>
            </div>
            <a href="{{ route('farmer.batches.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                + Add New Batch
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Success message -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if($batches->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($batches as $batch)
                            <div class="border rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                                
                                <!-- Batch Image -->
                                <div class="h-48 bg-gray-200 flex items-center justify-center">
                                    @if($batch->images->count() > 0)
                                        <img src="{{ asset('storage/' . $batch->images->first()->image_path) }}" 
                                             alt="Fruit" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <span class="text-gray-400 text-4xl">🍎</span>
                                    @endif
                                </div>

                                <!-- Batch Info -->
                                <div class="p-4">
                                    <h3 class="font-bold text-lg mb-2">{{ $batch->fruitType->fruit_name }}</h3>
                                    
                                    <div class="text-sm text-gray-600 space-y-1">
                                        <p><strong>Batch Code:</strong> {{ $batch->batch_code }}</p>
                                        <p><strong>Farm:</strong> {{ $batch->farm->farm_name ?? 'N/A' }}</p>
                                        <p><strong>Quantity:</strong> {{ number_format($batch->quantity_kg, 2) }} kg</p>
                                        <p><strong>Harvest Date:</strong> {{ $batch->harvest_date->format('M d, Y') }}</p>
                                        <p>
                                            <strong>Status:</strong> 
                                            <span class="px-2 py-1 rounded text-xs font-semibold
                                                @if($batch->status === 'harvested') bg-yellow-100 text-yellow-800
                                                @elseif($batch->status === 'graded') bg-blue-100 text-blue-800
                                                @elseif($batch->status === 'listed') bg-green-100 text-green-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst($batch->status) }}
                                            </span>
                                        </p>
                                    </div>

                                    <!-- Actions -->
                                    <div class="mt-4 flex gap-2">
                                        <a href="{{ route('farmer.batches.show', $batch->batch_id) }}" 
                                           class="flex-1 bg-blue-500 hover:bg-blue-700 text-white text-center py-2 px-3 rounded text-sm">
                                            View
                                        </a>
                                        <a href="{{ route('farmer.batches.edit', $batch->batch_id) }}" 
                                           class="flex-1 bg-yellow-500 hover:bg-yellow-700 text-white text-center py-2 px-3 rounded text-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('farmer.batches.destroy', $batch->batch_id) }}" 
                                              method="POST" 
                                              class="flex-1"
                                              onsubmit="return confirm('Are you sure you want to delete this batch?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="w-full bg-red-500 hover:bg-red-700 text-white py-2 px-3 rounded text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">📦</div>
                            <p class="text-gray-500 text-lg">No fruit batches yet.</p>
                            <p class="text-gray-400 mt-2">Click "Add New Batch" to record your harvest.</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </main>

</body>
</html>