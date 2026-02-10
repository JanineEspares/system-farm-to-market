<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batch Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('farmer.batches.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Batches</a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Batch Details
                </h2>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('farmer.batches.edit', $batch->batch_id) }}" 
                   class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    Edit Batch
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Success message -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <!-- Batch Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <!-- Left Column -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4 border-b pb-2">Batch Information</h3>
                            
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm text-gray-600">Batch Code:</span>
                                    <p class="font-semibold">{{ $batch->batch_code }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600">Fruit Type:</span>
                                    <p class="font-semibold">{{ $batch->fruitType->fruit_name }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600">Farm:</span>
                                    <p class="font-semibold">{{ $batch->farm->farm_name ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-500">{{ $batch->farm->location }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600">Harvest Date:</span>
                                    <p class="font-semibold">{{ $batch->harvest_date->format('F d, Y') }}</p>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600">Total Quantity:</span>
                                    <p class="font-semibold text-2xl text-green-600">{{ number_format($batch->quantity_kg, 2) }} kg</p>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600">Available:</span>
                                    <p class="font-semibold text-lg">
                                        {{ $batch->inventoryRecord ? number_format($batch->inventoryRecord->quantity_available, 2) : '0.00' }} kg
                                    </p>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600">Status:</span>
                                    <p>
                                        <span class="px-3 py-1 rounded text-sm font-semibold
                                            @if($batch->status === 'harvested') bg-yellow-100 text-yellow-800
                                            @elseif($batch->status === 'graded') bg-blue-100 text-blue-800
                                            @elseif($batch->status === 'listed') bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($batch->status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Quality Grading -->
                        <div>
                            <h3 class="text-lg font-semibold mb-4 border-b pb-2">Quality Grading</h3>
                            
                            @if($batch->qualityGrades->count() > 0)
                                <div class="space-y-3">
                                    @foreach($batch->qualityGrades as $grade)
                                    <div class="border rounded p-3 bg-gray-50">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <span class="text-2xl font-bold text-blue-600">Grade {{ $grade->gradeType->grade_label }}</span>
                                                <p class="text-xs text-gray-600">{{ $grade->gradeType->description }}</p>
                                            </div>
                                            @if($grade->confidence_score)
                                                <div class="text-right">
                                                    <p class="text-sm text-gray-600">Confidence</p>
                                                    <p class="font-semibold">{{ number_format($grade->confidence_score, 1) }}%</p>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mt-2 text-xs text-gray-500">
                                            <span class="bg-gray-200 px-2 py-1 rounded">{{ ucfirst($grade->method) }}</span>
                                            <span class="ml-2">{{ \Carbon\Carbon::parse($grade->graded_at)->format('M d, Y H:i') }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-400">
                                    <p class="text-4xl mb-2">📋</p>
                                    <p>No quality grade assigned yet</p>
                                    <button class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        Grade This Batch
                                    </button>
                                </div>
                            @endif
                        </div>

                    </div>

                    <!-- Batch Images -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4 border-b pb-2">Batch Images</h3>
                        
                        @if($batch->images->count() > 0)
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach($batch->images as $image)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" 
                                         alt="Fruit Image" 
                                         class="w-full h-32 object-cover rounded border">
                                    
                                    <!-- Delete Button -->
                                    <form action="{{ route('farmer.batches.images.delete', $image->image_id) }}" 
                                          method="POST" 
                                          class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition"
                                          onsubmit="return confirm('Delete this image?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white rounded-full p-1 text-xs">
                                            ✕
                                        </button>
                                    </form>
                                    
                                    <span class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                        {{ ucfirst($image->type) }}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-400">
                                <p class="text-4xl mb-2">📷</p>
                                <p>No images uploaded</p>
                            </div>
                        @endif
                    </div>

                    <!-- Created/Updated Info -->
                    <div class="text-xs text-gray-500 border-t pt-4">
                        <p>Created: {{ $batch->created_at->format('F d, Y H:i:s') }}</p>
                        <p>Last Updated: {{ $batch->updated_at->format('F d, Y H:i:s') }}</p>
                    </div>

                </div>
            </div>

        </div>
    </main>

</body>
</html>