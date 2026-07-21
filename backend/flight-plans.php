<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/flight-plans' => 'list',
    '/flight-plans/create' => 'create',
    '/flight-plans/:id' => 'read',
    '/flight-plans/:id/edit' => 'edit',
    '/flight-plans/:id/delete' => 'delete'
);

// Get route parameters
$uri = $_SERVER['REQUEST_URI'];
$parts = explode('/', $uri);
$route = $parts[1];

// Route handler
$handler = function($route, $input) use ($db) {
    switch ($route) {
        case 'list':
            return listFlightPlans($db);
        case 'create':
            return createFlightPlan($db, $input);
        case 'read':
            return readFlightPlan($db, $input['id']);
        case 'edit':
            return editFlightPlan($db, $input['id'], $input);
        case 'delete':
            return deleteFlightPlan($db, $input['id']);
        default:
            http_response_code(404);
            echo json_encode(array('error' => 'Not Found'));
            exit;
    }
};

// Route dispatcher
if (isset($routes[$route])) {
    $handler($routes[$route], $input);
} else {
    $handler($route, $input);
}

// Helper functions
function listFlightPlans($db) {
    $stmt = $db->prepare('SELECT * FROM flight_plans');
    $stmt->execute();
    $flightPlans = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($flightPlans);
}

function createFlightPlan($db, $input) {
    // Validate input
    if (!isset($input['name']) || !isset($input['departure']) || !isset($input['arrival'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $name = $db->quote($input['name']);
    $departure = $db->quote($input['departure']);
    $arrival = $db->quote($input['arrival']);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Insert data
    $stmt = $db->prepare('INSERT INTO flight_plans (name, departure, arrival) VALUES (:name, :departure, :arrival)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':departure', $departure);
    $stmt->bindParam(':arrival', $arrival);
    $stmt->execute();

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Flight plan created successfully'));
}

function readFlightPlan($db, $id) {
    $stmt = $db->prepare('SELECT * FROM flight_plans WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $flightPlan = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$flightPlan) {
        http_response_code(404);
        echo json_encode(array('error' => 'Not Found'));
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($flightPlan);
}

function editFlightPlan($db, $id, $input) {
    // Validate input
    if (!isset($input['name']) || !isset($input['departure']) || !isset($input['arrival'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $name = $db->quote($input['name']);
    $departure = $db->quote($input['departure']);
    $arrival = $db->quote($input['arrival']);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Update data
    $stmt = $db->prepare('UPDATE flight_plans SET name = :name, departure = :departure, arrival = :arrival WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':departure', $departure);
    $stmt->bindParam(':arrival', $arrival);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Flight plan updated successfully'));
}

function deleteFlightPlan($db, $id) {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete data
    $stmt = $db->prepare('DELETE FROM flight_plans WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Flight plan deleted successfully'));
}