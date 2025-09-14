<?php
require_once 'includes/config.php';

// This script adds booking details feature to the POS system
// Run this script once to update the database schema

echo "<h2>POS Booking Details Feature Setup</h2>";
echo "<p>This script will add booking integration to the POS system.</p>";

try {
    // Check if booking_id column already exists in sales table
    $check_column = $conn->query("SHOW COLUMNS FROM sales LIKE 'booking_id'");
    
    if ($check_column->num_rows == 0) {
        echo "<p>Adding booking_id column to sales table...</p>";
        
        // Read and execute the migration
        $migration_sql = file_get_contents('database/migrations/add_booking_id_to_sales.sql');
        
        // Split by semicolon and execute each statement
        $statements = array_filter(array_map('trim', explode(';', $migration_sql)));
        
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^--/', $statement) && !preg_match('/^SELECT/', $statement)) {
                $conn->query($statement);
                echo "<p style='color: green;'>✓ Executed: " . substr($statement, 0, 50) . "...</p>";
            }
        }
        
        echo "<p style='color: green;'><strong>✓ Database schema updated successfully!</strong></p>";
    } else {
        echo "<p style='color: blue;'>ℹ booking_id column already exists in sales table.</p>";
    }
    
    // Verify the setup
    echo "<h3>Verification</h3>";
    
    // Check sales table structure
    $sales_structure = $conn->query("DESCRIBE sales");
    echo "<h4>Sales Table Structure:</h4>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    while ($row = $sales_structure->fetch_assoc()) {
        $highlight = ($row['Field'] == 'booking_id') ? 'style="background-color: #ffffcc;"' : '';
        echo "<tr {$highlight}><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td><td>{$row['Default']}</td></tr>";
    }
    echo "</table>";
    
    // Check if bookings table exists
    $bookings_check = $conn->query("SHOW TABLES LIKE 'bookings'");
    if ($bookings_check->num_rows > 0) {
        echo "<p style='color: green;'>✓ Bookings table exists</p>";
        
        // Count bookings
        $booking_count = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc();
        echo "<p>Total bookings in system: {$booking_count['count']}</p>";
        
        // Show sample active bookings
        $active_bookings = $conn->query("
            SELECT b.id, g.first_name, g.last_name, r.room_number, b.status, b.check_in_date, b.check_out_date
            FROM bookings b 
            JOIN guests g ON b.guest_id = g.id 
            JOIN rooms r ON b.room_id = r.id 
            WHERE b.status IN ('confirmed', 'checked_in')
            ORDER BY b.check_in_date DESC 
            LIMIT 5
        ");
        
        if ($active_bookings->num_rows > 0) {
            echo "<h4>Sample Active Bookings:</h4>";
            echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
            echo "<tr><th>ID</th><th>Guest</th><th>Room</th><th>Status</th><th>Check-in</th><th>Check-out</th></tr>";
            while ($booking = $active_bookings->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$booking['id']}</td>";
                echo "<td>{$booking['first_name']} {$booking['last_name']}</td>";
                echo "<td>{$booking['room_number']}</td>";
                echo "<td>{$booking['status']}</td>";
                echo "<td>{$booking['check_in_date']}</td>";
                echo "<td>{$booking['check_out_date']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } else {
        echo "<p style='color: red;'>⚠ Warning: Bookings table not found. Please run the main database setup first.</p>";
    }
    
    // Check POS files
    echo "<h4>POS System Files:</h4>";
    $pos_files = [
        'pos_cashier/sales.php' => 'Main POS sales interface',
        'pos_cashier/booking_lookup.php' => 'Booking lookup functionality',
        'pos_cashier/dashboard.php' => 'POS dashboard'
    ];
    
    foreach ($pos_files as $file => $description) {
        if (file_exists($file)) {
            echo "<p style='color: green;'>✓ {$file} - {$description}</p>";
        } else {
            echo "<p style='color: red;'>✗ {$file} - {$description} (Missing)</p>";
        }
    }
    
    echo "<h3>Setup Complete!</h3>";
    echo "<div style='background-color: #e8f5e8; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h4>What's New in POS:</h4>";
    echo "<ul>";
    echo "<li><strong>Booking Lookup:</strong> Search for guest bookings by room number, guest name, or booking ID</li>";
    echo "<li><strong>Auto-fill Customer Info:</strong> When a booking is selected, customer details are automatically filled</li>";
    echo "<li><strong>Linked Transactions:</strong> POS sales can now be linked to specific hotel bookings</li>";
    echo "<li><strong>Enhanced Reporting:</strong> Track which sales are associated with hotel guests vs walk-in customers</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div style='background-color: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h4>How to Use:</h4>";
    echo "<ol>";
    echo "<li>Go to POS Cashier → Point of Sale</li>";
    echo "<li>In the cart section, you'll see a new 'Link to Booking' section</li>";
    echo "<li>Search for bookings using room number, guest name, or booking ID</li>";
    echo "<li>Select a booking to auto-fill customer information</li>";
    echo "<li>Process the sale normally - it will be linked to the selected booking</li>";
    echo "</ol>";
    echo "</div>";
    
    echo "<div style='background-color: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h4>Security Note:</h4>";
    echo "<p><strong>Important:</strong> Delete this file (update_pos_booking_feature.php) after running it successfully for security reasons.</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
}

$conn->close();
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h2, h3, h4 { color: #333; }
table { width: 100%; max-width: 800px; }
th, td { padding: 8px; text-align: left; }
th { background-color: #f2f2f2; }
</style>