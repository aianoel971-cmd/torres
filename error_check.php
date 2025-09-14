<?php
// Simple error checking script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Error Check Script</h2>";
echo "<p>If you can see this, PHP is working.</p>";

// Test 1: Basic PHP
echo "<h3>1. Basic PHP Test:</h3>";
echo "✅ PHP is working<br>";
echo "PHP Version: " . phpversion() . "<br>";

// Test 2: Check if we can include config
echo "<h3>2. Config Test:</h3>";
try {
    if (file_exists('includes/config.php')) {
        echo "✅ Config file exists<br>";
        require_once 'includes/config.php';
        echo "✅ Config loaded successfully<br>";
        echo "APP_LOGO_PATH: " . (defined('APP_LOGO_PATH') ? APP_LOGO_PATH : 'Not defined') . "<br>";
    } else {
        echo "❌ Config file not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Config error: " . $e->getMessage() . "<br>";
}

// Test 3: Check if we can include functions
echo "<h3>3. Functions Test:</h3>";
try {
    if (file_exists('includes/functions.php')) {
        echo "✅ Functions file exists<br>";
        require_once 'includes/functions.php';
        echo "✅ Functions loaded successfully<br>";
        if (function_exists('getLogoUrl')) {
            echo "✅ getLogoUrl function exists<br>";
        } else {
            echo "❌ getLogoUrl function not found<br>";
        }
    } else {
        echo "❌ Functions file not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Functions error: " . $e->getMessage() . "<br>";
}

// Test 4: Check landing page
echo "<h3>4. Landing Page Test:</h3>";
try {
    if (file_exists('public/landing.php')) {
        echo "✅ Landing page exists<br>";
        // Don't include it fully, just check syntax
        $content = file_get_contents('public/landing.php');
        if (strpos($content, 'getLogoUrl') !== false) {
            echo "✅ Landing page contains getLogoUrl call<br>";
        } else {
            echo "❌ Landing page missing getLogoUrl call<br>";
        }
    } else {
        echo "❌ Landing page not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Landing page error: " . $e->getMessage() . "<br>";
}

// Test 5: Check error log
echo "<h3>5. Error Log Test:</h3>";
$error_log = 'logs/error.log';
if (file_exists($error_log)) {
    echo "✅ Error log exists<br>";
    $errors = file_get_contents($error_log);
    if (!empty($errors)) {
        echo "Recent errors:<br>";
        echo "<pre style='background: #f0f0f0; padding: 10px; border: 1px solid #ccc;'>";
        echo htmlspecialchars(substr($errors, -2000)); // Last 2000 characters
        echo "</pre>";
    } else {
        echo "No recent errors in log<br>";
    }
} else {
    echo "❌ Error log not found<br>";
}

// Test 6: Check file permissions
echo "<h3>6. File Permissions Test:</h3>";
$files_to_check = [
    'includes/config.php',
    'includes/functions.php',
    'public/landing.php',
    'assets/images/logo.png'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        $perms = fileperms($file);
        echo "✅ $file exists (permissions: " . substr(sprintf('%o', $perms), -4) . ")<br>";
    } else {
        echo "❌ $file not found<br>";
    }
}

echo "<h3>7. Server Information:</h3>";
echo "Server: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "<br>";
echo "Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "<br>";
echo "Script Name: " . ($_SERVER['PHP_SELF'] ?? 'Unknown') . "<br>";
echo "Current Directory: " . getcwd() . "<br>";

echo "<h3>8. Test Complete</h3>";
echo "<p>If you can see this message, the basic PHP functionality is working.</p>";
echo "<p>Please share this output so I can help identify the specific issue.</p>";
?>
