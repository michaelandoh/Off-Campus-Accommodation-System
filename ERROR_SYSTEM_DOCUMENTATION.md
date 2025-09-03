# Error Handling System Documentation

## Overview
The Home Away From Home application now includes a comprehensive error handling system that provides user-friendly error pages instead of technical PHP errors.

## Components

### 1. **Error Handler** (`includes/error_handler.php`)
- Custom error handler for PHP errors
- Exception handler for uncaught exceptions
- Fatal error handler
- Development vs Production mode handling

### 2. **Error Page** (`error.php`)
- User-friendly error display
- Different error types with appropriate messages
- Navigation options for users
- Responsive design

### 3. **404 Page** (`404.php`)
- Specialized page for "Not Found" errors
- Helpful suggestions for navigation
- Clean, modern design

### 4. **Error Utilities** (`includes/error_utils.php`)
- Helper functions for consistent error handling
- Message display functions
- Validation utilities
- Security functions

### 5. **Configuration** (`includes/config.php`)
- Updated with error handling integration
- Database error handling
- Helper functions
- Logging capabilities

### 6. **Server Configuration** (`.htaccess`)
- Custom error page routing
- Security headers
- File access restrictions
- URL rewriting rules

## Error Types

### **404 - Page Not Found**
- **URL**: `/nan_ana/404.php`
- **Trigger**: Invalid URLs, missing pages
- **Features**: Navigation suggestions, helpful links

### **403 - Access Denied**
- **URL**: `/nan_ana/error.php?type=403&code=403`
- **Trigger**: Unauthorized access attempts
- **Features**: Security-focused messaging

### **500 - Server Error**
- **URL**: `/nan_ana/error.php?type=500&code=500`
- **Trigger**: Server-side errors
- **Features**: Generic error message

### **Database Error**
- **URL**: `/nan_ana/error.php?type=database&code=500`
- **Trigger**: Database connection issues
- **Features**: Technical error logging

### **System Error**
- **URL**: `/nan_ana/error.php?type=system&code=500`
- **Trigger**: PHP errors in production
- **Features**: Error logging, user-friendly display

### **Exception Error**
- **URL**: `/nan_ana/error.php?type=exception&code=500`
- **Trigger**: Uncaught exceptions
- **Features**: Error logging, graceful handling

### **Fatal Error**
- **URL**: `/nan_ana/error.php?type=fatal&code=500`
- **Trigger**: Critical PHP errors
- **Features**: Emergency error handling

## Usage Examples

### **Displaying Error Messages**
```php
// Show error message
showError("Invalid email format", "warning", "/nan_ana/login.php");

// Show success message
showSuccess("Profile updated successfully", "/nan_ana/profile.php");

// Display messages in template
echo displayMessages();
```

### **Database Error Handling**
```php
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    handleDatabaseError($e, "user lookup");
}
```

### **Permission Checking**
```php
// Check if user is logged in
checkPermission();

// Check for specific role
checkPermission('admin');
```

### **Form Validation**
```php
$errors = validateRequired($_POST, ['name', 'email', 'password']);

if (!empty($errors)) {
    showError(formatError($errors), "danger");
    exit;
}
```

## Development vs Production

### **Development Mode**
- Technical errors displayed
- Detailed error information
- Debug-friendly messages
- Error logging enabled

### **Production Mode**
- User-friendly error pages
- No technical details shown
- Error logging to files
- Secure error handling

## Logging System

### **Error Logs**
- Location: `logs/error.log`
- Format: `[timestamp] [TYPE] message`
- Types: ERROR, DATABASE, SYSTEM, EXCEPTION

### **Activity Logs**
- Location: `logs/activity.log`
- Format: `[timestamp] [ACTIVITY] User: ID - message`
- Tracks user actions and system events

### **PHP Error Logs**
- Location: `logs/php_errors.log`
- Standard PHP error logging
- Configured via .htaccess

## Security Features

### **Error Page Security**
- No sensitive information exposed
- Proper HTTP status codes
- Security headers enabled
- CSRF protection available

### **File Protection**
- Sensitive files blocked via .htaccess
- Log files protected
- Database files secured
- Configuration files hidden

### **Input Validation**
- Sanitization functions
- Email validation
- Password strength checking
- Required field validation

## Configuration

### **Error Reporting**
```php
// Development
ini_set('display_errors', 1);

// Production
ini_set('display_errors', 0);
ini_set('log_errors', 1);
```

### **Logging Paths**
```php
define('LOG_PATH', __DIR__ . '/../logs/');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
```

### **Site Configuration**
```php
define('SITE_NAME', 'Home Away From Home');
define('SITE_URL', 'http://localhost/nan_ana');
```

## Testing Error Pages

### **Test URLs**
- 404: Visit any non-existent page
- 403: Try to access protected files
- 500: Trigger a database error
- Custom: `/nan_ana/error.php?type=general&code=500`

### **Development Testing**
```php
// Trigger an error for testing
trigger_error("Test error message", E_USER_WARNING);

// Throw an exception
throw new Exception("Test exception");
```

## Maintenance

### **Log Rotation**
- Monitor log file sizes
- Implement log rotation if needed
- Archive old logs

### **Error Monitoring**
- Check error logs regularly
- Monitor for patterns
- Address recurring issues

### **Performance**
- Error pages are lightweight
- Minimal database queries
- Fast loading times
- Responsive design

## Troubleshooting

### **Common Issues**

1. **Error pages not showing**
   - Check .htaccess configuration
   - Verify file permissions
   - Test Apache mod_rewrite

2. **Logs not being created**
   - Check directory permissions
   - Verify log path configuration
   - Test write permissions

3. **Development errors showing in production**
   - Check display_errors setting
   - Verify error handler inclusion
   - Test error handling flow

### **Debug Mode**
To enable debug mode temporarily:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## Best Practices

1. **Always use error handling functions**
2. **Log errors appropriately**
3. **Never expose sensitive information**
4. **Provide helpful user messages**
5. **Test error scenarios**
6. **Monitor error logs regularly**
7. **Keep error pages updated**
8. **Use consistent error formatting**

## Future Enhancements

1. **Email notifications for critical errors**
2. **Error analytics and reporting**
3. **Custom error pages for different sections**
4. **Error recovery mechanisms**
5. **Automated error monitoring**
6. **Error page A/B testing**
7. **Multilingual error messages**
8. **Error page customization per user role** 