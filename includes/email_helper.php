<?php
/**
 * Simple email helper functions
 * Note: In a production environment, use a proper email service like PHPMailer, SendGrid, or AWS SES
 */

function sendPasswordResetEmail($email, $reset_link, $user_name) {
    $subject = "Password Reset Request - Home Away From Home";
    
    $message = "
    <html>
    <head>
        <title>Password Reset Request</title>
    </head>
    <body>
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2 style='color: #333;'>Password Reset Request</h2>
            <p>Hello " . htmlspecialchars($user_name) . ",</p>
            <p>We received a request to reset your password for your Home Away From Home account.</p>
            <p>Click the button below to reset your password:</p>
            <div style='text-align: center; margin: 30px 0;'>
                <a href='" . $reset_link . "' 
                   style='background-color: #007bff; color: white; padding: 12px 24px; 
                          text-decoration: none; border-radius: 5px; display: inline-block;'>
                    Reset Password
                </a>
            </div>
            <p>If you didn't request this password reset, you can safely ignore this email.</p>
            <p>This link will expire in 1 hour for security reasons.</p>
            <hr style='margin: 30px 0; border: none; border-top: 1px solid #eee;'>
            <p style='color: #666; font-size: 12px;'>
                This email was sent from Home Away From Home. 
                If you have any questions, please contact our support team.
            </p>
        </div>
    </body>
    </html>
    ";
    
    $headers = array(
        'MIME-Version: 1.0',
        'Content-type: text/html; charset=UTF-8',
        'From: Home Away From Home <noreply@hafh.com>',
        'Reply-To: support@hafh.com',
        'X-Mailer: PHP/' . phpversion()
    );
    
    // In a real application, you would use a proper email service
    // For now, we'll just return true to simulate success
    // return mail($email, $subject, $message, implode("\r\n", $headers));
    
    // For development/testing, you can log the email details
    error_log("Password reset email would be sent to: $email");
    error_log("Reset link: $reset_link");
    
    return true;
}

function sendWelcomeEmail($email, $user_name) {
    $subject = "Welcome to Home Away From Home!";
    
    $message = "
    <html>
    <head>
        <title>Welcome to Home Away From Home</title>
    </head>
    <body>
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2 style='color: #333;'>Welcome to Home Away From Home!</h2>
            <p>Hello " . htmlspecialchars($user_name) . ",</p>
            <p>Thank you for joining our community! We're excited to help you find the perfect place to call home.</p>
            <p>Here's what you can do next:</p>
            <ul>
                <li>Browse available properties</li>
                <li>Contact landlords directly</li>
                <li>Read reviews from other students</li>
                <li>Update your profile preferences</li>
            </ul>
            <p>If you have any questions, feel free to reach out to our support team.</p>
            <hr style='margin: 30px 0; border: none; border-top: 1px solid #eee;'>
            <p style='color: #666; font-size: 12px;'>
                Welcome to the Home Away From Home family! 🇬🇭
            </p>
        </div>
    </body>
    </html>
    ";
    
    $headers = array(
        'MIME-Version: 1.0',
        'Content-type: text/html; charset=UTF-8',
        'From: Home Away From Home <welcome@hafh.com>',
        'Reply-To: support@hafh.com',
        'X-Mailer: PHP/' . phpversion()
    );
    
    // In a real application, you would use a proper email service
    // return mail($email, $subject, $message, implode("\r\n", $headers));
    
    error_log("Welcome email would be sent to: $email");
    return true;
}
?> 