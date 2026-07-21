**list_aircraft.php**

<?php
// Session validation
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
    <title>Aircraft List</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #2d3748;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #2d3748;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(13, 30, 41, 0.25);
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">Back to Index</a>
        <span class="text-indigo-500 font-bold">Welcome, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php" class="text-red-500 hover:text-red-700">Logout</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl text-slate-900 font-bold mb-4">Aircraft List</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_aircraft.php'">Add New Item</button>
        <div class="search-bar">
            <input type="search" id="search-input" placeholder="Search aircraft...">
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="searchAircraft()">Search</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Model</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="aircraft-list">
                <!-- Aircraft list will be populated here -->
            </tbody>
        </table>
    </div>

    <script>
        // Fetch aircraft list from backend
        async function fetchAircraftList() {
            try {
                const response = await fetch('../backend/aircraft.php', { method: 'GET' });
                const data = await response.json();
                const aircraftList = document.getElementById('aircraft-list');
                data.forEach((aircraft) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${aircraft.id}</td>
                        <td>${aircraft.name}</td>
                        <td>${aircraft.model}</td>
                        <td>
                            <a href="edit_aircraft.php?id=${aircraft.id}" class="text-indigo-500 hover:text-indigo-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteAircraft(${aircraft.id})">Delete</button>
                        </td>
                    `;
                    aircraftList.appendChild(row);
                });
            } catch (error) {
                console.error(error);
            }
        }

        // Search aircraft
        function searchAircraft() {
            const searchInput = document.getElementById('search-input').value;
            const aircraftList = document.getElementById('aircraft-list');
            const rows = aircraftList.children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const nameCell = row.children[1];
                const modelCell = row.children[2];
                if (nameCell.textContent.toLowerCase().includes(searchInput.toLowerCase()) || modelCell.textContent.toLowerCase().includes(searchInput.toLowerCase())) {
                    row.style.display = 'table-row';
                } else {
                    row.style.display = 'none';
                }
            }
        }

        // Delete aircraft
        async function deleteAircraft(id) {
            if (confirm('Are you sure you want to delete this aircraft?')) {
                try {
                    const response = await fetch('../backend/aircraft.php', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                    if (response.ok) {
                        fetchAircraftList();
                    } else {
                        alert('Error deleting aircraft');
                    }
                } catch (error) {
                    console.error(error);
                }
            }
        }

        // Fetch aircraft list on page load
        fetchAircraftList();
    </script>
</body>
</html>

This code uses Tailwind CSS for styling and Fetch API for making AJAX requests to the backend. It also includes session validation to ensure that only authenticated users can access the page. The search bar filters the aircraft list in real-time, and the delete button sends a DELETE request to the backend to delete the selected aircraft.