<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define allowed roles for each operation
$allowedRoles = [
    'GET' => ['user'],
    'POST' => ['user'],
    'PUT' => ['admin'],
    'DELETE' => ['admin']
];

// Check if user has permission for the requested operation
if (isset($input['operation']) && isset($allowedRoles[$input['operation']])) {
    if (!in_array($_SESSION['user_role'], $allowedRoles[$input['operation']])) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Handle GET request
if (isset($input['operation']) && $input['operation'] == 'GET') {
    try {
        // Validate input parameters
        if (!isset($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }

        // Sanitize input parameters
        $id = intval($input['id']);

        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM فعاليات WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Fetch result
        $result = $stmt->fetch();

        // Return result
        if ($result) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($result);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
    }
}

// Handle POST request
if (isset($input['operation']) && $input['operation'] == 'POST') {
    try {
        // Validate input parameters
        if (!isset($input['name']) || !isset($input['description'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }

        // Sanitize input parameters
        $name = trim($input['name']);
        $description = trim($input['description']);

        // Prepare SQL query
        $stmt = $pdo->prepare('INSERT INTO فعاليات (name, description) VALUES (:name, :description)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->execute();

        // Return result
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
    }
}

// Handle PUT request
if (isset($input['operation']) && $input['operation'] == 'PUT') {
    try {
        // Validate input parameters
        if (!isset($input['id']) || !isset($input['name']) || !isset($input['description'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }

        // Sanitize input parameters
        $id = intval($input['id']);
        $name = trim($input['name']);
        $description = trim($input['description']);

        // Prepare SQL query
        $stmt = $pdo->prepare('UPDATE فعاليات SET name = :name, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->execute();

        // Return result
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
    }
}

// Handle DELETE request
if (isset($input['operation']) && $input['operation'] == 'DELETE') {
    try {
        // Validate input parameters
        if (!isset($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }

        // Sanitize input parameters
        $id = intval($input['id']);

        // Prepare SQL query
        $stmt = $pdo->prepare('DELETE FROM فعاليات WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        // Return result
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
    }
}