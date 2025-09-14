<?php
// Minimal test version of landing page
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Minimal Test Page</h1>";

// Test basic includes
echo "<h2>Testing Includes:</h2>";

try {
    echo "1. Loading config...<br>";
    require_once 'includes/config.php';
    echo "✅ Config loaded<br>";
    
    echo "2. Loading functions...<br>";
    require_once 'includes/functions.php';
    echo "✅ Functions loaded<br>";
    
    echo "3. Testing getLogoUrl function...<br>";
    if (function_exists('getLogoUrl')) {
        $logo_url = getLogoUrl();
        echo "✅ getLogoUrl works: " . $logo_url . "<br>";
    } else {
        echo "❌ getLogoUrl function not found<br>";
    }
    
    echo "4. Testing logo display...<br>";
    echo '<img src="' . getLogoUrl() . '" alt="Test Logo" style="max-height: 50px; border: 1px solid #ccc;"><br>';
    echo "✅ Logo display test complete<br>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
}

echo "<h2>Test Complete</h2>";
echo "<p>If you can see this page, the basic functionality is working.</p>";
?>
