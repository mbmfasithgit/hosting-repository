<?php
/**
 * CREATE.PHP - CREATE NEW USER FORM
 * 
 * This page displays a form for creating a new user.
 * This demonstrates the "C" in CRUD - CREATE (the form part)
 */

// No database connection needed here - we're just showing a form
// The form will submit to store.php which will handle the database insertion
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>➕ Create New User</h1>
        <p class="subtitle">Fill in the form below to add a new user to the database</p>
        
        <!-- Back to list button -->
        <div class="action-buttons">
            <a href="index.php" class="btn btn-secondary">← Back to User List</a>
        </div>
        
        <!-- Create User Form -->
        <div class="form-container">
            <form action="store.php" method="POST">
                <!-- Name Field -->
                <div class="form-group">
                    <label for="name">Full Name: <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required 
                        placeholder="Enter full name"
                        class="form-control"
                    >
                    <small>Example: John Doe</small>
                </div>
                
                <!-- Email Field -->
                <div class="form-group">
                    <label for="email">Email Address: <span class="required">*</span></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required 
                        placeholder="Enter email address"
                        class="form-control"
                    >
                    <small>Example: john@example.com</small>
                </div>
                
                <!-- Phone Field -->
                <div class="form-group">
                    <label for="phone">Phone Number: <span class="required">*</span></label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        required 
                        placeholder="Enter phone number"
                        class="form-control"
                    >
                    <small>Example: +1234567890</small>
                </div>
                
                <!-- Submit Button -->
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">💾 Save User</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
        
        <!-- EXPLANATION FOR BEGINNERS -->
        <div class="explanation-box">
            <h3>📚 How This Form Works:</h3>
            <ol>
                <li><strong>User fills out the form</strong> - Name, Email, Phone</li>
                <li><strong>User clicks "Save User"</strong> - This submits the form</li>
                <li><strong>Form data is sent</strong> - The data goes to <code>store.php</code> (see method="POST")</li>
                <li><strong>store.php processes it</strong> - It inserts the data into the database</li>
                <li><strong>User is redirected</strong> - Back to the list page to see the new user</li>
            </ol>
        </div>
    </div>
</body>
</html>
