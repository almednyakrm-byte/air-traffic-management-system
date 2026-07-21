<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/aircraft' => array('GET' => 'listAircraft', 'POST' => 'createAircraft'),
    '/aircraft/:id' => array('GET' => 'getAircraft', 'PUT' => 'updateAircraft', 'DELETE' => 'deleteAircraft')
);

// Define allowed roles for each route
$roles = array(
    '/aircraft' => array('GET' => 'user', 'POST' => 'user'),
    '/aircraft/:id' => array('GET' => 'user', 'PUT' => 'admin', 'DELETE' => 'admin')
);

// Check if route is valid
if (!isset($routes[$_SERVER['REQUEST_URI']])) {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Not Found'));
    exit;
}

// Get route and method
$route = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Check if user has permission to access route
if (!isset($roles[$route][$method]) || $roles[$route][$method] != $_SESSION['role']) {
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Call corresponding function
$function = $routes[$route][$method];
$function();

// Functions
function listAircraft() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM aircraft');
    $stmt->execute();
    $aircraft = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($aircraft);
}

function createAircraft() {
    global $pdo;
    // Validate input
    if (!isset($input['name']) || !isset($input['model']) || !isset($input['year'])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $model = htmlspecialchars($input['model']);
    $year = htmlspecialchars($input['year']);
    
    // Insert data
    $stmt = $pdo->prepare('INSERT INTO aircraft (name, model, year) VALUES (:name, :model, :year)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':model', $model);
    $stmt->bindParam(':year', $year);
    $stmt->execute();
    
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Aircraft created successfully'));
}

function getAircraft() {
    global $pdo;
    $id = $_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM aircraft WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $aircraft = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$aircraft) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Not Found'));
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($aircraft);
}

function updateAircraft() {
    global $pdo;
    $id = $_GET['id'];
    // Validate input
    if (!isset($input['name']) || !isset($input['model']) || !isset($input['year'])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $model = htmlspecialchars($input['model']);
    $year = htmlspecialchars($input['year']);
    
    // Update data
    $stmt = $pdo->prepare('UPDATE aircraft SET name = :name, model = :model, year = :year WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':model', $model);
    $stmt->bindParam(':year', $year);
    $stmt->execute();
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Aircraft updated successfully'));
}

function deleteAircraft() {
    global $pdo;
    $id = $_GET['id'];
    $stmt = $pdo->prepare('DELETE FROM aircraft WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Aircraft deleted successfully'));
}