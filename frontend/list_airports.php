**list_airports.php**

<?php
// Start session
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airports Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-slate-900 {
            background-color: #1A1D23;
        }
        .text-indigo-500 {
            color: #6B7280;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="container mx-auto p-4">
        <header class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-indigo-500 hover:text-white">Back to Index</a>
            <div class="flex items-center">
                <p class="text-indigo-500 mr-2">Welcome, <?php echo $_SESSION['username']; ?></p>
                <a href="logout.php" class="text-indigo-500 hover:text-white">Logout</a>
            </div>
        </header>
        <main>
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-indigo-500 text-2xl">Airports Management</h1>
                <a href="create_airports.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
            </div>
            <div class="flex justify-between items-center mb-4">
                <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:border-gray-600" placeholder="Search...">
                <button id="search-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Search</button>
            </div>
            <table class="w-full border-collapse border border-gray-200">
                <thead>
                    <tr>
                        <th class="border border-gray-200 px-4 py-2">ID</th>
                        <th class="border border-gray-200 px-4 py-2">Name</th>
                        <th class="border border-gray-200 px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="airport-list">
                    <?php
                    // Fetch list records from backend
                    $response = file_get_contents('../backend/airports.php');
                    $airports = json_decode($response, true);
                    foreach ($airports as $airport) {
                        echo '<tr>';
                        echo '<td class="border border-gray-200 px-4 py-2">' . $airport['id'] . '</td>';
                        echo '<td class="border border-gray-200 px-4 py-2">' . $airport['name'] . '</td>';
                        echo '<td class="border border-gray-200 px-4 py-2">';
                        echo '<a href="edit_airports.php?id=' . $airport['id'] . '" class="text-indigo-500 hover:text-white">Edit</a>';
                        echo '<button class="ml-2 text-red-500 hover:text-white" onclick="deleteAirport(' . $airport['id'] . ')">Delete</button>';
                        echo '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

    <script>
        // Search functionality
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const airportList = document.getElementById('airport-list');

        searchBtn.addEventListener('click', () => {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/airports.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        airportList.innerHTML = '';
                        data.forEach(airport => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-200 px-4 py-2">${airport.id}</td>
                                <td class="border border-gray-200 px-4 py-2">${airport.name}</td>
                                <td class="border border-gray-200 px-4 py-2">
                                    <a href="edit_airports.php?id=${airport.id}" class="text-indigo-500 hover:text-white">Edit</a>
                                    <button class="ml-2 text-red-500 hover:text-white" onclick="deleteAirport(${airport.id})">Delete</button>
                                </td>
                            `;
                            airportList.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/airports.php')
                    .then(response => response.json())
                    .then(data => {
                        airportList.innerHTML = '';
                        data.forEach(airport => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="border border-gray-200 px-4 py-2">${airport.id}</td>
                                <td class="border border-gray-200 px-4 py-2">${airport.name}</td>
                                <td class="border border-gray-200 px-4 py-2">
                                    <a href="edit_airports.php?id=${airport.id}" class="text-indigo-500 hover:text-white">Edit</a>
                                    <button class="ml-2 text-red-500 hover:text-white" onclick="deleteAirport(${airport.id})">Delete</button>
                                </td>
                            `;
                            airportList.appendChild(row);
                        });
                    });
            }
        });

        // Delete airport functionality
        function deleteAirport(id) {
            if (confirm('Are you sure you want to delete this airport?')) {
                fetch('../backend/airports.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Airport deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting airport!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

This code includes a premium Tailwind UI design with a specific color palette matching the theme. It also includes session validation, a search bar, and AJAX functionality for fetching and deleting airport records.