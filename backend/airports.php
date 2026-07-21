<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (isset($_SESSION['role']) && $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Validate input data
if (!$input) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Validate required fields
if (!isset($input['name']) || !isset($input['city']) || !isset($input['country'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Missing required fields'));
    exit;
}

// Sanitize input data
$input['name'] = htmlspecialchars($input['name']);
$input['city'] = htmlspecialchars($input['city']);
$input['country'] = htmlspecialchars($input['country']);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    try {
        // Prepare SELECT query
        $stmt = $pdo->prepare('SELECT * FROM airports');
        $stmt->execute();
        $airports = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($airports);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    try {
        // Prepare SELECT query
        $stmt = $pdo->prepare('SELECT * FROM airports WHERE id = :id');
        $stmt->bindParam(':id', $_GET['id']);
        $stmt->execute();
        $airport = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($airport) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($airport);
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Not found'));
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_count') {
    try {
        // Prepare SELECT query
        $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM airports');
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($count);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    try {
        // Prepare INSERT query
        $stmt = $pdo->prepare('INSERT INTO airports (name, city, country) VALUES (:name, :city, :country)');
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':city', $input['city']);
        $stmt->bindParam(':country', $input['country']);
        $stmt->execute();
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Airport created successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    try {
        // Prepare UPDATE query
        $stmt = $pdo->prepare('UPDATE airports SET name = :name, city = :city, country = :country WHERE id = :id');
        $stmt->bindParam(':id', $_GET['id']);
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':city', $input['city']);
        $stmt->bindParam(':country', $input['country']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Airport updated successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    try {
        // Prepare DELETE query
        $stmt = $pdo->prepare('DELETE FROM airports WHERE id = :id');
        $stmt->bindParam(':id', $_GET['id']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Airport deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}