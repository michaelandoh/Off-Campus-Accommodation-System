<?php
// Enable error display for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Debug Test - Function Availability</h2>";

// Test 1: Include config.php
echo "<h3>Test 1: Including config.php</h3>";
try {
    include 'includes/config.php';
    echo "✅ config.php included successfully<br>";
} catch (Exception $e) {
    echo "❌ Error including config.php: " . $e->getMessage() . "<br>";
}

// Test 2: Include auth.php
echo "<h3>Test 2: Including auth.php</h3>";
try {
    include 'includes/auth.php';
    echo "✅ auth.php included successfully<br>";
} catch (Exception $e) {
    echo "❌ Error including auth.php: " . $e->getMessage() . "<br>";
}

// Test 3: Include middleware.php
echo "<h3>Test 3: Including middleware.php</h3>";
try {
    include 'includes/middleware.php';
    echo "✅ middleware.php included successfully<br>";
} catch (Exception $e) {
    echo "❌ Error including middleware.php: " . $e->getMessage() . "<br>";
}

// Test 4: Check function availability
echo "<h3>Test 4: Function Availability</h3>";
$functions_to_test = [
    'isLoggedIn',
    'logUserActivity', 
    'requireVerifiedLandlord',
    'requireSearchAccess',
    'redirect',
    'logError',
    'logActivity'
];

foreach ($functions_to_test as $func) {
    if (function_exists($func)) {
        echo "✅ $func() is available<br>";
    } else {
        echo "❌ $func() is NOT available<br>";
    }
}

// Test 5: Database connection
echo "<h3>Test 5: Database Connection</h3>";
if (isset($pdo)) {
    try {
        $pdo->query("SELECT 1");
        echo "✅ Database connection working<br>";
    } catch (Exception $e) {
        echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ \$pdo variable not set<br>";
}

echo "<h3>Test Complete</h3>";
echo "<p>If you see any ❌ errors above, those need to be fixed.</p>";
?>
