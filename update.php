<?php
/**
 * UPDATE.PHP - UPDATE USER IN DATABASE
 * 
 * This file receives the form data from edit.php and updates the user in the database.
 * This demonstrates the "U" in CRUD - UPDATE (the action part)
 */

// Include the database configuration file
require_once 'config.php';

// Check if the form was submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data and sanitize it
    $id = $_POST['id'];  // User ID (from hidden field in edit.php)
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    // Validate that all fields are filled
    if (empty($id) || empty($name) || empty($email) || empty($phone)) {
        die("Error: All fields are required!");
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format!");
    }
    
    // SQL UPDATE query using prepared statement
    // UPDATE users SET ... WHERE id = :id means "update the record where ID matches"
    $sql = "UPDATE users SET name = :name, email = :email, phone = :phone WHERE id = :id";
    
    // Prepare the SQL statement
    $stmt = $pdo->prepare($sql);
    
    // Bind parameters (replace placeholders with actual values)
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    
    // Execute the query (actually update the data)
    try {
        $stmt->execute();
        
        // If successful, redirect back to index.php
        // The user will see the updated information in the list
        header("Location: index.php?message=User updated successfully!");
        exit();
        
    } catch(PDOException $e) {
        // If there's an error, show error message
        die("Error: " . $e->getMessage());
    }
    
} else {
    // If someone tries to access this file directly (not from form), redirect to index.php
    header("Location: index.php");
    exit();
}

// EXPLANATION:
// 1. This file receives POST data from edit.php form (including the user ID)
// 2. It validates the data (checks if empty, checks email format)
// 3. It uses a prepared statement to safely update data in database
// 4. UPDATE query changes only the record with matching ID
// 5. If successful, redirects to index.php to show the updated user
// 6. If error, shows error message
?>
