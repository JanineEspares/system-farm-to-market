@extends('layouts.app')

@section('title', 'Buyer Dashboard')

@section('content')

<!-- Page Header -->
<div class="bg-gradient-to-r from-accent-500 to-accent-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-shopping-basket mr-2"></i>
                    Welcome, {{ auth()->user()->buyerProfile->full_name }}!
                </h1>
                <p class="text-accent-100">Discover fresh, quality produce from local farmers</p>
            </div>
            <div class="hidden md:block text-6xl opacity-20">
                🛒
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        
        <a href="{{ route('buyer.products.index') }}" class="bg-white rounded-xl shadow-soft p-6 hover:shadow-lg transition card-hover group">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-shopping-basket text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Browse</p>
                    <p class="text-xl font-bold text-gray-800">Products</p>
                </div>
            </div>
        </a>

        <a href="{{ route('buyer.orders.index') }}" class="bg-white rounded-xl shadow-soft p-6 hover:shadow-lg transition card-hover group">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-receipt text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Track</p>
                    <p class="text-xl font-bold text-gray-800">My Orders</p>
                </div>
            </div>
        </a>

        <a href="#" class="bg-white rounded-xl shadow-soft p-6 hover:shadow-lg transition card-hover group">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-heart text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">View</p>
                    <p class="text-xl font-bold text-gray-800">Favorites</p>
                </div>
            </div>
        </a>

    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        
        <!-- My Orders -->
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-purple-600 text-xl"></i>
                </div>
                <span class="badge badge-info">This Month</span>
            </div>
            <h3 class="text-gray-500 text-sm mb-1">Total Orders</h3>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_orders'] }}</p>
            <p class="text-xs text-gray-500 mt-2">All time purchases</p>
        </div>

        <!-- Available Products -->
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-store text-orange-600 text-xl"></i>
                </div>
                <span class="badge badge-success">
                    <i class="fas fa-leaf text-xs mr-1"></i> Fresh
                </span>
            </div>
            <h3 class="text-gray-500 text-sm mb-1">Available Products</h3>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['available_products'] }}</p>
            <p class="text-xs text-gray-500 mt-2">Ready to order now</p>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Featured Products -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-star text-yellow-400 mr-2"></i>
                    Featured Products
                </h2>
                <a href="{{ route('buyer.products.index') }}" class="text-sm text-accent-600 hover:text-accent-700 font-medium">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            @if($stats['available_products'] > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <!-- Sample Product Card -->
                    <div class="border rounded-lg overflow-hidden hover:shadow-lg transition card-hover">
                        <div class="h-32 bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center text-5xl">
                            🍎
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-bold text-gray-800">Fresh Mangoes</h3>
                                <span class="badge badge-success">Grade A</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">From Green Valley Farm</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-2xl font-bold text-green-600">₱50.00</p>
                                    <p class="text-xs text-gray-500">per kg</p>
                                </div>
                                <a href="{{ route('buyer.products.index') }}" class="btn-accent text-sm py-2 px-4">
                                    View
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Add more sample cards or loop through actual products -->

                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-6xl mb-4 opacity-50">🛒</div>
                    <p class="text-gray-500 text-lg">No products available yet</p>
                    <p class="text-gray-400 mt-2">Check back soon for fresh produce!</p>
                </div>
            @endif

        </div>

        <!-- Shopping Tips -->
            <div class="bg-gradient-to-br from-accent-500 to-accent-700 rounded-xl shadow-soft p-6 text-white">
                <h2 class="text-xl font-bold mb-6">
                    <i class="fas fa-info-circle mr-2"></i>
                    Shopping Tips
                </h2>

                <div class="space-y-4">
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-medal text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold mb-1">Quality Grades</p>
                                <p class="text-sm text-accent-100">Grade A is premium, B is good, C is fair quality</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-leaf text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold mb-1">Fresh Produce</p>
                                <p class="text-sm text-accent-100">All products are harvested fresh from local farms</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-camera text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold mb-1">Image-Based Grading</p>
                                <p class="text-sm text-accent-100">Quality assessed through computer vision analysis</p>
                            </div>
                        </div>
                    </div>

                </div>

                <a href="{{ route('buyer.products.index') }}" class="block mt-6 bg-white text-accent-600 hover:bg-accent-50 font-semibold py-3 px-4 rounded-lg text-center transition">
                    <i class="fas fa-shopping-basket mr-2"></i>
                    Start Shopping Now
                </a>
            </div>

    </div>

</div>

@endsection