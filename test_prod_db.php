<?php
// Production Database Test Script
// This script tests the production database connection

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>Production Database Connection Test</h2>";

// Production database settings
$host = 'localhost';
$user = 'u870495195_torres';
$pass = 'SsSVeM+z0';
$dbname = 'u870495195_torres';

echo "<p>Testing connection to: $host</p>";
echo "<p>Database: $dbname</p>";
echo "<p>User: $user</p>";

// Test mysqli connection
echo "<h3>Testing MySQLi Connection:</h3>";
try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if ($conn->connect_error) {
        echo "<p style='color: red;'>MySQLi Connection FAILED: " . $conn->connect_error . "</p>";
    } else {
        echo "<p style='color: green;'>✓ MySQLi Connection successful!</p>";
        
        // Test query
        $result = $conn->query("SELECT COUNT(*) as count FROM users");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "<p style='color: green;'>✓ Users table accessible - Found {$row['count']} users</p>";
            
            // Check for admin users
            $admin_result = $conn->query("SELECT username, role FROM users WHERE role = 'admin'");
            if ($admin_result && $admin_result->num_rows > 0) {
                echo "<p style='color: green;'>✓ Admin users found:</p>";
                echo "<ul>";
                while ($admin = $admin_result->fetch_assoc()) {
                    echo "<li>{$admin['username']} ({$admin['role']})</li>";
                }
                echo "</ul>";
            } else {
                echo "<p style='color: orange;'>⚠ No admin users found</p>";
            }
        } else {
            echo "<p style='color: red;'>✗ Cannot query users table: " . $conn->error . "</p>";
        }
        $conn->close();
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>MySQLi Exception: " . $e->getMessage() . "</p>";
}

// Test PDO connection
echo "<h3>Testing PDO Connection:</h3>";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✓ PDO Connection successful!</p>";
    
    // Test landing_content table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM landing_content");
    $count = $stmt->fetch()['count'];
    echo "<p style='color: green;'>✓ Landing content table accessible - Found $count records</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>PDO Connection FAILED: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Note:</strong> Delete this file after testing for security!</p>";
?>