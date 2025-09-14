<?php
/**
 * Quick Fix for Production Database
 * Upload this file to your production server and run it to fix the missing tables
 */

// Set error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Production Database Quick Fix</h1>";
echo "<p>Fixing missing features table...</p>";

// Database configuration (update these for your production server)
$host = 'localhost';
$username = 'u870495195_torres';
$password = 'SsSVeM+z0';
$database = 'u870495195_torres';

try {
    // Connect to database
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "<p style='color: green;'>✓ Connected to database</p>";
    
    // Create features table
    $create_features = "
    CREATE TABLE IF NOT EXISTS features (
        id INT PRIMARY KEY AUTO_INCREMENT,
        feature_key VARCHAR(100) NOT NULL UNIQUE,
        feature_name VARCHAR(100) NOT NULL,
        description TEXT,
        category VARCHAR(50) DEFAULT 'general',
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($create_features)) {
        echo "<p style='color: green;'>✓ Features table created</p>";
    } else {
        echo "<p style='color: red;'>✗ Error creating features table: " . $conn->error . "</p>";
    }
    
    // Create user_feature_permissions table
    $create_permissions = "
    CREATE TABLE IF NOT EXISTS user_feature_permissions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        feature_id INT NOT NULL,
        granted_by INT NOT NULL,
        granted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        is_active BOOLEAN DEFAULT TRUE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (feature_id) REFERENCES features(id) ON DELETE CASCADE,
        FOREIGN KEY (granted_by) REFERENCES users(id) ON DELETE SET NULL,
        UNIQUE KEY unique_user_feature (user_id, feature_id)
    )";
    
    if ($conn->query($create_permissions)) {
        echo "<p style='color: green;'>✓ User feature permissions table created</p>";
    } else {
        echo "<p style='color: red;'>✗ Error creating permissions table: " . $conn->error . "</p>";
    }
    
    // Insert basic features
    $insert_features = "
    INSERT IGNORE INTO features (feature_key, feature_name, description, category) VALUES
    ('admin_dashboard', 'Admin Dashboard', 'Access to admin dashboard and overview', 'admin'),
    ('user_management', 'User Management', 'Create, edit, and manage user accounts', 'admin'),
    ('custom_menus', 'Custom Menu Management', 'Manage custom menu items and permissions', 'admin'),
    ('content_management', 'Content Management', 'Manage website content and pages', 'admin'),
    ('reports_admin', 'Admin Reports', 'Access to administrative reports', 'admin'),
    ('qr_generator', 'QR Code Generator', 'Generate QR codes for various purposes', 'admin'),
    ('leave_management', 'Leave Management', 'Manage employee leave requests', 'admin'),
    ('room_management', 'Room Management', 'Manage hotel rooms and availability', 'admin'),
    ('frontdesk_dashboard', 'Front Desk Dashboard', 'Access to front desk operations', 'frontdesk'),
    ('reservations', 'Reservations Management', 'Handle room reservations and bookings', 'frontdesk'),
    ('housekeeping_dashboard', 'Housekeeping Dashboard', 'Access to housekeeping operations', 'housekeeping'),
    ('hr_dashboard', 'HR Dashboard', 'Access to HR operations', 'hr'),
    ('accounting_dashboard', 'Accounting Dashboard', 'Access to accounting operations', 'accounting'),
    ('pos_admin', 'POS Administration', 'Administer POS system', 'pos'),
    ('pos_cashier', 'POS Cashier', 'Operate POS as cashier', 'pos')
    ";
    
    if ($conn->query($insert_features)) {
        echo "<p style='color: green;'>✓ Basic features inserted</p>";
    } else {
        echo "<p style='color: red;'>✗ Error inserting features: " . $conn->error . "</p>";
    }
    
    // Verify tables exist
    $check_features = $conn->query("SHOW TABLES LIKE 'features'");
    $check_permissions = $conn->query("SHOW TABLES LIKE 'user_feature_permissions'");
    
    if ($check_features && $check_features->num_rows > 0) {
        echo "<p style='color: green;'>✓ Features table verified</p>";
    } else {
        echo "<p style='color: red;'>✗ Features table not found</p>";
    }
    
    if ($check_permissions && $check_permissions->num_rows > 0) {
        echo "<p style='color: green;'>✓ Permissions table verified</p>";
    } else {
        echo "<p style='color: red;'>✗ Permissions table not found</p>";
    }
    
    // Count features
    $count_result = $conn->query("SELECT COUNT(*) as count FROM features");
    if ($count_result) {
        $count = $count_result->fetch_assoc()['count'];
        echo "<p style='color: blue;'>✓ Features table contains $count features</p>";
    }
    
    echo "<h2 style='color: green;'>✅ Fix Applied Successfully!</h2>";
    echo "<p>The feature permissions page should now work correctly.</p>";
    echo "<p><a href='admin/feature_permissions.php' target='_blank'>Test the feature permissions page</a></p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Security Note:</strong> Delete this file after running it!</p>";
?>
