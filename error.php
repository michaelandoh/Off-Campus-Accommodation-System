<?php
session_start();

// Get error type from URL parameter
$error_type = $_GET['type'] ?? 'general';
$error_code = $_GET['code'] ?? '500';

// Define error messages based on type
$error_messages = [
    '404' => [
        'title' => 'Page Not Found',
        'message' => 'The page you\'re looking for doesn\'t exist.',
        'icon' => 'bi-search',
        'color' => 'warning'
    ],
    '403' => [
        'title' => 'Access Denied',
        'message' => 'You don\'t have permission to access this page.',
        'icon' => 'bi-shield-lock',
        'color' => 'danger'
    ],
    '500' => [
        'title' => 'Server Error',
        'message' => 'Something went wrong on our end. Please try again later.',
        'icon' => 'bi-exclamation-triangle',
        'color' => 'danger'
    ],
    'system' => [
        'title' => 'System Error',
        'message' => 'A system error occurred. Our team has been notified.',
        'icon' => 'bi-gear',
        'color' => 'danger'
    ],
    'exception' => [
        'title' => 'Application Error',
        'message' => 'An unexpected error occurred. Please try again.',
        'icon' => 'bi-bug',
        'color' => 'danger'
    ],
    'fatal' => [
        'title' => 'Critical Error',
        'message' => 'A critical error occurred. Please contact support if this persists.',
        'icon' => 'bi-exclamation-circle',
        'color' => 'danger'
    ],
    'database' => [
        'title' => 'Database Error',
        'message' => 'Unable to connect to the database. Please try again later.',
        'icon' => 'bi-database',
        'color' => 'danger'
    ],
    'general' => [
        'title' => 'Oops! Something went wrong',
        'message' => 'An unexpected error occurred. Please try again.',
        'icon' => 'bi-emoji-frown',
        'color' => 'secondary'
    ]
];

// Get error details
$error = $error_messages[$error_type] ?? $error_messages['general'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - Home Away From Home</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .error-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        
        .error-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .error-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .error-message {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .error-code {
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-family: monospace;
            color: #666;
            margin-bottom: 2rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
        }
        
        @media (max-width: 576px) {
            .error-container {
                padding: 2rem;
                margin: 1rem;
            }
            
            .error-title {
                font-size: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon text-<?= $error['color'] ?>">
            <i class="bi <?= $error['icon'] ?>"></i>
        </div>
        
        <h1 class="error-title"><?= htmlspecialchars($error['title']) ?></h1>
        
        <p class="error-message"><?= htmlspecialchars($error['message']) ?></p>
        
        <div class="error-code">
            Error Code: <?= htmlspecialchars($error_code) ?>
        </div>
        
        <div class="action-buttons">
            <a href="/nan_ana/index.php" class="btn btn-primary">
                <i class="bi bi-house"></i> Go Home
            </a>
            
            <a href="javascript:history.back()" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Go Back
            </a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/nan_ana/dashboard/" class="btn btn-outline-primary">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            <?php else: ?>
                <a href="/nan_ana/login.php" class="btn btn-outline-primary">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            <?php endif; ?>
        </div>
        
        <div class="mt-4">
            <small class="text-muted">
                If this problem persists, please contact our support team.
            </small>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 