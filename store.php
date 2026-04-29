<?php
/**
 * STORE.PHP - SAVE NEW USER TO DATABASE
 * 
 * This file receives the form data from create.php and saves it to the database.
 * This demonstrates the "C" in CRUD - CREATE (the action part)
 */

// Include the database configuration file
require_once 'config.php';

// Check if the form was submitted using POST method
// This prevents direct access to this file without form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data and sanitize it
    // trim() removes extra spaces from beginning and end
    // htmlspecialchars() prevents XSS attacks (security)
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    // Validate that all fields are filled
    // (The HTML form also has 'required' attribute, but this is double-checking)
    if (empty($name) || empty($email) || empty($phone)) {
        die("Error: All fields are required!");
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format!");
    }
    
    // SQL INSERT query using prepared statement
    // :name, :email, :phone are placeholders that will be replaced with actual values
    // This prevents SQL injection attacks (security)
    $sql = "INSERT INTO users (name, email, phone) VALUES (:name, :email, :phone)";
    
    // Prepare the SQL statement
    $stmt = $pdo->prepare($sql);
    
    // Bind parameters (replace placeholders with actual values)
    // PDO::PARAM_STR means the value is a string
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    
    // Execute the query (actually insert the data)
    try {
        $stmt->execute();
        
        // If successful, redirect back to index.php
        // The user will see the new user in the list
        header("Location: index.php?message=User created successfully!");
        exit();
        
    } catch(PDOException $e) {
        // If there's an error (like duplicate email), show error message
        die("Error: " . $e->getMessage());
    }
    
} else {
    // If someone tries to access this file directly (not from form), redirect to create.php
    header("Location: create.php");
    exit();
}

// EXPLANATION:
// 1. This file receives POST data from create.php form
// 2. It validates the data (checks if empty, checks email format)
// 3. It uses a prepared statement to safely insert data into database
// 4. If successful, redirects to index.php to show the new user
// 5. If error, shows error message
?>
