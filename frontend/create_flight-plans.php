**create_flight-plans.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12">
        <h2 class="text-slate-900 font-bold text-lg mb-4">Create Flight Plan</h2>
        <form id="create-flight-plan-form">
            <div class="mb-4">
                <label for="flight_plan_name" class="text-slate-900 font-bold text-sm mb-2">Flight Plan Name:</label>
                <input type="text" id="flight_plan_name" name="flight_plan_name" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="flight_plan_description" class="text-slate-900 font-bold text-sm mb-2">Flight Plan Description:</label>
                <textarea id="flight_plan_description" name="flight_plan_description" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
            </div>
            <div class="mb-4">
                <label for="flight_plan_route" class="text-slate-900 font-bold text-sm mb-2">Flight Plan Route:</label>
                <input type="text" id="flight_plan_route" name="flight_plan_route" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="flight_plan_altitude" class="text-slate-900 font-bold text-sm mb-2">Flight Plan Altitude:</label>
                <input type="number" id="flight_plan_altitude" name="flight_plan_altitude" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="flight_plan_speed" class="text-slate-900 font-bold text-sm mb-2">Flight Plan Speed:</label>
                <input type="number" id="flight_plan_speed" name="flight_plan_speed" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create Flight Plan</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-flight-plan-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/flight-plans.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_flight-plans.php';
                    } else {
                        alert('Error creating flight plan');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**flight-plans.php (backend)**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include 'database.php';

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize form data
    $flight_plan_name = filter_var($_POST['flight_plan_name'], FILTER_SANITIZE_STRING);
    $flight_plan_description = filter_var($_POST['flight_plan_description'], FILTER_SANITIZE_STRING);
    $flight_plan_route = filter_var($_POST['flight_plan_route'], FILTER_SANITIZE_STRING);
    $flight_plan_altitude = filter_var($_POST['flight_plan_altitude'], FILTER_SANITIZE_NUMBER_INT);
    $flight_plan_speed = filter_var($_POST['flight_plan_speed'], FILTER_SANITIZE_NUMBER_INT);

    // Insert data into database
    $query = "INSERT INTO flight_plans (name, description, route, altitude, speed) VALUES (?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ssiii", $flight_plan_name, $flight_plan_description, $flight_plan_route, $flight_plan_altitude, $flight_plan_speed);
    $stmt->execute();
    $stmt->close();

    // Redirect to list page
    header('Location: list_flight-plans.php');
    exit;
}
?>


Note: This code assumes you have a `database.php` file that establishes a connection to your database and a `header.php`, `navigation.php`, and `footer.php` files that include the necessary HTML for the page header, navigation, and footer. You will need to modify the code to fit your specific database schema and application architecture.