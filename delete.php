<?php
/**
 * DELETE.PHP - DELETE USER FROM DATABASE
 * 
 * This file deletes a user from the database based on the ID from the URL.
 * This demonstrates the "D" in CRUD - DELETE
 */

// Include the database configuration file
require_once 'config.php';

// Get the user ID from the URL parameter (e.g., delete.php?id=1)
// If no ID is provided, show an error
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: User ID is required!");
}

$id = $_GET['id'];

// Optional: First check if the user exists
// This is not required, but it's good practice
$checkSql = "SELECT * FROM users WHERE id = :id";
$checkStmt = $pdo->prepare($checkSql);
$checkStmt->bindParam(':id', $id, PDO::PARAM_INT);
$checkStmt->execute();

if (!$checkStmt->fetch()) {
    die("Error: User not found!");
}

// SQL DELETE query using prepared statement
// DELETE FROM users WHERE id = :id means "delete the record where ID matches"
$sql = "DELETE FROM users WHERE id = :id";

// Prepare the SQL statement
$stmt = $pdo->prepare($sql);

// Bind the ID parameter
$stmt->bindParam(':id', $id, PDO::PARAM_INT);

// Execute the query (actually delete the data)
try {
    $stmt->execute();
    
    // If successful, redirect back to index.php
    // The deleted user will no longer appear in the list
    header("Location: index.php?message=User deleted successfully!");
    exit();
    
} catch(PDOException $e) {
    // If there's an error, show error message
    die("Error: " . $e->getMessage());
}

// EXPLANATION:
// 1. This file receives user ID from URL parameter (delete.php?id=1)
// 2. It optionally checks if the user exists
// 3. It uses a prepared statement to safely delete the record
// 4. DELETE query removes the record where ID matches
// 5. If successful, redirects to index.php (user will be gone from list)
// 6. If error, shows error message
//
// SECURITY NOTE:
// In a real application, you might want to add additional security:
// - Require user authentication (login)
// - Ask for confirmation before deleting (we do this with JavaScript in index.php)
// - Log who deleted what
?>
