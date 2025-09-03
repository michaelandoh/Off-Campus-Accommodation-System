<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Page Test Results</h1>";

// Test 1: Check if config.php works
echo "<h2>1. Testing config.php</h2>";
try {
    if (file_exists('includes/config.php')) {
        include 'includes/config.php';
        echo "✅ config.php loaded successfully<br>";
        
        // Test database connection
        if (isset($pdo)) {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
            $result = $stmt->fetch();
            echo "✅ Database connection successful. Users table has " . $result['count'] . " records<br>";
        } else {
            echo "❌ Database connection failed - \$pdo not set<br>";
        }
    } else {
        echo "❌ config.php file not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Test 2: Check if header.php works
echo "<h2>2. Testing header.php</h2>";
try {
    if (file_exists('includes/header.php')) {
        include 'includes/header.php';
        echo "✅ header.php loaded successfully<br>";
    } else {
        echo "❌ header.php file not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Test 3: Check if footer.php works
echo "<h2>3. Testing footer.php</h2>";
try {
    if (file_exists('includes/footer.php')) {
        include 'includes/footer.php';
        echo "✅ footer.php loaded successfully<br>";
    } else {
        echo "❌ footer.php file not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Test 4: Check session functionality
echo "<h2>4. Testing session functionality</h2>";
try {
    session_start();
    if (session_status() === PHP_SESSION_ACTIVE) {
        echo "✅ Sessions are working<br>";
    } else {
        echo "❌ Session issues detected<br>";
    }
} catch (Exception $e) {
    echo "❌ Session error: " . $e->getMessage() . "<br>";
}

// Test 5: Check if functions are available
echo "<h2>5. Testing function availability</h2>";
if (function_exists('isLoggedIn')) {
    echo "✅ isLoggedIn function exists<br>";
} else {
    echo "❌ isLoggedIn function not found<br>";
}

if (function_exists('redirect')) {
    echo "✅ redirect function exists<br>";
} else {
    echo "❌ redirect function not found<br>";
}

if (function_exists('logError')) {
    echo "✅ logError function exists<br>";
} else {
    echo "❌ logError function not found<br>";
}

if (function_exists('logActivity')) {
    echo "✅ logActivity function exists<br>";
} else {
    echo "❌ logActivity function not found<br>";
}

echo "<h2>6. Testing page links</h2>";
echo "<p>Try accessing these pages:</p>";
echo "<ul>";
echo "<li><a href='index.php' target='_blank'>Home Page (index.php)</a></li>";
echo "<li><a href='login.php' target='_blank'>Login Page (login.php)</a></li>";
echo "<li><a href='register.php' target='_blank'>Register Page (register.php)</a></li>";
echo "<li><a href='search.php' target='_blank'>Search Properties (search.php)</a></li>";
echo "<li><a href='messages/inbox.php' target='_blank'>Messages (messages/inbox.php)</a></li>";
echo "</ul>";

echo "<h2>Test Complete!</h2>";
echo "<p>If you see any ❌ errors above, those need to be fixed. If all show ✅, the pages should work properly.</p>";
?> 