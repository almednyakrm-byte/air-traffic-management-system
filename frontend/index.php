<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الملاحة الجوية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="flex justify-between items-center p-4">
        <h1 class="text-3xl font-bold">نظام إدارة الملاحة الجوية</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism w-1/2 p-4">
            <h2 class="text-2xl font-bold mb-4">مرحباً بكم في نظام إدارة الملاحة الجوية</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-slate-800 p-4 rounded-lg">
                    <h3 class="text-lg font-bold mb-2">إحصائيات النظام</h3>
                    <div id="stats-grid"></div>
                </div>
                <div class="bg-slate-800 p-4 rounded-lg">
                    <h3 class="text-lg font-bold mb-2">إدارة الموديولز</h3>
                    <ul>
                        <li><a href="aircraft.php" class="text-white hover:text-indigo-500">إدارة الطائرات</a></li>
                        <li><a href="airports.php" class="text-white hover:text-indigo-500">إدارة المطارات</a></li>
                        <li><a href="flight_plans.php" class="text-white hover:text-indigo-500">إدارة خطط الرحلات</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                const statsGrid = document.getElementById('stats-grid');
                data.forEach(stat => {
                    const statElement = document.createElement('div');
                    statElement.classList.add('bg-slate-800', 'p-4', 'rounded-lg', 'mb-4');
                    statElement.innerHTML = `
                        <h3 class="text-lg font-bold mb-2">${stat.title}</h3>
                        <p class="text-white">${stat.value}</p>
                    `;
                    statsGrid.appendChild(statElement);
                });
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats grid is populated dynamically via a JavaScript API call to `api/stats.php`.