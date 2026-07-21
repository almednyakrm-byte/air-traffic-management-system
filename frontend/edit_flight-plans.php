**edit_flight-plans.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/flight-plans.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if ($data) {
    $flight_plan_id = $data['flight_plan_id'];
    $flight_number = $data['flight_number'];
    $departure_airport = $data['departure_airport'];
    $arrival_airport = $data['arrival_airport'];
    $departure_time = $data['departure_time'];
    $arrival_time = $data['arrival_time'];
    $flight_duration = $data['flight_duration'];
    $flight_status = $data['flight_status'];
} else {
    echo 'Error fetching data';
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Flight Plan</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Edit Flight Plan</h1>
        <form id="edit-flight-plan-form" class="bg-white p-4 rounded shadow-md">
            <div class="mb-4">
                <label for="flight_number" class="block text-gray-700 text-sm font-bold mb-2">Flight Number:</label>
                <input type="text" id="flight_number" name="flight_number" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $flight_number; ?>">
            </div>
            <div class="mb-4">
                <label for="departure_airport" class="block text-gray-700 text-sm font-bold mb-2">Departure Airport:</label>
                <input type="text" id="departure_airport" name="departure_airport" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $departure_airport; ?>">
            </div>
            <div class="mb-4">
                <label for="arrival_airport" class="block text-gray-700 text-sm font-bold mb-2">Arrival Airport:</label>
                <input type="text" id="arrival_airport" name="arrival_airport" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $arrival_airport; ?>">
            </div>
            <div class="mb-4">
                <label for="departure_time" class="block text-gray-700 text-sm font-bold mb-2">Departure Time:</label>
                <input type="datetime-local" id="departure_time" name="departure_time" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $departure_time; ?>">
            </div>
            <div class="mb-4">
                <label for="arrival_time" class="block text-gray-700 text-sm font-bold mb-2">Arrival Time:</label>
                <input type="datetime-local" id="arrival_time" name="arrival_time" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $arrival_time; ?>">
            </div>
            <div class="mb-4">
                <label for="flight_duration" class="block text-gray-700 text-sm font-bold mb-2">Flight Duration:</label>
                <input type="text" id="flight_duration" name="flight_duration" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo $flight_duration; ?>">
            </div>
            <div class="mb-4">
                <label for="flight_status" class="block text-gray-700 text-sm font-bold mb-2">Flight Status:</label>
                <select id="flight_status" name="flight_status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="Scheduled" <?php if ($flight_status == 'Scheduled') echo 'selected'; ?>>Scheduled</option>
                    <option value="Delayed" <?php if ($flight_status == 'Delayed') echo 'selected'; ?>>Delayed</option>
                    <option value="Cancelled" <?php if ($flight_status == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Update Flight Plan</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-flight-plan-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/flight-plans.php',
                    data: formData,
                    success: function(response) {
                        window.location.href = 'list_flight_plans.php';
                    },
                    error: function(xhr, status, error) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
</body>
</html>

**Note:** This code assumes that the `flight_plans.php` file is in the `../backend` directory and that it returns the flight plan data in JSON format. Also, this code uses the `PUT` method to update the flight plan, which requires the server to support this method.