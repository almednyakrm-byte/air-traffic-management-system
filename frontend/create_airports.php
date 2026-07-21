**create_airports.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'nav.php';

?>

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">Create Airport</h1>

    <form id="airport-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="name" class="block text-slate-900 text-sm font-bold mb-2">Name</label>
            <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-slate-900 leading-tight focus:outline-none focus:shadow-outline" placeholder="Airport Name">
        </div>

        <div class="mb-4">
            <label for="code" class="block text-slate-900 text-sm font-bold mb-2">Code</label>
            <input type="text" id="code" name="code" class="shadow appearance-none border rounded w-full py-2 px-3 text-slate-900 leading-tight focus:outline-none focus:shadow-outline" placeholder="Airport Code">
        </div>

        <div class="mb-4">
            <label for="city" class="block text-slate-900 text-sm font-bold mb-2">City</label>
            <input type="text" id="city" name="city" class="shadow appearance-none border rounded w-full py-2 px-3 text-slate-900 leading-tight focus:outline-none focus:shadow-outline" placeholder="Airport City">
        </div>

        <div class="mb-4">
            <label for="country" class="block text-slate-900 text-sm font-bold mb-2">Country</label>
            <input type="text" id="country" name="country" class="shadow appearance-none border rounded w-full py-2 px-3 text-slate-900 leading-tight focus:outline-none focus:shadow-outline" placeholder="Airport Country">
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Create Airport</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#airport-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/airports.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_airports.php';
                    } else {
                        alert('Error creating airport');
                    }
                }
            });
        });
    });
</script>

<?php
include 'footer.php';
?>


**airports.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['code']) && isset($_POST['city']) && isset($_POST['country'])) {
    $name = $_POST['name'];
    $code = $_POST['code'];
    $city = $_POST['city'];
    $country = $_POST['country'];

    // Insert data into database
    $query = "INSERT INTO airports (name, code, city, country) VALUES ('$name', '$code', '$city', '$country')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error creating airport';
    }
}
?>