<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Farms</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- App Layout Wrapper -->
    <div class="min-h-screen">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    My Farms
                </h2>
                <a href="[ADD_NEW_FARM_LINK]" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Add New Farm
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <!-- Success message -->
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" style="display:none;" id="success-message">
                    [SUCCESS_MESSAGE]
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <!-- Farms Table -->
                        <div id="farms-container">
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
                                    <!-- Example row -->
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">Sample Farm</td>
                                        <td class="px-6 py-4">Sample Location</td>
                                        <td class="px-6 py-4 whitespace-nowrap">Jan 30, 2026</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="[EDIT_LINK]" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                            <form action="[DELETE_LINK]" method="POST" class="inline">
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- No farms message -->
                            <p class="text-gray-500 mt-4" id="no-farms-message">No farms added yet. Click "Add New Farm" to get started.</p>
                        </div>

                    </div>
                </div>
            </div>
        </main>

    </div>

</body>
</html>