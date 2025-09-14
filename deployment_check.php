<?php
// Comprehensive Deployment Check for Torres Hotel Management System
// This script verifies all components are ready for production

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>🚀 Torres Hotel Deployment Status Check</h1>";
echo "<style>body{font-family:Arial,sans-serif;margin:20px;} .success{color:green;} .error{color:red;} .warning{color:orange;} .info{color:blue;} .section{margin:20px 0;padding:15px;border:1px solid #ddd;border-radius:5px;}</style>";

$checks = [];
$errors = [];
$warnings = [];

// 1. Check config.php
echo "<div class='section'><h2>📋 Configuration Check</h2>";
if (file_exists(__DIR__ . '/includes/config.php')) {
    echo "<p class='success'>✓ config.php exists</p>";
    require_once __DIR__ . '/includes/config.php';
    
    if (defined('DB_HOST') && DB_HOST === 'localhost' && 
        defined('DB_USER') && DB_USER === 'u870495195_torres') {
        echo "<p class='success'>✓ Production database settings configured</p>";
    } else {
        echo "<p class='error'>✗ Database settings not configured for production</p>";
        $errors[] = 'Database configuration';
    }
} else {
    echo "<p class='error'>✗ config.php missing</p>";
    $errors[] = 'Missing config.php';
}
echo "</div>";

// 2. Database Connection Test
echo "<div class='section'><h2>🗄️ Database Connection</h2>";
try {
    if (isset($conn) && $conn instanceof mysqli) {
        echo "<p class='success'>✓ MySQLi connection established</p>";
        echo "<p class='info'>Database: " . DB_NAME . "</p>";
    } else {
        throw new Exception("MySQLi connection failed");
    }
    
    if (isset($pdo) && $pdo instanceof PDO) {
        echo "<p class='success'>✓ PDO connection established</p>";
    } else {
        throw new Exception("PDO connection failed");
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    $errors[] = 'Database connection';
}
echo "</div>";

// 3. Required Tables Check
echo "<div class='section'><h2>📊 Database Tables</h2>";
$required_tables = ['users', 'landing_content', 'rooms', 'guests', 'bookings'];
foreach ($required_tables as $table) {
    try {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "<p class='success'>✓ Table '$table' exists</p>";
            
            // Count records
            $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
            if ($count_result) {
                $count = $count_result->fetch_assoc()['count'];
                echo "<p class='info'>  → Records: $count</p>";
            }
        } else {
            echo "<p class='error'>✗ Table '$table' missing</p>";
            $errors[] = "Missing table: $table";
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ Error checking table '$table': " . $e->getMessage() . "</p>";
        $errors[] = "Table check error: $table";
    }
}
echo "</div>";

// 4. Admin User Check
echo "<div class='section'><h2>👤 Admin User</h2>";
try {
    $admin_check = $conn->prepare("SELECT id, username, role FROM users WHERE username = 'admin' OR role = 'admin'");
    $admin_check->execute();
    $admin_result = $admin_check->get_result();
    
    if ($admin_result->num_rows > 0) {
        while ($admin = $admin_result->fetch_assoc()) {
            echo "<p class='success'>✓ Admin user found: {$admin['username']} (ID: {$admin['id']})</p>";
        }
    } else {
        echo "<p class='warning'>⚠ No admin user found</p>";
        $warnings[] = 'No admin user';
    }
} catch (Exception $e) {
    echo "<p class='error'>✗ Error checking admin user: " . $e->getMessage() . "</p>";
    $errors[] = 'Admin user check failed';
}
echo "</div>";

// 5. Essential Files Check
echo "<div class='section'><h2>📁 Essential Files</h2>";
$essential_files = [
    'index.php' => 'Main entry point',
    'login.php' => 'Login page',
    'dashboard.php' => 'Dashboard',
    'includes/auth.php' => 'Authentication',
    'includes/functions.php' => 'Core functions',
    'includes/admin_layout.php' => 'Admin layout',
    'admin/dashboard.php' => 'Admin dashboard'
];

foreach ($essential_files as $file => $description) {
    if (file_exists(__DIR__ . '/' . $file)) {
        echo "<p class='success'>✓ $file ($description)</p>";
    } else {
        echo "<p class='error'>✗ Missing: $file ($description)</p>";
        $errors[] = "Missing file: $file";
    }
}
echo "</div>";

// 6. Permissions Check
echo "<div class='section'><h2>🔐 Permissions</h2>";
$writable_dirs = ['logs'];
foreach ($writable_dirs as $dir) {
    $dir_path = __DIR__ . '/' . $dir;
    if (is_dir($dir_path)) {
        if (is_writable($dir_path)) {
            echo "<p class='success'>✓ Directory '$dir' is writable</p>";
        } else {
            echo "<p class='warning'>⚠ Directory '$dir' is not writable</p>";
            $warnings[] = "Directory '$dir' not writable";
        }
    } else {
        echo "<p class='info'>ℹ Directory '$dir' will be created automatically</p>";
    }
}
echo "</div>";

// 7. Final Status
echo "<div class='section'><h2>🎯 Deployment Status</h2>";
if (empty($errors)) {
    if (empty($warnings)) {
        echo "<h3 class='success'>🎉 DEPLOYMENT READY!</h3>";
        echo "<p class='success'>All checks passed. Your application is ready for production use.</p>";
    } else {
        echo "<h3 class='warning'>⚠ DEPLOYMENT READY WITH WARNINGS</h3>";
        echo "<p class='warning'>Application is functional but has some warnings:</p>";
        foreach ($warnings as $warning) {
            echo "<li class='warning'>$warning</li>";
        }
    }
} else {
    echo "<h3 class='error'>❌ DEPLOYMENT NOT READY</h3>";
    echo "<p class='error'>Please fix the following issues:</p>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li class='error'>$error</li>";
    }
    echo "</ul>";
}
echo "</div>";

// 8. Next Steps
echo "<div class='section'><h2>📝 Next Steps</h2>";
if (!empty($errors)) {
    echo "<ol>";
    echo "<li><a href='setup_prod_tables.php'>Run Database Setup</a> (if tables are missing)</li>";
    echo "<li><a href='create_admin_prod.php'>Create Admin User</a> (if admin user is missing)</li>";
    echo "<li>Re-run this check after fixes</li>";
    echo "</ol>";
} else {
    echo "<ol>";
    echo "<li><a href='login.php'>Test Login Page</a></li>";
    echo "<li>Login with admin credentials</li>";
    echo "<li>Delete setup files for security</li>";
    echo "</ol>";
}
echo "</div>";

echo "<hr><p><small>Generated on " . date('Y-m-d H:i:s') . "</small></p>";
?>