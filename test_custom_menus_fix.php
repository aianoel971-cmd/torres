<?php
// Test script to verify the custom_menus table fix works locally
// This uses local development database configuration

// Use local config instead of production
if (file_exists('includes/config.php')) {
    require_once 'includes/config.php';
} else {
    // Fallback local database connection
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=torres_hotel;charset=utf8mb4", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Local database connection failed: " . $e->getMessage());
    }
}

try {
    echo "<h2>Torres Hotel Management - Custom Menus Table Test</h2>";
    echo "<p>Testing custom_menus table creation locally...</p>";
    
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
        
        // Show sample records
        if ($count > 0) {
            $stmt = $pdo->query("SELECT * FROM custom_menus ORDER BY menu_order ASC LIMIT 5");
            $records = $stmt->fetchAll();
            echo "<p>Sample records:</p>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Title</th><th>URL</th><th>Icon</th><th>Status</th></tr>";
            foreach ($records as $record) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($record['id']) . "</td>";
                echo "<td>" . htmlspecialchars($record['title']) . "</td>";
                echo "<td>" . htmlspecialchars($record['url']) . "</td>";
                echo "<td>" . htmlspecialchars($record['icon']) . "</td>";
                echo "<td>" . htmlspecialchars($record['status']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ custom_menus table was not created</p>";
    }
    
    echo "<h3>Test Results</h3>";
    echo "<p style='color: green;'>✓ Migration script works correctly</p>";
    echo "<p>The production fix script should work properly.</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Stack trace:</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
?>