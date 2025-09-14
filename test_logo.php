<?php
// Test script to verify logo functionality
require_once 'includes/config.php';
require_once 'includes/functions.php';

echo "<h2>Logo System Test</h2>";

echo "<h3>Configuration Check:</h3>";
echo "APP_LOGO_PATH: " . APP_LOGO_PATH . "<br>";
echo "File exists: " . (file_exists(APP_LOGO_PATH) ? 'Yes' : 'No') . "<br>";

echo "<h3>Logo URL Generation:</h3>";
echo "Generated URL: " . getLogoUrl() . "<br>";

echo "<h3>Logo Preview:</h3>";
echo '<img src="' . getLogoUrl() . '" alt="Test Logo" style="max-height: 100px; border: 1px solid #ccc;">';

echo "<h3>Path Resolution Test:</h3>";
$current_dir = dirname($_SERVER['PHP_SELF']);
$depth = substr_count($current_dir, '/') - 1;
echo "Current directory: " . $current_dir . "<br>";
echo "Depth: " . $depth . "<br>";
echo "Relative path: " . str_repeat('../', $depth) . APP_LOGO_PATH . "<br>";
echo "File exists at relative path: " . (file_exists(str_repeat('../', $depth) . APP_LOGO_PATH) ? 'Yes' : 'No') . "<br>";

echo "<h3>Server Information:</h3>";
echo "Protocol: " . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'HTTPS' : 'HTTP') . "<br>";
echo "Host: " . $_SERVER['HTTP_HOST'] . "<br>";
echo "Script name: " . $_SERVER['PHP_SELF'] . "<br>";
?>
