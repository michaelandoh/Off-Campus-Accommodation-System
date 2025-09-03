<?php
/**
 * Development Configuration
 * Enable error display for debugging
 */

// Enable error display for development
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

// Override the production error handler temporarily
function devErrorHandler($errno, $errstr, $errfile, $errline) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
    echo "<h4>Development Error</h4>";
    echo "<p><strong>Error:</strong> $errstr</p>";
    echo "<p><strong>File:</strong> $errfile</p>";
    echo "<p><strong>Line:</strong> $errline</p>";
    echo "</div>";
    return true;
}

// Set development error handler
set_error_handler("devErrorHandler");

// Exception handler for development
function devExceptionHandler($exception) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
    echo "<h4>Development Exception</h4>";
    echo "<p><strong>Message:</strong> " . $exception->getMessage() . "</p>";
    echo "<p><strong>File:</strong> " . $exception->getFile() . "</p>";
    echo "<p><strong>Line:</strong> " . $exception->getLine() . "</p>";
    echo "</div>";
}

set_exception_handler("devExceptionHandler");
?>
