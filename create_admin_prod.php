<?php
// Create Admin User for Production Database
// Run this script once to create an admin user

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>Create Admin User for Production</h2>";

// Production database settings
$host = 'localhost';
$user = 'u870495195_torres';
$pass = 'SsSVeM+z0';
$dbname = 'u870495195_torres';

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if ($conn->connect_error) {
        die("<p style='color: red;'>Connection failed: " . $conn->connect_error . "</p>");
    }
    
    echo "<p style='color: green;'>✓ Connected to production database</p>";
    
    // Check if admin user already exists
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = 'admin'");
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update existing admin user
        $update_stmt = $conn->prepare("UPDATE users SET password = 'admin123' WHERE username = 'admin'");
        if ($update_stmt->execute()) {
            echo "<p style='color: green;'>✓ Admin user password updated successfully!</p>";
            echo "<p><strong>Login credentials:</strong></p>";
            echo "<ul>";
            echo "<li>Username: admin</li>";
            echo "<li>Password: admin123</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>✗ Failed to update admin user: " . $conn->error . "</p>";
        }
    } else {
        // Create new admin user
        $insert_stmt = $conn->prepare("INSERT INTO users (username, password, email, role, first_name, last_name) VALUES (?, ?, ?, ?, ?, ?)");
        $username = 'admin';
        $password = 'admin123';
        $email = 'admin@torres.com';
        $role = 'admin';
        $first_name = 'Admin';
        $last_name = 'User';
        
        $insert_stmt->bind_param("ssssss", $username, $password, $email, $role, $first_name, $last_name);
        
        if ($insert_stmt->execute()) {
            echo "<p style='color: green;'>✓ Admin user created successfully!</p>";
            echo "<p><strong>Login credentials:</strong></p>";
            echo "<ul>";
            echo "<li>Username: admin</li>";
            echo "<li>Password: admin123</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>✗ Failed to create admin user: " . $conn->error . "</p>";
        }
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>IMPORTANT:</strong> Delete this file after running for security!</p>";
echo "<p><a href='login.php'>Go to Login Page</a></p>";
?>