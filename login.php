<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Include the essential files
include 'includes/config.php';
include 'includes/auth.php';



// Check if user is already logged in
if (isLoggedIn()) {
    // Redirect to appropriate dashboard based on role
    $role = $_SESSION['role'] ?? 'student';
    switch ($role) {
        case 'admin':
            redirect('/nan_ana/dashboard/admin_dashboard.php');
            break;
        case 'landlord':
            redirect('/nan_ana/dashboard/landlord_dashboard.php');
            break;
        case 'student':
            redirect('/nan_ana/dashboard/student_dashboard.php');
            break;
        default:
            redirect('/nan_ana/index.php');
    }
}

$error = '';
$message = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validate input
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        try {
            // Check if user exists and password is correct
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_activity'] = time();
                
                // Log successful login
                $log_message = "User: {$user['name']} ({$user['role']}) - Action: login - IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
                logActivity($log_message, $user['id']);
                
                // Redirect to appropriate dashboard
                switch ($user['role']) {
                    case 'admin':
                        redirect('/nan_ana/dashboard/admin_dashboard.php');
                        break;
                    case 'landlord':
                        redirect('/nan_ana/dashboard/landlord_dashboard.php');
                        break;
                    case 'student':
                        redirect('/nan_ana/dashboard/student_dashboard.php');
                        break;
                    default:
                        redirect('/nan_ana/index.php');
                }
            } else {
                // Log failed login attempt
                logError("Failed login attempt for email: $email", 'SECURITY');
                $error = "Invalid email or password.";
            }
        } catch (PDOException $e) {
            $error = "Database error. Please try again.";
            logError("Login database error: " . $e->getMessage(), 'DATABASE');
        }
    }
}

// Handle error messages from URL parameters
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'session_expired':
            $error = "Your session has expired. Please log in again.";
            break;
        case 'login_required':
            $error = "Please log in to access this page.";
            break;
        case 'login_required_for_search':
            $error = "Please log in to search for properties.";
            break;
        default:
            $error = "An error occurred. Please try again.";
    }
}

// Handle success messages from URL parameters
if (isset($_GET['message'])) {
    switch ($_GET['message']) {
        case 'logged_out':
            $message = "You have been successfully logged out.";
            break;
        case 'password_reset':
            $message = "Your password has been reset successfully. Please log in with your new password.";
            break;
        case 'account_created':
            $message = "Account created successfully! Please log in.";
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Home Away From Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/nan_ana/assets/css/style.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card login-card">
                    <div class="card-header login-header text-center py-4">
                        <h3 class="mb-0">
                            <i class="bi bi-house-door me-2"></i>
                            Home Away From Home
                        </h3>
                        <p class="mb-0 mt-2">🔐 Login to Your Account</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <?= htmlspecialchars($error) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="bi bi-check-circle me-2"></i>
                                <?= htmlspecialchars($message) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="my-4">
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope me-2"></i>Email Address
                                </label>
                                <input type="email" 
                                       id="email"
                                       name="email" 
                                       required 
                                       class="form-control form-control-lg"
                                       placeholder="Enter your email"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock me-2"></i>Password
                                </label>
                                <input type="password" 
                                       id="password"
                                       name="password" 
                                       required 
                                       class="form-control form-control-lg"
                                       placeholder="Enter your password">
                            </div>
                            
                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                </button>
                                
                                <div class="row">
                                    <div class="col-6">
                                        <a href="forgot_password.php" class="btn btn-outline-secondary w-100">
                                            <i class="bi bi-question-circle me-2"></i>Forgot Password?
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="register.php" class="btn btn-outline-primary w-100">
                                            <i class="bi bi-person-plus me-2"></i>Create Account
                                        </a>
                                    </div>
                                </div>
                                
                                <a href="index.php" class="btn btn-link text-decoration-none">
                                    <i class="bi bi-arrow-left me-2"></i>Back to Home
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <p class="text-white mb-0">
                        <small>&copy; <?= date('Y') ?> Home Away From Home. All rights reserved.</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
