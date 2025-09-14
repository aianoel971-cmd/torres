<?php
// Debug script to check logo functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Logo System Debug</h2>";

// Test 1: Check if config loads
echo "<h3>1. Configuration Test:</h3>";
try {
    require_once 'includes/config.php';
    echo "✅ Config loaded successfully<br>";
    echo "APP_LOGO_PATH: " . APP_LOGO_PATH . "<br>";
} catch (Exception $e) {
    echo "❌ Config error: " . $e->getMessage() . "<br>";
}

// Test 2: Check if functions load
echo "<h3>2. Functions Test:</h3>";
try {
    require_once 'includes/functions.php';
    echo "✅ Functions loaded successfully<br>";
} catch (Exception $e) {
    echo "❌ Functions error: " . $e->getMessage() . "<br>";
}

// Test 3: Check if getLogoUrl function exists
echo "<h3>3. getLogoUrl Function Test:</h3>";
if (function_exists('getLogoUrl')) {
    echo "✅ getLogoUrl function exists<br>";
    try {
        $logo_url = getLogoUrl();
        echo "Generated URL: " . $logo_url . "<br>";
    } catch (Exception $e) {
        echo "❌ getLogoUrl error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ getLogoUrl function not found<br>";
}

// Test 4: Check file existence
echo "<h3>4. File Existence Test:</h3>";
$logo_file = APP_LOGO_PATH;
if (file_exists($logo_file)) {
    echo "✅ Logo file exists: " . $logo_file . "<br>";
    echo "File size: " . filesize($logo_file) . " bytes<br>";
    echo "Last modified: " . date('Y-m-d H:i:s', filemtime($logo_file)) . "<br>";
} else {
    echo "❌ Logo file not found: " . $logo_file . "<br>";
}

// Test 5: Check server variables
echo "<h3>5. Server Variables Test:</h3>";
echo "HTTP_HOST: " . ($_SERVER['HTTP_HOST'] ?? 'Not set') . "<br>";
echo "HTTPS: " . (isset($_SERVER['HTTPS']) ? $_SERVER['HTTPS'] : 'Not set') . "<br>";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'Not set') . "<br>";

// Test 6: Test logo display
echo "<h3>6. Logo Display Test:</h3>";
if (function_exists('getLogoUrl')) {
    echo '<img src="' . getLogoUrl() . '" alt="Test Logo" style="max-height: 100px; border: 1px solid #ccc;">';
} else {
    echo "❌ Cannot display logo - function not available";
}

echo "<h3>7. PHP Error Log:</h3>";
$error_log = 'logs/error.log';
if (file_exists($error_log)) {
    $errors = file_get_contents($error_log);
    if (!empty($errors)) {
        echo "<pre>" . htmlspecialchars($errors) . "</pre>";
    } else {
        echo "No errors in log file";
    }
} else {
    echo "Error log file not found";
}
?>
