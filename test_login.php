<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing login page components...<br>";

// Test 1: Check if config.php can be included
try {
    include 'includes/config.php';
    echo "✓ config.php included successfully<br>";
} catch (Exception $e) {
    echo "✗ Error including config.php: " . $e->getMessage() . "<br>";
}

// Test 2: Check if auth.php can be included
try {
    include 'includes/auth.php';
    echo "✓ auth.php included successfully<br>";
} catch (Exception $e) {
    echo "✗ Error including auth.php: " . $e->getMessage() . "<br>";
}

// Test 3: Check if header.php can be included
try {
    include 'includes/header.php';
    echo "✓ header.php included successfully<br>";
} catch (Exception $e) {
    echo "✗ Error including header.php: " . $e->getMessage() . "<br>";
}

// Test 4: Check database connection
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "✓ Database connection successful. Users table has " . $result['count'] . " records<br>";
} catch (PDOException $e) {
    echo "✗ Database error: " . $e->getMessage() . "<br>";
}

// Test 5: Check if functions are available
if (function_exists('isLoggedIn')) {
    echo "✓ isLoggedIn function exists<br>";
} else {
    echo "✗ isLoggedIn function not found<br>";
}

if (function_exists('redirectToDashboard')) {
    echo "✓ redirectToDashboard function exists<br>";
} else {
    echo "✗ redirectToDashboard function not found<br>";
}

if (function_exists('logUserActivity')) {
    echo "✓ logUserActivity function exists<br>";
} else {
    echo "✗ logUserActivity function not found<br>";
}

if (function_exists('handleDatabaseError')) {
    echo "✓ handleDatabaseError function exists<br>";
} else {
    echo "✗ handleDatabaseError function not found<br>";
}

echo "<br>Test completed!";
?> 