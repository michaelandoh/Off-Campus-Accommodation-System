<?php
// Test script for the booking system
echo "<h1>Booking System Test</h1>";

try {
    // Test database connection
    include 'includes/config.php';
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Test if bookings table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'bookings'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Bookings table exists</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Bookings table does not exist - run the SQL script first</p>";
    }
    
    // Test if reservations table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'reservations'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Reservations table exists</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Reservations table does not exist - run the SQL script first</p>";
    }
    
    // Test if booking_messages table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'booking_messages'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Booking messages table exists</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Booking messages table does not exist - run the SQL script first</p>";
    }
    
    // Test properties table structure
    $stmt = $pdo->query("DESCRIBE properties");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('is_available', $columns)) {
        echo "<p style='color: green;'>✓ Properties table has is_available column</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Properties table missing is_available column</p>";
    }
    
    if (in_array('min_stay_days', $columns)) {
        echo "<p style='color: green;'>✓ Properties table has min_stay_days column</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Properties table missing min_stay_days column</p>";
    }
    
    // Test users table structure
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('booking_notifications', $columns)) {
        echo "<p style='color: green;'>✓ Users table has booking_notifications column</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Users table missing booking_notifications column</p>";
    }
    
    echo "<hr>";
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li>If any tables/columns are missing, run the SQL script: <code>database/add_booking_system.sql</code></li>";
    echo "<li>Test the booking functionality by logging in as a student and trying to book a property</li>";
    echo "<li>Test landlord booking management by logging in as a landlord</li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
?>
