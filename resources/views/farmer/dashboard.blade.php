@extends('layouts.app')

@section('title', 'Farmer Dashboard')

@section('content')

<!-- Professional Header -->
<div class="bg-gradient-to-r from-primary-600 to-primary-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    👨‍🌾 Welcome back, {{ auth()->user()->farmerProfile->full_name ?? auth()->user()->username }}
                </h1>
                <p class="text-primary-100 text-lg">Here's what's happening with your farm today</p>
            </div>
            <div class="hidden md:block">
                <div class="text-right">
                    <p class="text-primary-200 text-sm">Last Login</p>
                    <p class="text-white font-semibold">{{ now()->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Stats Overview - 3 Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- Total Farms -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase mb-1">Total Farms</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $stats['total_farms'] ?? 0 }}</h3>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-tractor text-green-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('farmer.farms.index') }}" class="text-green-600 hover:text-green-700 text-sm font-medium">
                    Manage Farms <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Available Batches -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase mb-1">Available Batches</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ $stats['available_batches'] ?? 0 }}</h3>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-boxes text-blue-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('farmer.batches.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                    View Batches <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Total Inventory -->
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase mb-1">Total Inventory</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_kg'] ?? 0, 0) }} <span class="text-lg text-gray-500">kg</span></h3>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-weight text-purple-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-gray-500 text-sm">Across all batches</span>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Main Content Area - Recent Batches -->
        <div class="lg:col-span-2">
            
            <!-- Recent Batches Card -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-history text-gray-500"></i>
                            Recent Batches
                        </h2>
                        <a href="{{ route('farmer.batches.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                            <i class="fas fa-plus mr-1"></i> Add Batch
                        </a>
                    </div>
                </div>

                <div class="p-6">
                    @if($recentBatches && $recentBatches->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentBatches as $batch)
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                
                                <!-- Batch Image -->
                                <div class="flex-shrink-0">
                                    @if($batch->images->count() > 0)
                                        <img src="{{ asset('storage/' . $batch->images->first()->image_path) }}" 
                                             alt="Batch" 
                                             class="w-20 h-20 rounded-lg object-cover border-2 border-gray-200">
                                    @else
                                        <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center text-3xl">
                                            🍎
                                        </div>
                                    @endif
                                </div>

                                <!-- Batch Info -->
                                <div class="flex items-center gap-2 mb-1">
                                <h3 class="font-bold text-gray-800 text-lg">{{ $batch->fruitType->fruit_name }}</h3>
                                
                                @if($batch->qualityGrades->count() > 0)
                                    <!-- Show actual grade if exists -->
                                    <span class="badge badge-{{ $batch->qualityGrades->first()->gradeType->grade_label === 'A' ? 'success' : ($batch->qualityGrades->first()->gradeType->grade_label === 'B' ? 'info' : 'warning') }}">
                                        Grade {{ $batch->qualityGrades->first()->gradeType->grade_label }}
                                    </span>
                                @else
                                    <!-- Show "Not Graded" if no grade -->
                                    <span class="badge bg-gray-100 text-gray-600 border border-gray-300">
                                        <i class="fas fa-minus-circle text-xs mr-1"></i> Not Graded
                                    </span>
                                @endif
                            </div>

                                <!-- Price & Actions -->
                                <div class="text-right flex-shrink-0">
                                    <p class="text-2xl font-bold text-green-600 mb-2">₱{{ number_format($batch->price_per_kg, 2) }}</p>
                                    <p class="text-xs text-gray-500 mb-3">per kg</p>
                                    <a href="{{ route('farmer.batches.show', $batch->batch_id) }}" 
                                       class="inline-block bg-blue-50 hover:bg-blue-100 text-blue-600 px-4 py-2 rounded-lg text-sm font-medium transition">
                                        View Details
                                    </a>
                                </div>

                            </div>
                            @endforeach
                        </div>

                        @if($recentBatches->count() >= 5)
                            <div class="mt-4 text-center">
                                <a href="{{ route('farmer.batches.index') }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm">
                                    View All Batches <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        @endif

                    @else
                        <!-- Empty State -->
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-box-open text-gray-400 text-4xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">No Batches Yet</h3>
                            <p class="text-gray-600 mb-6">Start by recording your first harvest</p>
                            <a href="{{ route('farmer.batches.create') }}" class="btn-primary inline-flex items-center">
                                <i class="fas fa-plus mr-2"></i> Add Your First Batch
                            </a>
                        </div>
                    @endif
                </div>

            </div>

        </div>

        <!-- Sidebar - Quick Actions & Tips -->
        <div class="space-y-6">
            
            <!-- Quick Actions Card -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-4">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('farmer.farms.create') }}" 
                       class="block w-full bg-green-50 hover:bg-green-100 text-green-700 px-4 py-3 rounded-lg font-medium transition text-center">
                        <i class="fas fa-tractor mr-2"></i> Add New Farm
                    </a>
                    <a href="{{ route('farmer.batches.create') }}" 
                       class="block w-full bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-3 rounded-lg font-medium transition text-center">
                        <i class="fas fa-box mr-2"></i> Record Harvest
                    </a>
                    <a href="{{ route('farmer.batches.index') }}" 
                       class="block w-full bg-purple-50 hover:bg-purple-100 text-purple-700 px-4 py-3 rounded-lg font-medium transition text-center">
                        <i class="fas fa-list mr-2"></i> View All Batches
                    </a>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl shadow-md overflow-hidden border border-amber-200">
                <div class="px-6 py-4 border-b border-amber-200">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-lightbulb text-amber-500"></i>
                        Pro Tips
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-amber-200 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-camera text-amber-700 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm mb-1">Upload Clear Photos</p>
                            <p class="text-xs text-gray-600">High-quality images improve grading accuracy and buyer confidence</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-green-200 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-tags text-green-700 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm mb-1">Set Fair Prices</p>
                            <p class="text-xs text-gray-600">Check market rates and adjust based on quality grade</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-blue-200 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-blue-700 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm mb-1">Harvest Timing</p>
                            <p class="text-xs text-gray-600">Record batches immediately after harvest for freshness</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- System Info -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-500"></i>
                    About Image Grading
                </h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Our system uses <strong>computer vision</strong> to analyze fruit images based on brightness, color uniformity, and visual quality to assign objective grades (A, B, C).
                </p>
            </div>

        </div>

    </div>

</div>

@endsection