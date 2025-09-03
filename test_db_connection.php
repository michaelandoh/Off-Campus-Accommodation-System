<?php
// Enable error display for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

// Database configuration
$host = 'localhost';
$dbname = 'homeaway';
$username = 'root';
$password = '';

echo "<h3>Connection Parameters:</h3>";
echo "Host: $host<br>";
echo "Database: $dbname<br>";
echo "Username: $username<br>";
echo "Password: " . (empty($password) ? '(empty)' : '(set)') . "<br><br>";

try {
    echo "<h3>Testing Connection:</h3>";
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    echo "✅ Database connection successful!<br><br>";
    
    // Test if users table exists
    echo "<h3>Testing Users Table:</h3>";
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Users table exists<br>";
        
        // Check table structure
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "Table structure:<br>";
        foreach ($columns as $column) {
            echo "- {$column['Field']} ({$column['Type']})<br>";
        }
        
        // Check if there are any users
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $count = $stmt->fetch()['count'];
        echo "<br>Total users: $count<br>";
        
    } else {
        echo "❌ Users table does NOT exist<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    
    // Check if database exists
    try {
        $pdo_no_db = new PDO("mysql:host=$host", $username, $password);
        $stmt = $pdo_no_db->query("SHOW DATABASES LIKE '$dbname'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Database '$dbname' exists<br>";
        } else {
            echo "❌ Database '$dbname' does NOT exist<br>";
        }
    } catch (PDOException $e2) {
        echo "❌ Cannot connect to MySQL server: " . $e2->getMessage() . "<br>";
    }
}

echo "<br><h3>Test Complete</h3>";
?>
