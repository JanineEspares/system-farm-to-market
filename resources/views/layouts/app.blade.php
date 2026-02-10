<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Farm to Market System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        accent: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            200: '#fed7aa',
                            300: '#fdba74',
                            400: '#fb923c',
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                            800: '#9a3412',
                            900: '#7c2d12',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }

        .bg-farm {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-farm-light {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .bg-farm-green {
            background: linear-gradient(135deg, #22c55e 0%, #15803d 100%);
        }

        .shadow-soft {
            box-shadow: 0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .btn-primary {
            @apply bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 px-6 rounded-lg transition duration-200 ease-in-out shadow-md hover:shadow-lg;
        }

        .btn-secondary {
            @apply bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2.5 px-6 rounded-lg transition duration-200 ease-in-out;
        }

        .btn-accent {
            @apply bg-accent-500 hover:bg-accent-600 text-white font-semibold py-2.5 px-6 rounded-lg transition duration-200 ease-in-out shadow-md hover:shadow-lg;
        }

        .input-modern {
            @apply w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200;
        }

        .badge {
            @apply inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold;
        }

        .badge-success {
            @apply bg-green-100 text-green-800;
        }

        .badge-warning {
            @apply bg-yellow-100 text-yellow-800;
        }

        .badge-danger {
            @apply bg-red-100 text-red-800;
        }

        .badge-info {
            @apply bg-blue-100 text-blue-800;
        }

        .nav-link {
            @apply flex items-center gap-2 px-4 py-2.5 rounded-lg text-gray-700 hover:bg-primary-50 hover:text-primary-700 transition duration-200;
        }

        .nav-link.active {
            @apply bg-primary-100 text-primary-700 font-semibold;
        }
    </style>

    @yield('styles')
</head>
<body class="bg-gray-50">

    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ auth()->check() ? route('dashboard') : '/' }}" class="flex items-center gap-3 group">
                        <div class="bg-gradient-to-br from-primary-500 to-primary-700 p-2 rounded-xl shadow-md group-hover:shadow-lg transition">
                            <i class="fas fa-seedling text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-800">Farm<span class="text-primary-600">Market</span></h1>
                            <p class="text-xs text-gray-500">Fresh from Farm to You</p>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center gap-6">
                    @auth
                        @if(auth()->user()->isFarmer())
                            <a href="{{ route('farmer.dashboard') }}" class="nav-link {{ request()->routeIs('farmer.dashboard') ? 'active' : '' }}">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                            <a href="{{ route('farmer.farms.index') }}" class="nav-link {{ request()->routeIs('farmer.farms.*') ? 'active' : '' }}">
                                <i class="fas fa-tractor"></i> Farms
                            </a>
                            <a href="{{ route('farmer.batches.index') }}" class="nav-link {{ request()->routeIs('farmer.batches.*') ? 'active' : '' }}">
                                <i class="fas fa-box"></i> Batches
                            </a>
                            <a href="{{ route('farmer.listings.index') }}" class="nav-link {{ request()->routeIs('farmer.listings.*') ? 'active' : '' }}">
                                <i class="fas fa-store"></i> Listings
                            </a>
                        @elseif(auth()->user()->isBuyer())
                            <a href="{{ route('buyer.dashboard') }}" class="nav-link {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                            <a href="{{ route('buyer.products.index') }}" class="nav-link {{ request()->routeIs('buyer.products.*') ? 'active' : '' }}">
                                <i class="fas fa-shopping-basket"></i> Browse
                            </a>
                            <a href="{{ route('buyer.orders.index') }}" class="nav-link {{ request()->routeIs('buyer.orders.*') ? 'active' : '' }}">
                                <i class="fas fa-receipt"></i> Orders
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- User Menu -->
                <div class="flex items-center gap-4">
                    @auth
                        <div class="relative group">
                            <button class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                                <div class="w-8 h-8 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                                </div>
                                <span class="hidden sm:block font-medium text-gray-700">{{ auth()->user()->username }}</span>
                                <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                            </button>

                            <!-- Dropdown -->
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                <div class="py-2">
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        <i class="fas fa-user mr-2"></i> Profile
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        <i class="fas fa-cog mr-2"></i> Settings
                                    </a>
                                    <hr class="my-2">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary">
                            <i class="fas fa-user-plus mr-2"></i> Register
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                <!-- About -->
                <div>
                    <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                        <i class="fas fa-seedling text-primary-400"></i> FarmMarket
                    </h3>
                    <p class="text-gray-400 text-sm">
                        Connecting farmers directly to buyers with image-based quality grading for fair pricing and transparent trading.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">About Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">How It Works</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>

                <!-- For Farmers -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">For Farmers</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Sell Your Produce</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Pricing Guide</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Success Stories</a></li>
                    </ul>
                </div>

                <!-- For Buyers -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">For Buyers</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Browse Products</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Quality Guarantee</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">FAQs</a></li>
                    </ul>
                </div>

            </div>

            <hr class="my-6 border-gray-700">

            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                <p>&copy; 2026 Farm to Market System. All rights reserved.</p>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="hover:text-white transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="hover:text-white transition"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')

</body>
</html>