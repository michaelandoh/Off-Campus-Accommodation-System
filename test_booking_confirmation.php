<?php
session_start();
include 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Test the new booking statuses
echo "<h2>Booking Status Test</h2>";
echo "<p>Testing the new booking confirmation/rejection functionality...</p>";

// Check if the database has the new statuses
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'status'");
    $column_info = $stmt->fetch();
    
    if ($column_info) {
        echo "<p><strong>Current booking statuses:</strong></p>";
        echo "<ul>";
        // Extract ENUM values
        preg_match("/enum\((.*)\)/", $column_info['Type'], $matches);
        if (isset($matches[1])) {
            $enum_values = str_getcsv($matches[1], ',', "'");
            foreach ($enum_values as $value) {
                echo "<li>$value</li>";
            }
        }
        echo "</ul>";
    }
    
    // Check if response fields exist
    $stmt = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'landlord_response'");
    $landlord_response_exists = $stmt->fetch();
    
    $stmt = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'student_response'");
    $student_response_exists = $stmt->fetch();
    
    echo "<p><strong>Response fields:</strong></p>";
    echo "<ul>";
    echo "<li>landlord_response: " . ($landlord_response_exists ? "✅ Exists" : "❌ Missing") . "</li>";
    echo "<li>student_response: " . ($student_response_exists ? "✅ Exists" : "❌ Missing") . "</li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>New Booking Workflow:</h3>";
echo "<ol>";
echo "<li><strong>Student creates booking</strong> → Status: <code>pending</code></li>";
echo "<li><strong>Landlord approves</strong> → Status: <code>approved</code></li>";
echo "<li><strong>Student can now:</strong></li>";
echo "<ul>";
echo "<li><strong>Confirm booking</strong> → Status: <code>student_confirmed</code></li>";
echo "<li><strong>Reject booking</strong> → Status: <code>student_rejected</code></li>";
echo "</ul>";
echo "<li><strong>Landlord can complete</strong> → Status: <code>completed</code></li>";
echo "</ol>";

echo "<hr>";
echo "<p><a href='my_bookings.php'>View My Bookings</a> | <a href='dashboard/manage_bookings.php'>Manage Bookings (Landlord)</a></p>";
?>
