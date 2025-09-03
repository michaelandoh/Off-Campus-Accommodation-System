<?php
/**
 * Custom Error Handler for Home Away From Home
 * Provides user-friendly error pages instead of technical PHP errors
 */

// Set error reporting for production (hide technical details)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '../logs/error.log');

// Custom error handler function
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $error_message = "Error [$errno]: $errstr in $errfile on line $errline";
    error_log($error_message);
    
    // Don't show technical errors to users in production
    if (ini_get('display_errors')) {
        // Development mode - show error
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
        echo "<h4>Development Error</h4>";
        echo "<p><strong>Error:</strong> $errstr</p>";
        echo "<p><strong>File:</strong> $errfile</p>";
        echo "<p><strong>Line:</strong> $errline</p>";
        echo "</div>";
    } else {
        // Production mode - redirect to error page
        header("Location: /nan_ana/error.php?type=system");
        exit;
    }
    
    return true;
}

// Set the custom error handler
set_error_handler("customErrorHandler");

// Exception handler
function customExceptionHandler($exception) {
    $error_message = "Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine();
    error_log($error_message);
    
    if (ini_get('display_errors')) {
        // Development mode
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
        echo "<h4>Development Exception</h4>";
        echo "<p><strong>Message:</strong> " . $exception->getMessage() . "</p>";
        echo "<p><strong>File:</strong> " . $exception->getFile() . "</p>";
        echo "<p><strong>Line:</strong> " . $exception->getLine() . "</p>";
        echo "</div>";
    } else {
        // Production mode
        header("Location: /nan_ana/error.php?type=exception");
        exit;
    }
}

// Set the custom exception handler
set_exception_handler("customExceptionHandler");

// Fatal error handler
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && $error['type'] === E_ERROR) {
        $error_message = "Fatal Error: " . $error['message'] . " in " . $error['file'] . " on line " . $error['line'];
        error_log($error_message);
        
        if (!ini_get('display_errors')) {
            header("Location: /nan_ana/error.php?type=fatal");
            exit;
        }
    }
});
?> 