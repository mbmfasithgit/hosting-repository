<?php
/**
 * DATABASE CONFIGURATION FILE
 * 
 * This file contains the connection settings to connect to your MySQL database.
 * Think of this as the "address" and "password" to access your database.
 */

// Database connection settings
// These values are used to connect to your MySQL database
$host = 'localhost';        // The location of your database (localhost = your computer)
$dbname = 'crud_app';       // The name of your database (you'll create this in phpMyAdmin)
$username = 'root';         // Default MySQL username (usually 'root' in XAMPP/WAMP)
$password = '';             // Default MySQL password (usually empty in XAMPP/WAMP)

// Create connection using PDO (PHP Data Objects)
// PDO is a secure way to connect to databases in PHP
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set error mode to exception (this helps us catch errors)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array (returns data as ['column' => 'value'])
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // If connection is successful, this won't display anything
    // If connection fails, it will show an error message
    
} catch(PDOException $e) {
    // If connection fails, show this error message
    die("Connection failed: " . $e->getMessage());
}

// WHAT IS THIS FILE?
// This file is like a "key" that opens the door to your database.
// Other PHP files will "include" this file to use the $pdo connection.
?>
