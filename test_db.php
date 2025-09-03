<?php
// Simple database connection test
include 'includes/config.php';

try {
    // Test basic connection
    echo "Database connection test:<br>";
    
    // Test if we can query the users table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "Users table exists and has " . $result['count'] . " records<br>";
    
    // Test if we can query the messages table
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM messages");
    $result = $stmt->fetch();
    echo "Messages table exists and has " . $result['count'] . " records<br>";
    
    echo "Database connection successful!";
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
} catch (Exception $e) {
    echo "General error: " . $e->getMessage();
}
?> 