<?php
// Setup Missing Tables for Production Database
// Run this script to create missing tables like landing_content

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>Setup Production Database Tables</h2>";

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
    
    // Read and execute the landing_content table migration
    $migration_file = __DIR__ . '/database/migrations/create_landing_content_table.sql';
    
    if (file_exists($migration_file)) {
        $sql_content = file_get_contents($migration_file);
        
        // Split SQL statements by semicolon
        $statements = array_filter(array_map('trim', explode(';', $sql_content)));
        
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^\s*--/', $statement)) {
                try {
                    if ($conn->query($statement)) {
                        echo "<p style='color: green;'>✓ Executed: " . substr($statement, 0, 50) . "...</p>";
                    } else {
                        echo "<p style='color: orange;'>⚠ Warning: " . $conn->error . "</p>";
                    }
                } catch (Exception $e) {
                    echo "<p style='color: orange;'>⚠ Warning: " . $e->getMessage() . "</p>";
                }
            }
        }
        
        echo "<p style='color: green;'>✓ Landing content table setup completed!</p>";
    } else {
        echo "<p style='color: red;'>✗ Migration file not found: $migration_file</p>";
    }
    
    // Verify tables exist
    echo "<h3>Verifying Tables:</h3>";
    $tables_to_check = ['users', 'landing_content'];
    
    foreach ($tables_to_check as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "<p style='color: green;'>✓ Table '$table' exists</p>";
            
            // Count records
            $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
            $count = $count_result->fetch_assoc()['count'];
            echo "<p style='margin-left: 20px;'>Records: $count</p>";
        } else {
            echo "<p style='color: red;'>✗ Table '$table' missing</p>";
        }
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li><a href='create_admin_prod.php'>Create Admin User</a></li>";
echo "<li><a href='test_prod_db.php'>Test Database Connection</a></li>";
echo "<li><a href='login.php'>Go to Login Page</a></li>";
echo "</ol>";
echo "<p><strong>IMPORTANT:</strong> Delete these setup files after running for security!</p>";
?>