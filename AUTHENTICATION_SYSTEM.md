# Authentication System Documentation

## Overview
The Home Away From Home application now includes a comprehensive authentication system with role-based access control, secure session management, and user activity logging.

## Components

### 1. **Authentication System** (`includes/auth.php`)
- Secure session management
- Role-based access control
- Session timeout handling
- User activity logging
- Permission system

### 2. **Middleware System** (`includes/middleware.php`)
- Easy-to-use authentication checks
- Role-specific middleware
- Feature-based permissions
- Resource ownership validation

### 3. **Enhanced Login** (`login.php`)
- Secure login process
- Input validation
- Error handling
- Success/error messaging
- Activity logging

### 4. **Secure Logout** (`logout.php`)
- Secure session cleanup
- Activity logging
- Cookie cleanup
- Proper redirects

## Security Features

### **Session Security**
- ✅ Session timeout (30 minutes)
- ✅ Session ID regeneration (every 5 minutes)
- ✅ Secure session handling
- ✅ Session fixation protection

### **Authentication Security**
- ✅ Password hashing with `password_hash()`
- ✅ Input validation and sanitization
- ✅ SQL injection protection
- ✅ Failed login attempt logging

### **Access Control**
- ✅ Role-based permissions
- ✅ Feature-based access control
- ✅ Resource ownership validation
- ✅ Automatic redirects

## User Roles

### **Admin**
- Full system access
- User management
- Property approval/suspension
- System monitoring

### **Landlord**
- Property management
- Message communication
- Profile management
- Dashboard access

### **Student**
- Property browsing
- Message communication
- Profile management
- Dashboard access

## Usage Examples

### **Protecting Pages**

#### **Require Any Login:**
```php
<?php
require_once 'includes/middleware.php';
requireAuth();
// Page content here
?>
```

#### **Require Specific Role:**
```php
<?php
require_once 'includes/middleware.php';
requireAdmin(); // or requireLandlord(), requireStudent()
// Admin-only content here
?>
```

#### **Require Feature Permission:**
```php
<?php
require_once 'includes/middleware.php';
requireFeature('add_property');
// Property addition form here
?>
```

#### **Guest-Only Pages:**
```php
<?php
require_once 'includes/middleware.php';
requireGuest();
// Login/register forms here
?>
```

### **Checking Permissions in Templates**

#### **Role Checks:**
```php
<?php if (hasRole('admin')): ?>
    <a href="admin_panel.php">Admin Panel</a>
<?php endif; ?>

<?php if (hasAnyRole(['landlord', 'admin'])): ?>
    <a href="add_property.php">Add Property</a>
<?php endif; ?>
```

#### **Feature Checks:**
```php
<?php if (canAccess('send_messages')): ?>
    <a href="messages.php">Messages</a>
<?php endif; ?>
```

#### **User Information:**
```php
Welcome, <?= getCurrentUserName() ?>!
Your role: <?= getCurrentUserRole() ?>
```

### **Logging User Activity**
```php
// Log user actions
logUserActivity('property_added', 'Property ID: 123');
logUserActivity('message_sent', 'To: john@example.com');
logUserActivity('profile_updated');
```

## Available Functions

### **Authentication Functions**
- `isLoggedIn()` - Check if user is logged in
- `hasRole($role)` - Check if user has specific role
- `hasAnyRole($roles)` - Check if user has any of the roles
- `requireLogin()` - Require user to be logged in
- `requireRole($role)` - Require specific role
- `requireAnyRole($roles)` - Require any of the roles

### **User Information Functions**
- `getCurrentUserId()` - Get current user ID
- `getCurrentUserName()` - Get current user name
- `getCurrentUserRole()` - Get current user role
- `getDashboardUrl()` - Get user's dashboard URL

### **Permission Functions**
- `canAccess($feature)` - Check if user can access feature
- `requirePermission($feature)` - Require feature permission
- `isOwnResource($resource_user_id)` - Check resource ownership
- `requireOwnership($resource_user_id)` - Require resource ownership

### **Security Functions**
- `secureLogout()` - Secure logout process
- `logUserActivity($action, $details)` - Log user activity
- `redirectToDashboard()` - Redirect to appropriate dashboard

## Available Features

### **Property Management**
- `add_property` - Landlords and admins
- `edit_property` - Landlords and admins
- `delete_property` - Landlords and admins
- `manage_own_properties` - Landlords only

### **User Management**
- `manage_users` - Admins only
- `manage_properties` - Admins only

### **Communication**
- `send_messages` - All authenticated users
- `view_messages` - All authenticated users
- `contact_landlord` - Students only

### **General Features**
- `browse_properties` - All authenticated users
- `view_dashboard` - All authenticated users
- `reset_password` - All authenticated users
- `edit_profile` - All authenticated users

## Middleware Functions

### **Role-Based Middleware**
- `requireAuth()` - Any authenticated user
- `requireAdmin()` - Admin only
- `requireLandlord()` - Landlord only
- `requireStudent()` - Student only
- `requireAnyUser()` - Any authenticated user

### **Feature-Based Middleware**
- `requireFeature($feature)` - Specific feature permission
- `requirePropertyAccess()` - Property management access
- `requireMessageAccess()` - Messaging access
- `requireDashboardAccess()` - Dashboard access

### **Resource Middleware**
- `requireResourceOwnership($resource_user_id)` - Resource ownership
- `requireGuest()` - Guest-only pages

## Session Management

### **Session Timeout**
- Default: 30 minutes
- Automatic logout on inactivity
- Session regeneration every 5 minutes

### **Session Security**
- Secure session handling
- Session fixation protection
- Proper session cleanup on logout

## Error Handling

### **Authentication Errors**
- Invalid credentials
- Session expiration
- Access denied
- Permission denied

### **User Feedback**
- Clear error messages
- Success confirmations
- Redirect to intended URL after login

## Logging System

### **Activity Logs**
- User logins/logouts
- Feature usage
- Resource modifications
- Security events

### **Error Logs**
- Failed login attempts
- Permission violations
- System errors
- Security incidents

## Best Practices

### **Page Protection**
1. Always include middleware at the top of protected pages
2. Use specific role requirements when possible
3. Implement feature-based permissions for granular control
4. Log important user actions

### **Security**
1. Never expose sensitive information in error messages
2. Always validate user input
3. Use prepared statements for database queries
4. Log security-related events

### **User Experience**
1. Provide clear error messages
2. Redirect to intended URL after login
3. Show appropriate content based on user role
4. Maintain session state properly

## Configuration

### **Session Settings**
```php
// Session timeout (30 minutes)
$session_timeout = 1800;

// Session regeneration interval (5 minutes)
$regeneration_interval = 300;
```

### **Permission Configuration**
```php
$permissions = [
    'manage_users' => ['admin'],
    'add_property' => ['landlord', 'admin'],
    'send_messages' => ['student', 'landlord', 'admin'],
    // Add more permissions as needed
];
```

## Testing

### **Login Testing**
1. Test with valid credentials
2. Test with invalid credentials
3. Test session timeout
4. Test role-based redirects

### **Permission Testing**
1. Test access to protected pages
2. Test role-specific features
3. Test resource ownership
4. Test feature permissions

### **Security Testing**
1. Test session fixation protection
2. Test SQL injection protection
3. Test XSS protection
4. Test CSRF protection

## Troubleshooting

### **Common Issues**

1. **Session not working**
   - Check session configuration
   - Verify session storage permissions
   - Check for session conflicts

2. **Permission denied errors**
   - Verify user role in database
   - Check permission configuration
   - Ensure proper middleware usage

3. **Login redirects not working**
   - Check intended URL storage
   - Verify redirect logic
   - Test session variables

### **Debug Mode**
```php
// Enable debug mode for authentication
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## Future Enhancements

1. **Two-factor authentication**
2. **Password strength requirements**
3. **Account lockout after failed attempts**
4. **Email verification for new accounts**
5. **Remember me functionality**
6. **Social login integration**
7. **API authentication**
8. **Audit trail for sensitive actions** 