@extends('layouts.app')

@section('title', 'Welcome to FarmMarket')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-primary-500 via-primary-600 to-primary-700 text-white overflow-hidden">
    <div class="absolute inset-0 bg-pattern opacity-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            <!-- Left Content -->
            <div>
                <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full mb-6">
                    <i class="fas fa-seedling"></i>
                    <span class="text-sm font-medium">100% Fresh & Quality Assured</span>
                </div>

                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                    From Farm to Your Table, 
                    <span class="text-primary-200">Direct & Fresh</span>
                </h1>

                <p class="text-xl text-primary-50 mb-8">
                    Connect directly with local farmers. Get quality-graded fruits at fair prices. Support sustainable agriculture through our image-based quality assessment system.
                </p>

                <div class="flex flex-wrap gap-4">
                    @guest
                        <a href="{{ route('register') }}" class="bg-white text-primary-600 hover:bg-primary-50 font-bold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transition duration-300 flex items-center gap-2">
                            <i class="fas fa-user-plus"></i> Get Started Free
                        </a>
                        <a href="{{ route('login') }}" class="bg-primary-800 hover:bg-primary-900 text-white font-bold py-4 px-8 rounded-lg transition duration-300 flex items-center gap-2">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="bg-white text-primary-600 hover:bg-primary-50 font-bold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transition duration-300 flex items-center gap-2">
                            <i class="fas fa-th-large"></i> Go to Dashboard
                        </a>
                    @endguest
                </div>

            </div>

            <!-- Right Image -->
            <div class="relative">
                <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-8 shadow-2xl">
                    <div class="text-center text-9xl">
                        🌾🍎🥭
                    </div>
                </div>
                
                <!-- Floating Cards -->
                <div class="absolute -top-4 -left-4 bg-white rounded-lg shadow-xl p-4 animate-bounce">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Quality</p>
                            <p class="font-bold text-gray-800">Image Graded</p>
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-4 -right-4 bg-white rounded-lg shadow-xl p-4">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-shipping-fast text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Delivery</p>
                            <p class="font-bold text-gray-800">Fast & Fresh</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose FarmMarket?</h2>
            <p class="text-xl text-gray-600">The smartest way to buy and sell farm-fresh produce</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Feature 1 -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl shadow-soft card-hover">
                <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-tractor text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">For Farmers</h3>
                <p class="text-gray-600 mb-4">
                    Manage your farms, track harvests, and list quality-graded products directly to buyers. Get fair prices and transparent transactions.
                </p>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><i class="fas fa-check text-primary-600 mr-2"></i> Easy farm management</li>
                    <li><i class="fas fa-check text-primary-600 mr-2"></i> Image-based quality grading</li>
                    <li><i class="fas fa-check text-primary-600 mr-2"></i> Direct to market</li>
                </ul>
            </div>

            <!-- Feature 2 -->
            <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-8 rounded-2xl shadow-soft card-hover">
                <div class="w-16 h-16 bg-gradient-to-br from-accent-500 to-accent-700 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-shopping-basket text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">For Buyers</h3>
                <p class="text-gray-600 mb-4">
                    Browse quality-assured products, place orders with confidence, and support local farmers. Fresh produce delivered to you.
                </p>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><i class="fas fa-check text-accent-600 mr-2"></i> Quality guaranteed</li>
                    <li><i class="fas fa-check text-accent-600 mr-2"></i> Fair pricing</li>
                    <li><i class="fas fa-check text-accent-600 mr-2"></i> Track your orders</li>
                </ul>
            </div>

            <!-- Feature 3 -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl shadow-soft card-hover">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-camera text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Image-Based Grading</h3>
                <p class="text-gray-600 mb-4">
                    Our computer vision-based quality grading system analyzes fruit images for consistent, objective quality assessment and fair pricing.
                </p>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><i class="fas fa-check text-blue-600 mr-2"></i> Objective grading</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i> Visual quality check</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i> Transparent ratings</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">How It Works</h2>
            <p class="text-xl text-gray-600">Simple, transparent, and efficient</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            
            <!-- Step 1 -->
            <div class="text-center">
                <div class="w-20 h-20 bg-primary-500 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-4 shadow-lg">
                    1
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Register</h3>
                <p class="text-gray-600">Sign up as a farmer or buyer in minutes</p>
            </div>

            <!-- Step 2 -->
            <div class="text-center">
                <div class="w-20 h-20 bg-primary-500 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-4 shadow-lg">
                    2
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">List/Browse</h3>
                <p class="text-gray-600">Farmers list products with images, buyers browse quality items</p>
            </div>

            <!-- Step 3 -->
            <div class="text-center">
                <div class="w-20 h-20 bg-primary-500 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-4 shadow-lg">
                    3
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Order</h3>
                <p class="text-gray-600">Place orders directly with farmers</p>
            </div>

            <!-- Step 4 -->
            <div class="text-center">
                <div class="w-20 h-20 bg-primary-500 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-4 shadow-lg">
                    4
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Deliver</h3>
                <p class="text-gray-600">Get fresh produce delivered to you</p>
            </div>

        </div>

        <div class="text-center mt-12">
            <a href="{{ route('register') }}" class="btn-primary text-lg">
                <i class="fas fa-rocket mr-2"></i> Start Your Journey Today
            </a>
        </div>

    </div>
</section>

<!-- Technology Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            <!-- Left: Image -->
            <div class="text-center text-8xl">
                📸🍎📊
            </div>

            <!-- Right: Content -->
            <div>
                <h2 class="text-4xl font-bold text-gray-800 mb-6">Image-Based Quality Grading</h2>
                <p class="text-lg text-gray-600 mb-6">
                    Our system uses computer vision techniques to analyze uploaded fruit images, assessing quality based on:
                </p>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-sun text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 mb-1">Brightness Analysis</h4>
                            <p class="text-gray-600 text-sm">Evaluates fruit color and ripeness indicators</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-palette text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 mb-1">Color Uniformity</h4>
                            <p class="text-gray-600 text-sm">Checks for consistent coloring across the fruit</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-chart-line text-purple-600"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 mb-1">Visual Quality Metrics</h4>
                            <p class="text-gray-600 text-sm">Comprehensive image-based assessment for objective grading</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-primary-600 to-primary-700 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold mb-4">Ready to Transform Your Farm Business?</h2>
        <p class="text-xl text-primary-100 mb-8">
            Join our platform connecting farmers and buyers through transparent, quality-assured trading
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('register') }}" class="bg-white text-primary-600 hover:bg-primary-50 font-bold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transition duration-300">
                Register Now - It's Free
            </a>
            <a href="{{ route('login') }}" class="bg-primary-800 hover:bg-primary-900 border-2 border-white text-white font-bold py-4 px-8 rounded-lg transition duration-300">
                Already Have an Account?
            </a>
        </div>
    </div>
</section>

@endsection