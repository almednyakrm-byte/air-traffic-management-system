<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Get module slug
$mod_slug = 'aircraft';

// Get current user
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Aircraft</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10 bg-slate-900 text-indigo-500">
        <h1 class="text-3xl font-bold mb-4">Create Aircraft</h1>
        <form id="create-aircraft-form">
            <div class="mb-4">
                <label for="aircraft_name" class="block text-sm font-medium text-indigo-500">Aircraft Name</label>
                <input type="text" id="aircraft_name" name="aircraft_name" class="block w-full p-2 pl-10 text-sm text-gray-200 bg-slate-900 border border-indigo-500 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="aircraft_type" class="block text-sm font-medium text-indigo-500">Aircraft Type</label>
                <select id="aircraft_type" name="aircraft_type" class="block w-full p-2 pl-10 text-sm text-gray-200 bg-slate-900 border border-indigo-500 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">Select Type</option>
                    <option value="Commercial">Commercial</option>
                    <option value="Private">Private</option>
                    <option value="Military">Military</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="aircraft_model" class="block text-sm font-medium text-indigo-500">Aircraft Model</label>
                <input type="text" id="aircraft_model" name="aircraft_model" class="block w-full p-2 pl-10 text-sm text-gray-200 bg-slate-900 border border-indigo-500 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="aircraft_year" class="block text-sm font-medium text-indigo-500">Aircraft Year</label>
                <input type="number" id="aircraft_year" name="aircraft_year" class="block w-full p-2 pl-10 text-sm text-gray-200 bg-slate-900 border border-indigo-500 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="aircraft_registration" class="block text-sm font-medium text-indigo-500">Aircraft Registration</label>
                <input type="text" id="aircraft_registration" name="aircraft_registration" class="block w-full p-2 pl-10 text-sm text-gray-200 bg-slate-900 border border-indigo-500 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <button type="submit" class="w-full px-4 py-2 text-sm text-indigo-500 bg-slate-900 border border-indigo-500 rounded-md hover:bg-indigo-500 hover:text-slate-900">Create Aircraft</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-aircraft-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/aircraft.php',
                    data: $(this).serialize(),
                    success: function(response) {
                        window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                    }
                });
            });
        });
    </script>
</body>
</html>