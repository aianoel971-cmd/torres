<?php
/**
 * Migration script to set up user feature permissions system
 * Run this script once to create the new tables and populate with default features
 */

require_once 'includes/config.php';
require_once 'includes/functions.php';

// Check if user is admin
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die('Access denied. Admin privileges required.');
}

try {
    // Read and execute the migration SQL
    $migrationFile = __DIR__ . '/database/migrations/create_user_feature_permissions.sql';
    
    if (!file_exists($migrationFile)) {
        throw new Exception('Migration file not found: ' . $migrationFile);
    }
    
    $sql = file_get_contents($migrationFile);
    
    // Split SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    echo "<h2>Running User Feature Permissions Migration</h2>";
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
        echo "\n🎉 Migration completed successfully!\n";
        echo "\nNext steps:\n";
        echo "1. Visit /admin/feature_permissions.php to manage user permissions\n";
        echo "2. Grant features to users as needed\n";
        echo "3. Test the new permission system\n";
    } else {
        echo "\n⚠️ Migration completed with errors. Please review the failed statements above.\n";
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
    
} catch (Exception $e) {
    echo "<div style='color: red; font-weight: bold;'>";
    echo "Migration failed: " . $e->getMessage();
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