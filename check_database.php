<?php
// Enable error display for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Structure Check</h2>";

try {
    include 'includes/config.php';
    
    // Check if database connection works
    $pdo->query("SELECT 1");
    echo "✅ Database connection successful<br><br>";
    
    // Check required tables
    $required_tables = [
        'users',
        'properties', 
        'messages',
        'landlord_verifications',
        'user_feedback'
    ];
    
    echo "<h3>Table Existence Check:</h3>";
    foreach ($required_tables as $table) {
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "✅ Table '$table' exists<br>";
            } else {
                echo "❌ Table '$table' does NOT exist<br>";
            }
        } catch (Exception $e) {
            echo "❌ Error checking table '$table': " . $e->getMessage() . "<br>";
        }
    }
    
    // Check users table structure
    echo "<br><h3>Users Table Structure:</h3>";
    try {
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $required_columns = ['id', 'name', 'email', 'password', 'role', 'status'];
        foreach ($required_columns as $col) {
            $found = false;
            foreach ($columns as $column) {
                if ($column['Field'] === $col) {
                    echo "✅ Column '$col' exists (Type: {$column['Type']})<br>";
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                echo "❌ Column '$col' is missing<br>";
            }
        }
    } catch (Exception $e) {
        echo "❌ Error checking users table structure: " . $e->getMessage() . "<br>";
    }
    
    // Check landlord_verifications table structure
    echo "<br><h3>Landlord Verifications Table Structure:</h3>";
    try {
        $stmt = $pdo->query("DESCRIBE landlord_verifications");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $required_columns = ['id', 'landlord_id', 'verification_type', 'document_path', 'verification_status', 'created_at'];
        foreach ($required_columns as $col) {
            $found = false;
            foreach ($columns as $column) {
                if ($column['Field'] === $col) {
                    echo "✅ Column '$col' exists (Type: {$column['Type']})<br>";
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                echo "❌ Column '$col' is missing<br>";
            }
        }
    } catch (Exception $e) {
        echo "❌ Error checking landlord_verifications table structure: " . $e->getMessage() . "<br>";
    }
    
    // Check user counts
    echo "<br><h3>User Statistics:</h3>";
    try {
        $stmt = $pdo->query("SELECT role, status, COUNT(*) as count FROM users GROUP BY role, status");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($results as $row) {
            echo "👤 {$row['role']} ({$row['status']}): {$row['count']} users<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error getting user statistics: " . $e->getMessage() . "<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}

echo "<br><h3>Check Complete</h3>";
echo "<p>If you see any ❌ errors above, those need to be addressed.</p>";
?>
