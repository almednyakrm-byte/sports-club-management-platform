<?php

// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Define a function to handle user registration
function registerUser($username, $email, $password) {
    // Prepare the SQL query to insert a new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    
    // Hash the password using password_hash() for secure storage
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Bind the input parameters to the prepared statement
    $stmt->bind_param("sss", $username, $email, $hashedPassword);
    
    // Execute the query
    $stmt->execute();
    
    // Close the prepared statement
    $stmt->close();
}

// Define a function to handle user login
function loginUser($username, $password) {
    // Prepare the SQL query to select a user by username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    
    // Bind the input parameter to the prepared statement
    $stmt->bind_param("s", $username);
    
    // Execute the query
    $stmt->execute();
    
    // Bind the result to a variable
    $stmt->bind_result($user_id, $username, $email, $hashed_password);
    
    // Fetch the result
    $stmt->fetch();
    
    // Close the prepared statement
    $stmt->close();
    
    // Check if the user exists and the password is correct
    if ($stmt->num_rows > 0 && password_verify($password, $hashed_password)) {
        // If the password is correct, start a new session and set the user ID
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        return true;
    } else {
        return false;
    }
}

// Define a function to handle user logout
function logoutUser() {
    // Destroy the session to log out the user
    session_destroy();
}

// Define a function to check the current session status
function checkSessionStatus() {
    // Check if the user is logged in
    if (isset($_SESSION['user_id'])) {
        return true;
    } else {
        return false;
    }
}

// Handle AJAX requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
    // Check the request method
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Check the session status
        $response = array('status' => checkSessionStatus());
        echo json_encode($response);
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Check the action
        if (isset($_POST['action']) && $_POST['action'] === 'login') {
            // Login the user
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
            $response = array('status' => loginUser($username, $password));
            echo json_encode($response);
        } elseif (isset($_POST['action']) && $_POST['action'] === 'register') {
            // Register the user
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
            $response = array('status' => registerUser($username, $email, $password));
            echo json_encode($response);
        }
    }
} else {
    // Handle non-AJAX requests
    if (isset($_POST['action']) && $_POST['action'] === 'login') {
        // Login the user
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
        $response = array('status' => loginUser($username, $password));
        echo json_encode($response);
    } elseif (isset($_POST['action']) && $_POST['action'] === 'register') {
        // Register the user
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
        $response = array('status' => registerUser($username, $email, $password));
        echo json_encode($response);
    }
}

// Logout the user if the action is logout
if (isset($_POST['action']) && $_POST['action'] === 'logout') {
    logoutUser();
}