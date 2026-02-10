@extends('layouts.app')

@section('title', 'Add New Farm')

@section('content')

<!-- Beautiful Header -->
<div class="relative bg-gradient-to-br from-green-500 via-green-600 to-emerald-700 text-white overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute transform rotate-45 -left-20 -top-20 w-96 h-96 bg-white rounded-full"></div>
        <div class="absolute transform rotate-45 -right-20 -bottom-20 w-96 h-96 bg-white rounded-full"></div>
    </div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('farmer.farms.index') }}" 
               class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition group">
                <i class="fas fa-arrow-left text-white group-hover:transform group-hover:-translate-x-1 transition"></i>
            </a>
            <div>
                <h1 class="text-4xl font-bold mb-2">🚜 Add New Farm</h1>
                <p class="text-green-100 text-lg">Register a new farm location to start recording harvests</p>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="flex items-center gap-4 mt-8">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center font-bold text-green-600">1</div>
                <span class="text-white font-medium">Farm Details</span>
            </div>
            <div class="flex-1 h-1 bg-white/30 rounded"></div>
            <div class="flex items-center gap-2 opacity-50">
                <div class="w-8 h-8 bg-white/30 rounded-full flex items-center justify-center font-bold text-white">2</div>
                <span class="text-white font-medium">Add Batches</span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Main Form Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        
        <!-- Card Header -->
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-8 py-6 border-b border-green-100">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-tractor text-white text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Farm Information</h2>
                    <p class="text-gray-600">Please provide accurate details about your farm</p>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <div class="p-8">
            
            <form method="POST" action="{{ route('farmer.farms.store') }}" class="space-y-8">
                @csrf

                <!-- Farm Name Field -->
                <div class="group">
                    <label for="farm_name" class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-tag text-green-500 mr-2"></i>
                        Farm Name <span class="text-gray-400 font-normal">(Optional)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-farm text-gray-400 text-lg"></i>
                        </div>
                        <input type="text" 
                               name="farm_name" 
                               id="farm_name"
                               class="block w-full pl-12 pr-4 py-4 text-lg border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-green-100 focus:border-green-500 transition duration-200"
                               value="{{ old('farm_name') }}"
                               placeholder="e.g., Sunshine Valley Farm">
                    </div>
                    @error('farm_name')
                        <div class="mt-2 flex items-center gap-2 text-red-600 text-sm">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                    <p class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                        <i class="fas fa-info-circle"></i>
                        Give your farm a memorable name (optional - we'll generate one if left empty)
                    </p>
                </div>

                <!-- Location Field -->
                <div class="group">
                    <label for="location" class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                        Farm Location <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-location-dot text-gray-400 text-lg"></i>
                        </div>
                        <textarea name="location" 
                                  id="location" 
                                  rows="3"
                                  class="block w-full pl-12 pr-4 py-4 text-lg border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-green-100 focus:border-green-500 transition duration-200 resize-none"
                                  placeholder="e.g., Brgy. San Miguel, Bulacan, Philippines"
                                  required>{{ old('location') }}</textarea>
                    </div>
                    @error('location')
                        <div class="mt-2 flex items-center gap-2 text-red-600 text-sm">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                    <p class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                        <i class="fas fa-info-circle"></i>
                        Provide complete address including barangay, municipality, and province
                    </p>
                </div>

                <!-- Divider -->
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t-2 border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="bg-white px-4 text-sm text-gray-500 font-medium">Form Actions</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('farmer.farms.index') }}" 
                       class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-4 px-6 rounded-xl transition duration-200 text-center flex items-center justify-center gap-2 group">
                        <i class="fas fa-times group-hover:rotate-90 transition-transform"></i>
                        <span>Cancel</span>
                    </a>
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transition duration-200 flex items-center justify-center gap-3 group">
                        <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                        <span>Save Farm</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </div>

                <!-- Help Text -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-lightbulb text-blue-500 text-xl mt-1"></i>
                        <div>
                            <p class="font-semibold text-blue-900 mb-1">Pro Tip</p>
                            <p class="text-sm text-blue-800">After adding your farm, you can start recording fruit batches with quality grading!</p>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>

    <!-- Preview Card (Shows what will be created) -->
    <div class="mt-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 border-2 border-green-200">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-eye text-green-600"></i>
            Preview
        </h3>
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-start gap-4">
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-tractor text-green-600 text-2xl"></i>
                </div>
                <div class="flex-1">
                    <p class="font-bold text-gray-800 text-lg" id="preview-name">
                        <span class="text-gray-400">Farm name will appear here...</span>
                    </p>
                    <p class="text-gray-600 mt-1" id="preview-location">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i>
                        <span class="text-gray-400">Location will appear here...</span>
                    </p>
                    <div class="mt-3 flex gap-2">
                        <span class="badge badge-success">Active</span>
                        <span class="badge badge-info">New Farm</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Live Preview Script -->
<script>
document.getElementById('farm_name').addEventListener('input', function(e) {
    const previewName = document.getElementById('preview-name');
    if (e.target.value.trim()) {
        previewName.innerHTML = e.target.value;
        previewName.classList.remove('text-gray-400');
        previewName.classList.add('text-gray-800');
    } else {
        previewName.innerHTML = '<span class="text-gray-400">Farm name will appear here...</span>';
    }
});

document.getElementById('location').addEventListener('input', function(e) {
    const previewLocation = document.getElementById('preview-location');
    if (e.target.value.trim()) {
        previewLocation.innerHTML = '<i class="fas fa-map-marker-alt text-red-500 mr-1"></i>' + e.target.value;
        previewLocation.classList.remove('text-gray-400');
        previewLocation.classList.add('text-gray-800');
    } else {
        previewLocation.innerHTML = '<i class="fas fa-map-marker-alt text-gray-400 mr-1"></i><span class="text-gray-400">Location will appear here...</span>';
    }
});
</script>

@endsection