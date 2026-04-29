<?php
/**
 * INDEX.PHP - LIST ALL USERS (READ FUNCTIONALITY)
 * 
 * This is the main page that displays all users from the database in a table.
 * This demonstrates the "R" in CRUD - READ
 */

// Include the database configuration file
// This gives us access to the $pdo connection variable
require_once 'config.php';

// SQL query to fetch all users from the database
// SELECT * means "get all columns" from the users table
// ORDER BY id DESC means show newest users first
$sql = "SELECT * FROM users ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();

// Fetch all rows and store them in $users array
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - List All Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📋 User Management System</h1>
        <p class="subtitle">Simple CRUD Application - List All Users</p>
        
        <!-- Add New User Button -->
        <div class="action-buttons">
            <a href="create.php" class="btn btn-primary">➕ Add New User</a>
        </div>
        
        <!-- Success Message Display -->
        <?php if (isset($_GET['message'])): ?>
            <div class="message success">
                <p><?php echo htmlspecialchars($_GET['message']); ?></p>
            </div>
        <?php endif; ?>
        
        <!-- Display Users Table -->
        <?php if (count($users) > 0): ?>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td class="action-buttons-cell">
                                <!-- Edit button - goes to edit.php with user ID -->
                                <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                                <!-- Delete button - goes to delete.php with user ID -->
                                <a href="delete.php?id=<?php echo $user['id']; ?>" 
                                   class="btn btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this user?');">
                                    🗑️ Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <!-- Show message if no users exist -->
            <div class="message info">
                <p>No users found. <a href="create.php">Click here to add your first user!</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
