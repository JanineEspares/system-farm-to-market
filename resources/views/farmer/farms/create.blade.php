<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Farm</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- App Layout Wrapper -->
    <div class="min-h-screen">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-2xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Add New Farm
                </h2>
            </div>
        </header>

        <!-- Main Content -->
        <main class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">

                        <!-- Add Farm Form -->
                        <form method="POST" action="[STORE_FARM_ROUTE]">

                            <!-- CSRF Token -->
                            <!-- Replace with actual token if needed -->
                            <input type="hidden" name="_token" value="[CSRF_TOKEN]">

                            <!-- Farm Name (Optional) -->
                            <div class="mb-4">
                                <label for="farm_name" class="block text-sm font-medium text-gray-700">Farm Name (Optional)</label>
                                <input type="text" name="farm_name" id="farm_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="[OLD_FARM_NAME]">
                                <p class="text-red-500 text-xs mt-1" style="display:none;" id="farm_name_error">[ERROR_MESSAGE]</p>
                            </div>

                            <!-- Location (Required) -->
                            <div class="mb-4">
                                <label for="location" class="block text-sm font-medium text-gray-700">Location *</label>
                                <input type="text" name="location" id="location" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="[OLD_LOCATION]" required>
                                <p class="text-red-500 text-xs mt-1" style="display:none;" id="location_error">[ERROR_MESSAGE]</p>
                            </div>

                            <!-- Form Buttons -->
                            <div class="flex justify-end gap-4">
                                <a href="[CANCEL_ROUTE]" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Cancel
                                </a>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Save Farm
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </main>

    </div>

</body>
</html>
