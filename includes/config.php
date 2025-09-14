<?php
// Mark config as loaded
define('CONFIG_LOADED', true);

// Database configuration - Update these for production
// For local development (XAMPP):
// define('DB_HOST', 'localhost');
// define('DB_USER', 'root');
// define('DB_PASS', '');
// define('DB_NAME', 'hotel_management');

// For local development (XAMPP):
//define('DB_HOST', 'localhost');
//define('DB_USER', 'root');
//define('DB_PASS', '');
//define('DB_NAME', 'hotel_management');

// For local development (XAMPP):
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hotel_management');

// For production hosting (commented out):
// define('DB_HOST', 'localhost');
// define('DB_USER', 'u870495195_torres');
// define('DB_PASS', 'SsSVeM+z0');
// define('DB_NAME', 'u870495195_torres');

// Application settings
define('APP_NAME', 'Torres Hotel Management System');
define('APP_THEME_COLOR', '#D4AF37'); // Gold color
define('APP_LOGO_PATH', 'assets/images/logo.png'); // Default logo path

// Error reporting
// For development:
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

// For production (more secure):
ini_set('display_errors', 1);  // Temporarily enable for debugging
ini_set('log_errors', 1);      // Log errors to file
ini_set('error_log', __DIR__ . '/../logs/error.log');
error_reporting(E_ALL);  // Show all errors for debugging

// Create logs directory if it doesn't exist
if (!file_exists(__DIR__ . '/../logs')) {
    mkdir(__DIR__ . '/../logs', 0755, true);
}

// Create database connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        die("Database connection error. Please check your configuration.");
    }
    
    // Set charset
    define('CHARSET', 'utf8mb4');
    $conn->set_charset(CHARSET);
    
} catch (Exception $e) {
    error_log("Database connection exception: " . $e->getMessage());
    die("Database connection error. Please check your configuration.");
}

// Create PDO connection for content management
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("PDO Connection failed: " . $e->getMessage());
    die("Database connection error. Please check your configuration.");
}
?>