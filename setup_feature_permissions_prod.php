<?php
/**
 * Production Setup Script for Feature Permissions System
 * Run this script on the production server to create missing tables
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>Feature Permissions Production Setup</h2>";
echo "<p>This script will create the features and user_feature_permissions tables on production.</p>";

// Use production configuration
require_once 'includes/config_production.php';

try {
    // Use the existing connection from config_production.php
    // $conn is already created in the config file
    
    if ($conn->connect_error) {
        die("<p style='color: red;'>Connection failed: " . $conn->connect_error . "</p>");
    }
    
    echo "<p style='color: green;'>✓ Connected to production database</p>";
    
    // Read the migration SQL file
    $migration_file = __DIR__ . '/database/migrations/create_user_feature_permissions.sql';
    
    if (!file_exists($migration_file)) {
        die("<p style='color: red;'>Migration file not found: $migration_file</p>");
    }
    
    $sql_content = file_get_contents($migration_file);
    
    // Split SQL statements by semicolon
    $statements = array_filter(array_map('trim', explode(';', $sql_content)));
    
    echo "<div style='font-family: monospace; background: #f5f5f5; padding: 20px; margin: 20px 0;'>";
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($statements as $statement) {
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        
        try {
            $result = $conn->query($statement);
            if ($result) {
                echo "✓ Executed successfully: " . substr($statement, 0, 50) . "...\n";
                $successCount++;
            } else {
                echo "✗ Failed: " . substr($statement, 0, 50) . "... Error: " . $conn->error . "\n";
                $errorCount++;
            }
        } catch (Exception $e) {
            echo "✗ Exception: " . substr($statement, 0, 50) . "... Error: " . $e->getMessage() . "\n";
            $errorCount++;
        }
    }
    
    echo "\n=== Migration Summary ===\n";
    echo "Successful statements: $successCount\n";
    echo "Failed statements: $errorCount\n";
    
    if ($errorCount === 0) {
        echo "\n🎉 Production setup completed successfully!\n";
        echo "\nNext steps:\n";
        echo "1. Visit /admin/feature_permissions.php to manage user permissions\n";
        echo "2. Grant features to users as needed\n";
        echo "3. Test the new permission system\n";
    } else {
        echo "\n⚠️ Setup completed with errors. Please review the failed statements above.\n";
    }
    
    echo "</div>";
    
    // Show current features
    echo "<h3>Available Features</h3>";
    $featuresResult = $conn->query("SELECT feature_key, feature_name, category FROM features ORDER BY category, feature_name");
    
    if ($featuresResult && $featuresResult->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Category</th><th>Feature Key</th><th>Feature Name</th></tr>";
        
        while ($feature = $featuresResult->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($feature['category']) . "</td>";
            echo "<td>" . htmlspecialchars($feature['feature_key']) . "</td>";
            echo "<td>" . htmlspecialchars($feature['feature_name']) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<div style='color: red; font-weight: bold;'>";
    echo "Setup failed: " . $e->getMessage();
    echo "</div>";
}

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
pre { background: #f5f5f5; padding: 10px; white-space: pre-wrap; }
table { margin-top: 20px; }
th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
th { background-color: #f2f2f2; }
</style>

<p><a href="admin/index.php?tab=permissions">→ Go to Feature Permissions Management</a></p>
<p><a href="admin/">← Back to Admin Panel</a></p>