# Password Reset Functionality Setup

## Overview
This application now includes a complete password reset system that allows users to reset their passwords via email.

## Files Created/Modified

### New Files:
- `forgot_password.php` - Page where users request password reset
- `reset_password.php` - Page where users set new password
- `includes/email_helper.php` - Email sending functions
- `database/add_password_reset_fields.sql` - Database migration script

### Modified Files:
- `login.php` - Added forgot password link and improved UI
- `database/homeaway_schema.sql` - Updated with password reset fields

## Database Setup

### Option 1: Fresh Installation
If you're setting up the database for the first time, the updated schema already includes the password reset fields.

### Option 2: Existing Database
If you have an existing database, run the migration script:

```sql
-- Run this SQL to add password reset fields
ALTER TABLE users 
ADD COLUMN reset_token VARCHAR(64) NULL,
ADD COLUMN reset_expires TIMESTAMP NULL;

-- Add index for better performance
CREATE INDEX idx_reset_token ON users(reset_token);
```

## How It Works

### 1. User Requests Password Reset
- User goes to login page and clicks "Forgot Password?"
- User enters their email address
- System generates a secure token and stores it in the database
- System sends an email with a reset link (or shows it for testing)

### 2. User Resets Password
- User clicks the reset link from their email
- System validates the token and checks if it's expired
- User enters a new password
- System updates the password and clears the reset token

### 3. Security Features
- Tokens expire after 1 hour
- Tokens are cryptographically secure (32 bytes random)
- Passwords are properly hashed using PHP's password_hash()
- Reset tokens are cleared after use

## Email Configuration

### For Development/Testing:
The current setup shows the reset link on the page for easy testing. Check the browser console or server logs for email details.

### For Production:
To enable actual email sending:

1. **Option A: Use PHP's mail() function**
   - Uncomment the mail() line in `includes/email_helper.php`
   - Configure your server's mail settings

2. **Option B: Use a proper email service**
   - Install PHPMailer: `composer require phpmailer/phpmailer`
   - Or use SendGrid, AWS SES, or similar services
   - Update the email helper functions accordingly

## Testing the Feature

1. **Request Password Reset:**
   - Go to `/nan_ana/login.php`
   - Click "Forgot Password?"
   - Enter an existing email address
   - Submit the form

2. **Reset Password:**
   - Copy the reset link from the success message
   - Open the link in a new tab
   - Enter a new password
   - Submit the form

3. **Login with New Password:**
   - Go back to login page
   - Use the new password to log in

## Security Considerations

- ✅ Tokens expire after 1 hour
- ✅ Tokens are cryptographically secure
- ✅ Passwords are properly hashed
- ✅ Reset tokens are cleared after use
- ✅ Input validation and sanitization
- ✅ SQL injection protection with prepared statements

## Customization

### Email Templates
Edit the email templates in `includes/email_helper.php` to match your branding.

### Token Expiration
Change the expiration time in `forgot_password.php`:
```php
$expires = date('Y-m-d H:i:s', strtotime('+1 hour')); // Change to desired time
```

### Password Requirements
Modify password validation in `reset_password.php`:
```php
if (strlen($password) < 6) { // Change minimum length
    $error = "Password must be at least 6 characters long.";
}
```

## Troubleshooting

### Common Issues:

1. **Reset link not working:**
   - Check if the database migration was run
   - Verify the token exists in the database
   - Check if the token has expired

2. **Email not sending:**
   - Check server mail configuration
   - Look for errors in server logs
   - Consider using a proper email service

3. **Database errors:**
   - Ensure the password reset fields exist in the users table
   - Check database connection settings

### Debug Mode:
Enable error logging to see what's happening:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Next Steps

For a production environment, consider:

1. **Rate Limiting:** Prevent abuse by limiting reset requests per email
2. **Email Verification:** Require email verification before allowing password reset
3. **Audit Logging:** Log password reset attempts for security monitoring
4. **CAPTCHA:** Add CAPTCHA to prevent automated attacks
5. **SMS Verification:** Add SMS verification as an additional security layer 