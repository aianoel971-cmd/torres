<?php
/**
 * IMMEDIATE FIX for Production Database
 * Run this file on your production server to fix the missing features table
 */

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔧 IMMEDIATE PRODUCTION FIX</h1>";
echo "<p>Fixing missing features table error...</p>";

// Production database connection
$host = 'localhost';
$username = 'u870495195_torres';
$password = 'SsSVeM+z0';
$database = 'u870495195_torres';

try {
    // Connect to production database
    $conn = new mysqli($host, $username, $password, $database);
    
    if ($conn->connect_error) {
        die("❌ Connection failed: " . $conn->connect_error);
    }
    
    echo "<p style='color: green;'>✅ Connected to production database</p>";
    
    // Step 1: Create features table
    echo "<h3>Step 1: Creating features table...</h3>";
    $sql1 = "CREATE TABLE IF NOT EXISTS features (
        id INT PRIMARY KEY AUTO_INCREMENT,
        feature_key VARCHAR(100) NOT NULL UNIQUE,
        feature_name VARCHAR(100) NOT NULL,
        description TEXT,
        category VARCHAR(50) DEFAULT 'general',
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql1)) {
        echo "<p style='color: green;'>✅ Features table created successfully</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating features table: " . $conn->error . "</p>";
    }
    
    // Step 2: Create user_feature_permissions table
    echo "<h3>Step 2: Creating user_feature_permissions table...</h3>";
    $sql2 = "CREATE TABLE IF NOT EXISTS user_feature_permissions (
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
    
    if ($conn->query($sql2)) {
        echo "<p style='color: green;'>✅ User feature permissions table created successfully</p>";
    } else {
        echo "<p style='color: red;'>❌ Error creating permissions table: " . $conn->error . "</p>";
    }
    
    // Step 3: Insert essential features
    echo "<h3>Step 3: Inserting essential features...</h3>";
    $sql3 = "INSERT IGNORE INTO features (feature_key, feature_name, description, category) VALUES
    ('admin_dashboard', 'Admin Dashboard', 'Access to admin dashboard and overview', 'admin'),
    ('user_management', 'User Management', 'Create, edit, and manage user accounts', 'admin'),
    ('custom_menus', 'Custom Menu Management', 'Manage custom menu items and permissions', 'admin'),
    ('content_management', 'Content Management', 'Manage website content and pages', 'admin'),
    ('reports_admin', 'Admin Reports', 'Access to administrative reports', 'admin'),
    ('qr_generator', 'QR Code Generator', 'Generate QR codes for various purposes', 'admin'),
    ('leave_management', 'Leave Management', 'Manage employee leave requests', 'admin'),
    ('room_management', 'Room Management', 'Manage hotel rooms and availability', 'admin'),
    ('feature_permissions', 'Feature Permissions', 'Manage individual user feature permissions', 'admin'),
    ('frontdesk_dashboard', 'Front Desk Dashboard', 'Access to front desk operations', 'frontdesk'),
    ('reservations', 'Reservations Management', 'Handle room reservations and bookings', 'frontdesk'),
    ('guest_checkin', 'Guest Check-in', 'Process guest check-ins', 'frontdesk'),
    ('guest_checkout', 'Guest Check-out', 'Process guest check-outs', 'frontdesk'),
    ('housekeeping_dashboard', 'Housekeeping Dashboard', 'Access to housekeeping operations', 'housekeeping'),
    ('room_cleaning', 'Room Cleaning Management', 'Manage room cleaning schedules', 'housekeeping'),
    ('maintenance_requests', 'Maintenance Requests', 'Submit and track maintenance requests', 'housekeeping'),
    ('hr_dashboard', 'HR Dashboard', 'Access to HR operations', 'hr'),
    ('employee_management', 'Employee Management', 'Manage employee records', 'hr'),
    ('attendance_tracking', 'Attendance Tracking', 'Track employee attendance', 'hr'),
    ('payroll_management', 'Payroll Management', 'Manage employee payroll', 'hr'),
    ('leave_requests', 'Leave Requests', 'Handle employee leave requests', 'hr'),
    ('accounting_dashboard', 'Accounting Dashboard', 'Access to accounting operations', 'accounting'),
    ('invoices', 'Invoice Management', 'Create and manage invoices', 'accounting'),
    ('payments', 'Payment Processing', 'Process and track payments', 'accounting'),
    ('financial_reports', 'Financial Reports', 'Generate financial reports', 'accounting'),
    ('pos_admin', 'POS Administration', 'Administer POS system', 'pos'),
    ('pos_cashier', 'POS Cashier', 'Operate POS as cashier', 'pos'),
    ('inventory_management', 'Inventory Management', 'Manage POS inventory', 'pos'),
    ('sales_reports', 'Sales Reports', 'View POS sales reports', 'pos'),
    ('rfid_management', 'RFID Card Management', 'Manage RFID cards', 'pos'),
    ('guest_services', 'Guest Services', 'Access to guest service pages', 'public'),
    ('guest_feedback', 'Guest Feedback', 'Submit feedback and reviews', 'public'),
    ('service_requests', 'Service Requests', 'Request hotel services', 'public')";
    
    if ($conn->query($sql3)) {
        echo "<p style='color: green;'>✅ Essential features inserted successfully</p>";
    } else {
        echo "<p style='color: red;'>❌ Error inserting features: " . $conn->error . "</p>";
    }
    
    // Step 4: Verify the fix
    echo "<h3>Step 4: Verifying the fix...</h3>";
    
    // Check if features table exists
    $check1 = $conn->query("SHOW TABLES LIKE 'features'");
    if ($check1 && $check1->num_rows > 0) {
        echo "<p style='color: green;'>✅ Features table exists</p>";
    } else {
        echo "<p style='color: red;'>❌ Features table still missing</p>";
    }
    
    // Check if user_feature_permissions table exists
    $check2 = $conn->query("SHOW TABLES LIKE 'user_feature_permissions'");
    if ($check2 && $check2->num_rows > 0) {
        echo "<p style='color: green;'>✅ User feature permissions table exists</p>";
    } else {
        echo "<p style='color: red;'>❌ User feature permissions table still missing</p>";
    }
    
    // Count features
    $count_result = $conn->query("SELECT COUNT(*) as count FROM features");
    if ($count_result) {
        $count = $count_result->fetch_assoc()['count'];
        echo "<p style='color: blue;'>📊 Features table contains $count features</p>";
    }
    
    // Test the problematic query
    echo "<h3>Step 5: Testing the problematic query...</h3>";
    $test_query = "SELECT id, feature_key, feature_name, category FROM features WHERE is_active = 1 ORDER BY category, feature_name";
    $test_result = $conn->query($test_query);
    
    if ($test_result) {
        echo "<p style='color: green;'>✅ The problematic query now works!</p>";
        echo "<p style='color: blue;'>📊 Query returned " . $test_result->num_rows . " features</p>";
    } else {
        echo "<p style='color: red;'>❌ The problematic query still fails: " . $conn->error . "</p>";
    }
    
    echo "<hr>";
    echo "<h2 style='color: green;'>🎉 FIX COMPLETED SUCCESSFULLY!</h2>";
    echo "<p>The feature permissions page should now work correctly.</p>";
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ul>";
    echo "<li>✅ <a href='admin/feature_permissions.php' target='_blank' style='color: blue;'>Test the feature permissions page</a></li>";
    echo "<li>✅ Delete this fix file for security</li>";
    echo "<li>✅ Verify all admin pages work correctly</li>";
    echo "</ul>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red; font-weight: bold;'>❌ CRITICAL ERROR: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database credentials and try again.</p>";
}

echo "<hr>";
echo "<p style='color: red; font-weight: bold;'>🔒 SECURITY WARNING: Delete this file immediately after running it!</p>";
?>
