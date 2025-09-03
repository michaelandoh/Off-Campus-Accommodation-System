<?php
// Enable error display for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Login Page Debug Test</h2>";

// Test 1: Start session
echo "<h3>Test 1: Session</h3>";
try {
    session_start();
    echo "✅ Session started successfully<br>";
} catch (Exception $e) {
    echo "❌ Session error: " . $e->getMessage() . "<br>";
}

// Test 2: Include config.php
echo "<h3>Test 2: Config.php</h3>";
try {
    include 'includes/config.php';
    echo "✅ config.php included successfully<br>";
} catch (Exception $e) {
    echo "❌ config.php error: " . $e->getMessage() . "<br>";
}

// Test 3: Include auth.php
echo "<h3>Test 3: Auth.php</h3>";
try {
    include 'includes/auth.php';
    echo "✅ auth.php included successfully<br>";
} catch (Exception $e) {
    echo "❌ auth.php error: " . $e->getMessage() . "<br>";
}

// Test 4: Check if functions exist
echo "<h3>Test 4: Function Availability</h3>";
$functions = ['isLoggedIn', 'logActivity', 'redirect'];
foreach ($functions as $func) {
    if (function_exists($func)) {
        echo "✅ $func() exists<br>";
    } else {
        echo "❌ $func() does NOT exist<br>";
    }
}

// Test 5: Database connection
echo "<h3>Test 5: Database Connection</h3>";
if (isset($pdo)) {
    try {
        $pdo->query("SELECT 1");
        echo "✅ Database connection working<br>";
    } catch (Exception $e) {
        echo "❌ Database error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ \$pdo variable not set<br>";
}

// Test 6: Test isLoggedIn function
echo "<h3>Test 6: isLoggedIn Function</h3>";
try {
    $result = isLoggedIn();
    echo "✅ isLoggedIn() returned: " . ($result ? 'true' : 'false') . "<br>";
} catch (Exception $e) {
    echo "❌ isLoggedIn() error: " . $e->getMessage() . "<br>";
}

echo "<h3>Test Complete</h3>";
echo "<p>If you see any ❌ errors above, those are causing the 500 error.</p>";
?>
