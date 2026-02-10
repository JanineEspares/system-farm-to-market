@extends('layouts.app')

@section('title', 'Edit Farm')

@section('content')

<!-- Beautiful Header -->
<div class="relative bg-gradient-to-br from-amber-500 via-orange-600 to-red-600 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute transform rotate-45 -left-20 -top-20 w-96 h-96 bg-white rounded-full"></div>
        <div class="absolute transform rotate-45 -right-20 -bottom-20 w-96 h-96 bg-white rounded-full"></div>
    </div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('farmer.farms.index') }}" 
               class="w-12 h-12 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl flex items-center justify-center transition group">
                <i class="fas fa-arrow-left text-white group-hover:transform group-hover:-translate-x-1 transition"></i>
            </a>
            <div>
                <h1 class="text-4xl font-bold mb-2">✏️ Edit Farm</h1>
                <p class="text-orange-100 text-lg">Update your farm information</p>
            </div>
        </div>
        
        <!-- Farm Badge -->
        <div class="mt-6 inline-flex items-center gap-3 bg-white/20 backdrop-blur-sm px-5 py-3 rounded-xl">
            <i class="fas fa-tractor text-white text-xl"></i>
            <div>
                <p class="text-xs text-orange-200">Editing</p>
                <p class="font-bold text-white">{{ $farm->farm_name ?? 'Farm #' . $farm->farm_id }}</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        
        <div class="bg-gradient-to-r from-orange-50 to-red-50 px-8 py-6 border-b border-orange-100">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-edit text-white text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Update Farm Details</h2>
                    <p class="text-gray-600">Modify your farm information below</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            
            <form method="POST" action="{{ route('farmer.farms.update', $farm->farm_id) }}" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Farm Name -->
                <div class="group">
                    <label for="farm_name" class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-tag text-orange-500 mr-2"></i>
                        Farm Name <span class="text-gray-400 font-normal">(Optional)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-farm text-gray-400 text-lg"></i>
                        </div>
                        <input type="text" 
                               name="farm_name" 
                               id="farm_name"
                               class="block w-full pl-12 pr-4 py-4 text-lg border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition duration-200"
                               value="{{ old('farm_name', $farm->farm_name) }}"
                               placeholder="e.g., Sunshine Valley Farm">
                    </div>
                    @error('farm_name')
                        <div class="mt-2 flex items-center gap-2 text-red-600 text-sm">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Location -->
                <div class="group">
                    <label for="location" class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                        Farm Location <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute top-4 left-4 pointer-events-none">
                            <i class="fas fa-location-dot text-gray-400 text-lg"></i>
                        </div>
                        <textarea name="location" 
                                  id="location" 
                                  rows="3"
                                  class="block w-full pl-12 pr-4 py-4 text-lg border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition duration-200 resize-none"
                                  placeholder="e.g., Brgy. San Miguel, Bulacan, Philippines"
                                  required>{{ old('location', $farm->location) }}</textarea>
                    </div>
                    @error('location')
                        <div class="mt-2 flex items-center gap-2 text-red-600 text-sm">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Metadata -->
                <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
                    <h3 class="font-bold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-info-circle text-gray-400"></i>
                        Farm Information
                    </h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Created</p>
                            <p class="font-semibold text-gray-800">{{ $farm->created_at->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Last Updated</p>
                            <p class="font-semibold text-gray-800">{{ $farm->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('farmer.farms.index') }}" 
                       class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-4 px-6 rounded-xl transition duration-200 text-center flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i>
                        <span>Cancel</span>
                    </a>
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transition duration-200 flex items-center justify-center gap-3">
                        <i class="fas fa-save"></i>
                        <span>Update Farm</span>
                        <i class="fas fa-check"></i>
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection