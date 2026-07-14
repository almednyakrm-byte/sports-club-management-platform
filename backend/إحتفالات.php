<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON body or POST
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

// Define database table name
$tableName = 'إحتفالات';

// Define allowed fields for CRUD operations
$allowedFields = array('id', 'name', 'date', 'description');

// Validate and sanitize input data
foreach ($allowedFields as $field) {
    if (!isset($input[$field])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    $input[$field] = filter_var($input[$field], FILTER_SANITIZE_STRING);
}

// Handle CRUD operations
if (isset($input['action'])) {
    switch ($input['action']) {
        case 'get':
            // GET all records
            $stmt = $pdo->prepare("SELECT * FROM $tableName");
            $stmt->execute();
            $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            echo json_encode($records);
            break;
        case 'getById':
            // GET record by ID
            $stmt = $pdo->prepare("SELECT * FROM $tableName WHERE id = :id");
            $stmt->bindParam(':id', $input['id']);
            $stmt->execute();
            $record = $stmt->fetch(PDO::FETCH_ASSOC);
            http_response_code(200);
            echo json_encode($record);
            break;
        case 'create':
            // CREATE new record
            if ($_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }
            $stmt = $pdo->prepare("INSERT INTO $tableName (name, date, description) VALUES (:name, :date, :description)");
            $stmt->bindParam(':name', $input['name']);
            $stmt->bindParam(':date', $input['date']);
            $stmt->bindParam(':description', $input['description']);
            $stmt->execute();
            http_response_code(201);
            echo json_encode(array('message' => 'Record created successfully'));
            break;
        case 'update':
            // UPDATE existing record
            if ($_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }
            $stmt = $pdo->prepare("UPDATE $tableName SET name = :name, date = :date, description = :description WHERE id = :id");
            $stmt->bindParam(':id', $input['id']);
            $stmt->bindParam(':name', $input['name']);
            $stmt->bindParam(':date', $input['date']);
            $stmt->bindParam(':description', $input['description']);
            $stmt->execute();
            http_response_code(200);
            echo json_encode(array('message' => 'Record updated successfully'));
            break;
        case 'delete':
            // DELETE existing record
            if ($_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }
            $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
            $stmt->bindParam(':id', $input['id']);
            $stmt->execute();
            http_response_code(200);
            echo json_encode(array('message' => 'Record deleted successfully'));
            break;
        default:
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            break;
    }
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
}



// Set HTTP headers
header('Content-Type: application/json');