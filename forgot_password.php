<?php
session_start();
include 'includes/config.php';
include 'includes/email_helper.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Generate reset token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Store reset token in database
        $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?");
        $stmt->execute([$token, $expires, $email]);
        
        // Create reset link
        $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/nan_ana/reset_password.php?token=" . $token;
        
        // Send password reset email
        if (sendPasswordResetEmail($user['email'], $reset_link, $user['name'])) {
            $message = "Password reset instructions have been sent to your email address. Please check your inbox.";
            
            // For development/testing, also show the reset link
            $message .= "<br><br><strong>Reset Link (for testing):</strong><br>";
            $message .= "<a href='$reset_link' target='_blank'>$reset_link</a>";
        } else {
            $error = "Failed to send reset email. Please try again.";
        }
        
    } else {
        $error = "No account found with that email address.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">🔑 Forgot Password</h3>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Enter your email address and we'll send you a link to reset your password.
                </p>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if (!empty($message)): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email" 
                               required 
                               placeholder="Enter your email address">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-envelope me-2"></i>Send Reset Link
                        </button>
                        <a href="login.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back to Login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 