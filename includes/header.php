<?php 
if (session_status() === PHP_SESSION_NONE) session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home Away From Home</title>
    <meta name="viewport" content="width=1200, initial-scale=1, maximum-scale=1, user-scalable=no">

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/nan_ana/assets/css/style.css">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body {
            background: url('/nan_ana/assets/img/background.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: #212529;
            display: flex;
            flex-direction: column;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #000000;
            padding: 20px;
            overflow-y: auto;
            border-right: 1px solid #333;
            box-shadow: 2px 0 6px rgba(0, 0, 0, 0.3);
            z-index: 1040;
        }

        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            margin: 15px 0;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .content-wrapper {
            flex: 1;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.9);
            min-height: calc(100vh - 200px);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .content-wrapper {
                padding: 20px;
                min-height: calc(100vh - 150px);
            }
        }

        .dropdown-menu {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            position: absolute;
            z-index: 1000;
        }

        .dropdown-menu a {
            color: #212529;
            margin: 0;
            padding: 8px 16px;
        }

        .dropdown-menu a:hover {
            background-color: rgba(0, 123, 255, 0.1);
        }

        /* Ensure dropdown works in sidebar */
        .sidebar .dropdown {
            position: relative;
        }

        .sidebar .dropdown-menu {
            position: absolute;
            left: 100%;
            top: 0;
            margin-left: 5px;
            min-width: 200px;
        }

        @media (max-width: 768px) {
            .sidebar .dropdown-menu {
                position: static;
                margin-left: 0;
                margin-top: 10px;
                box-shadow: none;
                border: 1px solid rgba(255, 255, 255, 0.2);
                background-color: rgba(255, 255, 255, 0.1);
            }
            
            .sidebar .dropdown-menu a {
                color: #ffffff;
            }
            
            .sidebar .dropdown-menu a:hover {
                background-color: rgba(255, 255, 255, 0.2);
            }
        }

        img.logo {
            height: 50px;
            margin-bottom: 20px;
        }

        /* Mobile menu toggle button */
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1050;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 5px;
            padding: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
        }

        /* Hide sidebar by default on dashboard pages; show when toggled */
        body.dashboard-header-active .sidebar {
            display: none !important;
        }
        
        body.dashboard-header-active .main-content {
            margin-left: 0 !important;
            width: 100% !important;
        }
        
        body.dashboard-header-active .mobile-menu-toggle {
            display: none !important;
        }

        /* Dashboard header sidebar toggle button */
        .navbar .btn-outline-light {
            border-color: rgba(255, 255, 255, 0.5);
            color: rgba(255, 255, 255, 0.9);
        }

        .navbar .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.8);
            color: white;
        }

        .navbar .btn-outline-light:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
        }

        /* Animation for sidebar toggle button icon */
        .navbar .btn-outline-light i {
            transition: transform 0.3s ease;
            font-size: 1.1rem;
        }

        body.sidebar-visible .navbar .btn-outline-light i {
            transform: rotate(180deg);
        }

        /* Ensure the toggle button is visible on all screen sizes */
        @media (max-width: 768px) {
            .navbar .btn-outline-light {
                margin-right: 0.5rem !important;
                padding: 0.375rem 0.75rem;
            }
        }

        /* Make the toggle button more prominent */
        .navbar .btn-outline-light {
            min-width: 40px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Show sidebar when toggle button is clicked */
        body.sidebar-visible .sidebar {
            display: block !important;
        }

        body.sidebar-visible .main-content {
            margin-left: 250px !important;
            width: calc(100% - 250px) !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            body.sidebar-visible .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }
    </style>
    <style>
        /* Force desktop layout on all screen sizes */
        @media (max-width: 768px) {
            .sidebar {
                transform: none !important;
                display: block !important;
            }
            .main-content {
                margin-left: 250px !important;
                width: calc(100% - 250px) !important;
            }
            .mobile-menu-toggle {
                display: none !important;
            }
            .content-wrapper {
                padding: 30px !important;
                min-height: calc(100vh - 200px) !important;
            }
            /* Keep dropdown styling consistent with desktop */
            .sidebar .dropdown-menu {
                position: absolute !important;
                left: 100% !important;
                top: 0 !important;
                margin-left: 5px !important;
                min-width: 200px !important;
                box-shadow: 2px 0 6px rgba(0, 0, 0, 0.3) !important;
                background-color: #f8f9fa !important;
                border: 1px solid #dee2e6 !important;
            }
            .sidebar .dropdown-menu a {
                color: #212529 !important;
            }
            .sidebar .dropdown-menu a:hover {
                background-color: rgba(0, 123, 255, 0.1) !important;
            }
        }
    </style>
</head>
<body>

<!-- Mobile Menu Toggle Button -->
<button class="mobile-menu-toggle d-md-none" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
</button>



<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="/nan_ana/index.php" class="d-flex align-items-center mb-3">
            <img src="/nan_ana/assets/img/logo.png" alt="Logo" class="logo me-2">
            <strong>Home Away</strong>
        </a>

                         <a href="/nan_ana/index.php"><i class="bi bi-house-door-fill me-2"></i> Home</a>
                 <a href="/nan_ana/browse_properties.php"><i class="bi bi-search me-2"></i> Search Properties</a>
                 <a href="/nan_ana/#about"><i class="bi bi-info-circle me-2"></i> About</a>
                 <a href="/nan_ana/#contact"><i class="bi bi-envelope me-2"></i> Contact</a>
                 <a href="/nan_ana/includes/terms.php"><i class="bi bi-file-earmark-text me-2"></i> Terms</a>
                 <a href="/nan_ana/feedback.php"><i class="bi bi-chat-dots me-2"></i> Feedback</a>
                 <a href="/nan_ana/help.php"><i class="bi bi-question-circle me-2"></i> Help & Support</a>

        <hr>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/nan_ana/dashboard/"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <div class="dropdown">
                <a class="dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    👤 <?= htmlspecialchars($_SESSION['name']) ?>
                </a>
                <ul class="dropdown-menu" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="/nan_ana/profile.php">Profile</a></li>
                    <li><a class="dropdown-item" href="/nan_ana/messages.php">Messages</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="/nan_ana/logout.php">Logout</a></li>
                </ul>
            </div>
        <?php else: ?>
            <a href="/nan_ana/login.php">Login</a>
            <a href="/nan_ana/register.php">Register</a>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="content-wrapper">
