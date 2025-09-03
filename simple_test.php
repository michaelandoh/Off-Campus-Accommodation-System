<?php
// Simple test to check if PHP is working
echo "<h1>Simple PHP Test</h1>";
echo "<p>✅ PHP is working correctly!</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>PHP version: " . phpversion() . "</p>";

// Test if we can access the includes directory
if (file_exists('includes/config.php')) {
    echo "<p>✅ includes/config.php exists</p>";
} else {
    echo "<p>❌ includes/config.php does not exist</p>";
}

if (is_readable('includes/config.php')) {
    echo "<p>✅ includes/config.php is readable</p>";
} else {
    echo "<p>❌ includes/config.php is not readable</p>";
}

echo "<h2>Directory Listing Test</h2>";
$files = scandir('.');
echo "<ul>";
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        echo "<li>$file</li>";
    }
}
echo "</ul>";
?> 