<?php
// Session validation
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get aircraft ID from URL
$aircraft_id = $_GET['id'];

// Include database connection
require_once '../backend/db.php';

// Check if aircraft exists
$aircraft = $db->query("SELECT * FROM aircraft WHERE id = '$aircraft_id'")->fetch_assoc();
if (!$aircraft) {
    header('Location: list_aircraft.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aircraft</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-5xl mx-auto p-4 pt-6 md:p-6 lg:p-8 bg-slate-900 text-indigo-500 rounded">
        <h1 class="text-3xl font-bold mb-4">Edit Aircraft</h1>
        <form id="edit-aircraft-form">
            <div class="mb-4">
                <label for="aircraft_name" class="block text-sm font-medium mb-2">Aircraft Name:</label>
                <input type="text" id="aircraft_name" name="aircraft_name" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-900 border-indigo-500 rounded">
            </div>
            <div class="mb-4">
                <label for="aircraft_model" class="block text-sm font-medium mb-2">Aircraft Model:</label>
                <input type="text" id="aircraft_model" name="aircraft_model" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-900 border-indigo-500 rounded">
            </div>
            <div class="mb-4">
                <label for="aircraft_year" class="block text-sm font-medium mb-2">Aircraft Year:</label>
                <input type="number" id="aircraft_year" name="aircraft_year" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-900 border-indigo-500 rounded">
            </div>
            <button type="submit" class="py-2 px-4 bg-indigo-500 text-slate-900 rounded hover:bg-indigo-700">Update Aircraft</button>
        </form>
    </div>

    <script>
        // Fetch existing record details
        fetch('../backend/aircraft.php?id=<?= $aircraft_id ?>')
            .then(response => response.json())
            .then(data => {
                document.getElementById('aircraft_name').value = data.aircraft_name;
                document.getElementById('aircraft_model').value = data.aircraft_model;
                document.getElementById('aircraft_year').value = data.aircraft_year;
            });

        // Submit form with AJAX PUT request
        document.getElementById('edit-aircraft-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            fetch('../backend/aircraft.php', {
                method: 'PUT',
                body: JSON.stringify({
                    id: <?= $aircraft_id ?>,
                    aircraft_name: formData.get('aircraft_name'),
                    aircraft_model: formData.get('aircraft_model'),
                    aircraft_year: formData.get('aircraft_year')
                }),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_aircraft.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
        });
    </script>
</body>
</html>