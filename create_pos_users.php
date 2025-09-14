<?php
// Create POS Users for Production Database
// Run this script to create POS admin and cashier users

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>👥 Create POS System Users</h2>";
echo "<style>body{font-family:Arial,sans-serif;margin:20px;} .success{color:green;} .error{color:red;} .warning{color:orange;} .info{color:blue;}</style>";

// Production database settings
$host = 'localhost';
$user = 'u870495195_torres';
$pass = 'SsSVeM+z0';
$dbname = 'u870495195_torres';

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if ($conn->connect_error) {
        die("<p class='error'>Connection failed: " . $conn->connect_error . "</p>");
    }
    
    echo "<p class='success'>✓ Connected to production database</p>";
    
    // POS users to create
    $pos_users = [
        [
            'username' => 'pos_admin',
            'password' => 'posadmin123',
            'email' => 'pos.admin@torres.com',
            'role' => 'pos_admin',
            'first_name' => 'POS',
            'last_name' => 'Administrator'
        ],
        [
            'username' => 'cashier1',
            'password' => 'cashier123',
            'email' => 'cashier1@torres.com',
            'role' => 'pos_cashier',
            'first_name' => 'Cashier',
            'last_name' => 'One'
        ],
        [
            'username' => 'cashier2',
            'password' => 'cashier123',
            'email' => 'cashier2@torres.com',
            'role' => 'pos_cashier',
            'first_name' => 'Cashier',
            'last_name' => 'Two'
        ]
    ];
    
    foreach ($pos_users as $user_data) {
        // Check if user already exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check_stmt->bind_param("s", $user_data['username']);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing user
            $update_stmt = $conn->prepare("UPDATE users SET password = ?, email = ?, role = ?, first_name = ?, last_name = ? WHERE username = ?");
            $update_stmt->bind_param("ssssss", 
                $user_data['password'], 
                $user_data['email'], 
                $user_data['role'], 
                $user_data['first_name'], 
                $user_data['last_name'], 
                $user_data['username']
            );
            
            if ($update_stmt->execute()) {
                echo "<p class='success'>✓ Updated user: {$user_data['username']} ({$user_data['role']})</p>";
            } else {
                echo "<p class='error'>✗ Failed to update user {$user_data['username']}: " . $conn->error . "</p>";
            }
        } else {
            // Create new user
            $insert_stmt = $conn->prepare("INSERT INTO users (username, password, email, role, first_name, last_name) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("ssssss", 
                $user_data['username'], 
                $user_data['password'], 
                $user_data['email'], 
                $user_data['role'], 
                $user_data['first_name'], 
                $user_data['last_name']
            );
            
            if ($insert_stmt->execute()) {
                echo "<p class='success'>✓ Created user: {$user_data['username']} ({$user_data['role']})</p>";
            } else {
                echo "<p class='error'>✗ Failed to create user {$user_data['username']}: " . $conn->error . "</p>";
            }
        }
    }
    
    // Display login credentials
    echo "<h3>🔑 POS Login Credentials:</h3>";
    echo "<div style='background:#f5f5f5;padding:15px;border-radius:5px;'>";
    echo "<h4>POS Administrator:</h4>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> pos_admin</li>";
    echo "<li><strong>Password:</strong> posadmin123</li>";
    echo "<li><strong>Access:</strong> Full POS management, inventory, reports</li>";
    echo "</ul>";
    
    echo "<h4>POS Cashiers:</h4>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> cashier1 | <strong>Password:</strong> cashier123</li>";
    echo "<li><strong>Username:</strong> cashier2 | <strong>Password:</strong> cashier123</li>";
    echo "<li><strong>Access:</strong> Sales transactions, RFID payments</li>";
    echo "</ul>";
    echo "</div>";
    
    // Verify user roles
    echo "<h3>👤 Verifying User Roles:</h3>";
    $roles_query = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
    $roles_result = $conn->query($roles_query);
    
    if ($roles_result) {
        while ($role_data = $roles_result->fetch_assoc()) {
            echo "<p class='info'>• {$role_data['role']}: {$role_data['count']} user(s)</p>";
        }
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li><a href='setup_pos_tables.php'>Setup POS Tables</a> (if not done yet)</li>";
echo "<li><a href='pos_admin/dashboard.php'>Test POS Admin Login</a></li>";
echo "<li><a href='pos_cashier/dashboard.php'>Test Cashier Login</a></li>";
echo "<li><a href='login.php'>Go to Main Login</a></li>";
echo "</ol>";
echo "<p><strong>SECURITY NOTE:</strong> Change these default passwords after first login!</p>";
echo "<p><strong>IMPORTANT:</strong> Delete this file after running for security!</p>";
?>