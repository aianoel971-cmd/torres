<?php
// Setup POS System Tables for Production Database
// Run this script to create missing POS tables (RFID, Sales, Products, etc.)

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>🛒 Setup POS System Tables</h2>";
echo "<style>body{font-family:Arial,sans-serif;margin:20px;} .success{color:green;} .error{color:red;} .warning{color:orange;} .info{color:blue;}</style>";

// Production database settings
$host = 'localhost';
$user = 'u870495195_torres';
$pass = 'SsSVeM+z0';
$dbname = 'u870495195_torres';

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if ($conn->connect_error) {
        die("<p class='error'>Connection failed: " . $conn->connect_error . "</p>");
    }
    
    echo "<p class='success'>✓ Connected to production database</p>";
    
    // Read and execute the RFID and sales tables migration
    $migration_file = __DIR__ . '/database/migrations/create_rfid_and_sales_tables.sql';
    
    if (file_exists($migration_file)) {
        $sql_content = file_get_contents($migration_file);
        
        // Split SQL statements by semicolon and filter out comments
        $statements = array_filter(array_map('trim', explode(';', $sql_content)));
        
        $success_count = 0;
        $warning_count = 0;
        
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^\s*--/', $statement)) {
                try {
                    if ($conn->query($statement)) {
                        $success_count++;
                        // Show only table creation statements
                        if (stripos($statement, 'CREATE TABLE') !== false) {
                            preg_match('/CREATE TABLE.*?`?([a-zA-Z_]+)`?/i', $statement, $matches);
                            $table_name = isset($matches[1]) ? $matches[1] : 'unknown';
                            echo "<p class='success'>✓ Created table: $table_name</p>";
                        } elseif (stripos($statement, 'INSERT') !== false) {
                            echo "<p class='info'>ℹ Inserted sample data</p>";
                        } elseif (stripos($statement, 'CREATE INDEX') !== false) {
                            echo "<p class='info'>ℹ Created database index</p>";
                        }
                    } else {
                        $warning_count++;
                        if (strpos($conn->error, 'already exists') !== false) {
                            echo "<p class='warning'>⚠ Table already exists (skipped)</p>";
                        } else {
                            echo "<p class='error'>✗ Error: " . $conn->error . "</p>";
                        }
                    }
                } catch (Exception $e) {
                    $warning_count++;
                    echo "<p class='warning'>⚠ Warning: " . $e->getMessage() . "</p>";
                }
            }
        }
        
        echo "<p class='success'>✓ POS system tables setup completed! ($success_count successful, $warning_count warnings)</p>";
    } else {
        echo "<p class='error'>✗ Migration file not found: $migration_file</p>";
    }
    
    // Verify POS tables exist
    echo "<h3>🔍 Verifying POS Tables:</h3>";
    $pos_tables = ['rfid_cards', 'sales', 'sale_items', 'products', 'categories', 'rfid_transactions'];
    
    $missing_tables = [];
    foreach ($pos_tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "<p class='success'>✓ Table '$table' exists</p>";
            
            // Count records
            try {
                $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
                if ($count_result) {
                    $count = $count_result->fetch_assoc()['count'];
                    echo "<p class='info'>  → Records: $count</p>";
                }
            } catch (Exception $e) {
                echo "<p class='warning'>  → Could not count records: " . $e->getMessage() . "</p>";
            }
        } else {
            echo "<p class='error'>✗ Table '$table' missing</p>";
            $missing_tables[] = $table;
        }
    }
    
    // Final status
    echo "<h3>📊 Setup Status:</h3>";
    if (empty($missing_tables)) {
        echo "<p class='success'>🎉 All POS tables are ready!</p>";
        echo "<p class='info'>Your POS system should now work without database errors.</p>";
    } else {
        echo "<p class='error'>❌ Missing tables: " . implode(', ', $missing_tables) . "</p>";
        echo "<p class='warning'>Please check the migration file and database permissions.</p>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li><a href='pos_admin/dashboard.php'>Test POS Admin Dashboard</a></li>";
echo "<li><a href='pos_cashier/dashboard.php'>Test POS Cashier Dashboard</a></li>";
echo "<li><a href='deployment_check.php'>Run Full Deployment Check</a></li>";
echo "</ol>";
echo "<p><strong>IMPORTANT:</strong> Delete setup files after running for security!</p>";
?>