<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Farmer Dashboard
            </h2>
            <div class="flex items-center gap-4">
                <span class="text-gray-600">{{ auth()->user()->username }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Welcome -->
                    <h3 class="text-lg font-semibold mb-4">
                        Welcome, {{ auth()->user()->farmerProfile->full_name }}!
                    </h3>
                    
                    <!-- Quick Actions -->
                    <div class="mb-6">
                        <a href="{{ route('farmer.farms.index') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mr-2">
                            Manage Farms
                        </a>
                        <a href="#" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Add Fruit Batch
                        </a>
                    </div>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                        
                        <!-- Total Batches -->
                        <div class="bg-blue-100 p-4 rounded-lg">
                            <h4 class="font-semibold text-blue-800">Total Batches</h4>
                            <p class="text-3xl font-bold text-blue-600">{{ $stats['total_batches'] }}</p>
                        </div>
                        
                        <!-- Active Listings -->
                        <div class="bg-green-100 p-4 rounded-lg">
                            <h4 class="font-semibold text-green-800">Active Listings</h4>
                            <p class="text-3xl font-bold text-green-600">{{ $stats['active_listings'] }}</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>