<?php
// Complete POS System Fix for Production
// This script fixes the 'rfid_card_id' column error and sets up the entire POS system

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔧 Fix POS System - Complete Setup</h1>";
echo "<style>body{font-family:Arial,sans-serif;margin:20px;} .success{color:green;} .error{color:red;} .warning{color:orange;} .info{color:blue;} .section{margin:20px 0;padding:15px;border:1px solid #ddd;border-radius:5px;background:#f9f9f9;}</style>";

echo "<div class='section'>";
echo "<h2>🎯 Issue Identified</h2>";
echo "<p class='error'><strong>Error:</strong> Unknown column 'rfid_card_id' in 'INSERT INTO'</p>";
echo "<p class='info'><strong>Cause:</strong> Missing POS system tables (rfid_cards, sales, rfid_transactions, etc.)</p>";
echo "<p class='success'><strong>Solution:</strong> Create all required POS tables and users</p>";
echo "</div>";

// Production database settings
$host = 'localhost';
$user = 'u870495195_torres';
$pass = 'SsSVeM+z0';
$dbname = 'u870495195_torres';

$errors = [];
$warnings = [];
$success_count = 0;

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if ($conn->connect_error) {
        die("<p class='error'>Connection failed: " . $conn->connect_error . "</p>");
    }
    
    echo "<div class='section'>";
    echo "<h2>🗄️ Database Connection</h2>";
    echo "<p class='success'>✓ Connected to production database: $dbname</p>";
    echo "</div>";
    
    // Step 1: Create POS Tables
    echo "<div class='section'>";
    echo "<h2>📊 Step 1: Create POS Tables</h2>";
    
    $migration_file = __DIR__ . '/database/migrations/create_rfid_and_sales_tables.sql';
    
    if (file_exists($migration_file)) {
        $sql_content = file_get_contents($migration_file);
        $statements = array_filter(array_map('trim', explode(';', $sql_content)));
        
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^\s*--/', $statement)) {
                try {
                    if ($conn->query($statement)) {
                        if (stripos($statement, 'CREATE TABLE') !== false) {
                            preg_match('/CREATE TABLE.*?`?([a-zA-Z_]+)`?/i', $statement, $matches);
                            $table_name = isset($matches[1]) ? $matches[1] : 'unknown';
                            echo "<p class='success'>✓ Created/verified table: $table_name</p>";
                            $success_count++;
                        }
                    } else {
                        if (strpos($conn->error, 'already exists') !== false) {
                            echo "<p class='info'>ℹ Table already exists (OK)</p>";
                        } else {
                            echo "<p class='warning'>⚠ Warning: " . $conn->error . "</p>";
                            $warnings[] = $conn->error;
                        }
                    }
                } catch (Exception $e) {
                    echo "<p class='warning'>⚠ Warning: " . $e->getMessage() . "</p>";
                    $warnings[] = $e->getMessage();
                }
            }
        }
    } else {
        echo "<p class='error'>✗ Migration file not found</p>";
        $errors[] = 'Migration file missing';
    }
    echo "</div>";
    
    // Step 2: Verify Critical Tables
    echo "<div class='section'>";
    echo "<h2>🔍 Step 2: Verify Critical Tables</h2>";
    
    $critical_tables = [
        'rfid_cards' => 'RFID card management',
        'sales' => 'Sales transactions',
        'rfid_transactions' => 'RFID transaction log',
        'products' => 'Product catalog',
        'categories' => 'Product categories'
    ];
    
    $missing_tables = [];
    foreach ($critical_tables as $table => $description) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "<p class='success'>✓ $table ($description)</p>";
            
            // Test the problematic column
            if ($table === 'rfid_transactions') {
                $column_check = $conn->query("SHOW COLUMNS FROM $table LIKE 'rfid_card_id'");
                if ($column_check && $column_check->num_rows > 0) {
                    echo "<p class='success'>  → rfid_card_id column exists ✓</p>";
                } else {
                    echo "<p class='error'>  → rfid_card_id column missing ✗</p>";
                    $errors[] = "Missing rfid_card_id column in $table";
                }
            }
        } else {
            echo "<p class='error'>✗ Missing: $table ($description)</p>";
            $missing_tables[] = $table;
            $errors[] = "Missing table: $table";
        }
    }
    echo "</div>";
    
    // Step 3: Create POS Users
    echo "<div class='section'>";
    echo "<h2>👥 Step 3: Create POS Users</h2>";
    
    $pos_users = [
        ['username' => 'pos_admin', 'password' => 'posadmin123', 'role' => 'pos_admin', 'name' => 'POS Administrator'],
        ['username' => 'cashier1', 'password' => 'cashier123', 'role' => 'pos_cashier', 'name' => 'Cashier One']
    ];
    
    foreach ($pos_users as $user_data) {
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check_stmt->bind_param("s", $user_data['username']);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo "<p class='info'>ℹ User {$user_data['username']} already exists</p>";
        } else {
            $insert_stmt = $conn->prepare("INSERT INTO users (username, password, email, role, first_name, last_name) VALUES (?, ?, ?, ?, ?, ?)");
            $email = $user_data['username'] . '@torres.com';
            $first_name = explode(' ', $user_data['name'])[0];
            $last_name = explode(' ', $user_data['name'])[1] ?? 'User';
            
            $insert_stmt->bind_param("ssssss", 
                $user_data['username'], 
                $user_data['password'], 
                $email, 
                $user_data['role'], 
                $first_name, 
                $last_name
            );
            
            if ($insert_stmt->execute()) {
                echo "<p class='success'>✓ Created user: {$user_data['username']} ({$user_data['role']})</p>";
            } else {
                echo "<p class='error'>✗ Failed to create user: " . $conn->error . "</p>";
                $errors[] = "User creation failed: {$user_data['username']}";
            }
        }
    }
    echo "</div>";
    
    // Final Status
    echo "<div class='section'>";
    echo "<h2>🎯 Fix Status</h2>";
    
    if (empty($errors)) {
        echo "<h3 class='success'>🎉 POS SYSTEM FIXED!</h3>";
        echo "<p class='success'>The 'rfid_card_id' error should now be resolved.</p>";
        
        echo "<h4>📋 Login Credentials:</h4>";
        echo "<ul>";
        echo "<li><strong>POS Admin:</strong> pos_admin / posadmin123</li>";
        echo "<li><strong>Cashier:</strong> cashier1 / cashier123</li>";
        echo "</ul>";
        
        if (!empty($warnings)) {
            echo "<p class='warning'>⚠ Warnings encountered but system should work:</p>";
            foreach ($warnings as $warning) {
                echo "<li class='warning'>$warning</li>";
            }
        }
    } else {
        echo "<h3 class='error'>❌ FIX INCOMPLETE</h3>";
        echo "<p class='error'>Please resolve these issues:</p>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li class='error'>$error</li>";
        }
        echo "</ul>";
    }
    echo "</div>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<div class='section'><p class='error'>Critical Error: " . $e->getMessage() . "</p></div>";
}

echo "<div class='section'>";
echo "<h2>📝 Next Steps</h2>";
if (empty($errors)) {
    echo "<ol>";
    echo "<li><a href='pos_admin/dashboard.php' target='_blank'>Test POS Admin Dashboard</a></li>";
    echo "<li><a href='pos_cashier/dashboard.php' target='_blank'>Test Cashier Dashboard</a></li>";
    echo "<li>Try the POS operations that were failing</li>";
    echo "<li>Delete this fix file for security</li>";
    echo "</ol>";
} else {
    echo "<ol>";
    echo "<li>Check database permissions</li>";
    echo "<li>Verify migration files exist</li>";
    echo "<li>Re-run this script after fixing issues</li>";
    echo "</ol>";
}
echo "</div>";

echo "<hr><p><small>POS Fix completed on " . date('Y-m-d H:i:s') . "</small></p>";
?>