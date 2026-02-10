<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Farms</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    @extends('layouts.app')

@section('title', 'My Farms')

@section('content')

    <!-- Beautiful Header -->
    <div class="relative bg-gradient-to-br from-green-500 via-emerald-600 to-teal-600 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute w-96 h-96 bg-white rounded-full -left-20 -top-20 transform rotate-45"></div>
            <div class="absolute w-96 h-96 bg-white rounded-full -right-20 -bottom-20 transform rotate-45"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold mb-3 flex items-center gap-3">
                        <i class="fas fa-tractor"></i>
                        My Farms
                    </h1>
                    <p class="text-green-100 text-lg">Manage your registered farm locations</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('farmer.dashboard') }}" 
                    class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-5 py-3 rounded-xl font-medium transition flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i>
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    <a href="{{ route('farmer.farms.create') }}" 
                    class="bg-white text-green-600 hover:bg-green-50 px-6 py-3 rounded-xl font-bold transition shadow-xl hover:shadow-2xl flex items-center gap-2">
                        <i class="fas fa-plus"></i>
                        <span>Add New Farm</span>
                    </a>
                </div>
            </div>
        </div>
    </div>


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

                    @if($farms->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">Farm Name</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($farms as $farm)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $farm->farm_name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">{{ $farm->location }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $farm->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="{{ route('farmer.farms.edit', $farm->farm_id) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                        <form action="{{ route('farmer.farms.destroy', $farm->farm_id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this farm?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500">No farms added yet. Click "Add New Farm" to get started.</p>
                    @endif

                </div>
            </div>
        </div>
    </main>

</body>
</html>