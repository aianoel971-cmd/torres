<?php
// Script to fix the missing custom_menus table in production
// This script should be run once on the production server

require_once 'includes/config_production.php';

try {
    echo "<h2>Torres Hotel Management - Custom Menus Table Fix</h2>";
    echo "<p>Attempting to create custom_menus table...</p>";
    
    // Read the migration SQL file
    $migrationFile = __DIR__ . '/database/migrations/create_custom_menus_table.sql';
    
    if (!file_exists($migrationFile)) {
        throw new Exception("Migration file not found: $migrationFile");
    }
    
    $sql = file_get_contents($migrationFile);
    
    // Split the SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        // Skip comments and empty statements
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        
        // Skip SELECT statements (they're just for feedback)
        if (stripos($statement, 'SELECT') === 0) {
            continue;
        }
        
        echo "<p>Executing: " . htmlspecialchars(substr($statement, 0, 100)) . "...</p>";
        
        try {
            $pdo->exec($statement);
            echo "<p style='color: green;'>✓ Success</p>";
        } catch (PDOException $e) {
            // If table already exists, that's okay
            if (strpos($e->getMessage(), 'already exists') !== false) {
                echo "<p style='color: orange;'>⚠ Table already exists - skipping</p>";
            } else {
                throw $e;
            }
        }
    }
    
    // Verify the table was created
    echo "<h3>Verification</h3>";
    $stmt = $pdo->query("SHOW TABLES LIKE 'custom_menus'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ custom_menus table exists</p>";
        
        // Check table structure
        $stmt = $pdo->query("DESCRIBE custom_menus");
        $columns = $stmt->fetchAll();
        echo "<p>Table structure:</p>";
        echo "<ul>";
        foreach ($columns as $column) {
            echo "<li>" . htmlspecialchars($column['Field']) . " (" . htmlspecialchars($column['Type']) . ")</li>";
        }
        echo "</ul>";
        
        // Check if there are any records
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM custom_menus");
        $count = $stmt->fetch()['count'];
        echo "<p>Records in table: $count</p>";
        
    } else {
        echo "<p style='color: red;'>✗ custom_menus table was not created</p>";
    }
    
    echo "<h3>Next Steps</h3>";
    echo "<p>1. Test the admin/custom_menus.php page</p>";
    echo "<p>2. If successful, you can delete this fix script</p>";
    echo "<p><a href='admin/index.php?tab=menus'>Test Custom Menus Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Stack trace:</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
?>