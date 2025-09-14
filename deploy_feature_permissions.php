<?php
/**
 * Deploy Feature Permissions System to Production
 * Run this script on the production server to create missing tables
 */

// Production database configuration
define('PROD_DB_HOST', 'localhost');
define('PROD_DB_USER', 'u870495195_torres');
define('PROD_DB_PASS', 'SsSVeM+z0');
define('PROD_DB_NAME', 'u870495195_torres');

echo "<h2>Feature Permissions System Deployment</h2>";
echo "<p>Deploying to production database...</p>";

try {
    // Connect to production database
    $conn = new mysqli(PROD_DB_HOST, PROD_DB_USER, PROD_DB_PASS, PROD_DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    echo "<p style='color: green;'>✓ Connected to production database</p>";
    
    // Read the migration file
    $migration_sql = file_get_contents('database/migrations/create_user_feature_permissions.sql');
    
    if (!$migration_sql) {
        throw new Exception("Could not read migration file");
    }
    
    echo "<p style='color: green;'>✓ Migration file loaded</p>";
    
    // Split the SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $migration_sql)));
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($statements as $statement) {
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        
        try {
            if ($conn->query($statement)) {
                $success_count++;
                echo "<p style='color: green;'>✓ Executed: " . substr($statement, 0, 50) . "...</p>";
            } else {
                $error_count++;
                echo "<p style='color: red;'>✗ Error: " . $conn->error . "</p>";
                echo "<p style='color: red;'>Statement: " . substr($statement, 0, 100) . "...</p>";
            }
        } catch (Exception $e) {
            $error_count++;
            echo "<p style='color: red;'>✗ Exception: " . $e->getMessage() . "</p>";
        }
    }
    
    // Verify tables were created
    echo "<h3>Verification</h3>";
    
    $tables_to_check = ['features', 'user_feature_permissions'];
    
    foreach ($tables_to_check as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "<p style='color: green;'>✓ Table '$table' exists</p>";
            
            // Check if features table has data
            if ($table === 'features') {
                $count_result = $conn->query("SELECT COUNT(*) as count FROM features");
                if ($count_result) {
                    $count = $count_result->fetch_assoc()['count'];
                    echo "<p style='color: blue;'>  → Contains $count features</p>";
                }
            }
        } else {
            echo "<p style='color: red;'>✗ Table '$table' does not exist</p>";
        }
    }
    
    // Test the view
    $view_result = $conn->query("SELECT COUNT(*) as count FROM user_permissions_view LIMIT 1");
    if ($view_result) {
        echo "<p style='color: green;'>✓ View 'user_permissions_view' works</p>";
    } else {
        echo "<p style='color: red;'>✗ View 'user_permissions_view' has issues</p>";
    }
    
    echo "<h3>Deployment Summary</h3>";
    echo "<p><strong>Successful statements:</strong> $success_count</p>";
    echo "<p><strong>Failed statements:</strong> $error_count</p>";
    
    if ($error_count === 0) {
        echo "<p style='color: green; font-weight: bold;'>🎉 Deployment completed successfully!</p>";
        echo "<p>The feature permissions system is now ready to use.</p>";
    } else {
        echo "<p style='color: orange; font-weight: bold;'>⚠️ Deployment completed with some errors.</p>";
        echo "<p>Please review the errors above and fix them manually if needed.</p>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red; font-weight: bold;'>❌ Deployment failed: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>Test the feature permissions page: <a href='admin/feature_permissions.php' target='_blank'>admin/feature_permissions.php</a></li>";
echo "<li>Verify that users can be assigned specific feature permissions</li>";
echo "<li>Test that the permission system works correctly</li>";
echo "</ol>";

echo "<p><strong>Security Note:</strong> Delete this file after successful deployment!</p>";
?>
