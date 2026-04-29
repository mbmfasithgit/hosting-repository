<?php
/**
 * EDIT.PHP - EDIT USER FORM
 * 
 * This page displays a form pre-filled with existing user data for editing.
 * This demonstrates the "U" in CRUD - UPDATE (the form part)
 */

// Include the database configuration file
require_once 'config.php';

// Get the user ID from the URL parameter (e.g., edit.php?id=1)
// If no ID is provided, show an error
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: User ID is required!");
}

$id = $_GET['id'];

// SQL query to fetch the user data by ID
$sql = "SELECT * FROM users WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

// Fetch the user data
$user = $stmt->fetch();

// If user doesn't exist, show error
if (!$user) {
    die("Error: User not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>✏️ Edit User</h1>
        <p class="subtitle">Update user information below</p>
        
        <!-- Back to list button -->
        <div class="action-buttons">
            <a href="index.php" class="btn btn-secondary">← Back to User List</a>
        </div>
        
        <!-- Edit User Form -->
        <div class="form-container">
            <form action="update.php" method="POST">
                <!-- Hidden field to send user ID (not visible to user but needed for update) -->
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
                
                <!-- Name Field (pre-filled with existing data) -->
                <div class="form-group">
                    <label for="name">Full Name: <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="<?php echo htmlspecialchars($user['name']); ?>"
                        required 
                        placeholder="Enter full name"
                        class="form-control"
                    >
                    <small>Example: John Doe</small>
                </div>
                
                <!-- Email Field (pre-filled with existing data) -->
                <div class="form-group">
                    <label for="email">Email Address: <span class="required">*</span></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo htmlspecialchars($user['email']); ?>"
                        required 
                        placeholder="Enter email address"
                        class="form-control"
                    >
                    <small>Example: john@example.com</small>
                </div>
                
                <!-- Phone Field (pre-filled with existing data) -->
                <div class="form-group">
                    <label for="phone">Phone Number: <span class="required">*</span></label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        value="<?php echo htmlspecialchars($user['phone']); ?>"
                        required 
                        placeholder="Enter phone number"
                        class="form-control"
                    >
                    <small>Example: +1234567890</small>
                </div>
                
                <!-- Submit Button -->
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">💾 Update User</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
        
        <!-- EXPLANATION FOR BEGINNERS -->
        <div class="explanation-box">
            <h3>📚 How This Edit Form Works:</h3>
            <ol>
                <li><strong>Page loads with user ID</strong> - From URL: edit.php?id=1</li>
                <li><strong>Data is fetched</strong> - Gets existing user data from database</li>
                <li><strong>Form is pre-filled</strong> - Shows current name, email, phone</li>
                <li><strong>User edits fields</strong> - Changes the information they want</li>
                <li><strong>Form submits to update.php</strong> - With updated data + user ID</li>
                <li><strong>update.php saves changes</strong> - Updates the database record</li>
            </ol>
        </div>
    </div>
</body>
</html>
