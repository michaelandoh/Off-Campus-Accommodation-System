<?php
session_start();
include 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

echo "<h2>Location Dropdown Test</h2>";
echo "<p>Testing the location dropdown functionality...</p>";

// Test the location dropdown
try {
    // Get unique locations for filter dropdown
    $locations_stmt = $pdo->query("SELECT DISTINCT location FROM properties WHERE status = 'approved' AND location IS NOT NULL AND location != '' ORDER BY location");
    $locations = $locations_stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>Available Locations in Database:</h3>";
    if (empty($locations)) {
        echo "<p style='color: orange;'>No locations found in the database.</p>";
        echo "<p>This could mean:</p>";
        echo "<ul>";
        echo "<li>No properties have been added yet</li>";
        echo "<li>No properties have been approved yet</li>";
        echo "<li>Properties don't have location data</li>";
        echo "</ul>";
    } else {
        echo "<ul>";
        foreach ($locations as $location) {
            echo "<li>" . htmlspecialchars($location) . "</li>";
        }
        echo "</ul>";
        
        echo "<h3>Sample Dropdown HTML:</h3>";
        echo "<select class='form-control'>";
        echo "<option value=''>All Locations</option>";
        foreach ($locations as $loc) {
            echo "<option value='" . htmlspecialchars($loc) . "'>" . htmlspecialchars($loc) . "</option>";
        }
        echo "</select>";
    }
    
    // Check total properties
    $total_stmt = $pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'approved'");
    $total_properties = $total_stmt->fetchColumn();
    
    echo "<h3>Database Statistics:</h3>";
    echo "<ul>";
    echo "<li>Total approved properties: $total_properties</li>";
    echo "<li>Unique locations: " . count($locations) . "</li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Test Links:</h3>";
echo "<p><a href='search.php'>Test Search Page</a></p>";
echo "<p><a href='browse_properties.php'>Test Browse Properties Page</a></p>";
echo "<p><a href='index.php'>Back to Home</a></p>";
?>
