<?php
// Dashboard Header Component
// This provides navigation for all dashboard pages

// Get current user info
$current_user_id = $_SESSION['user_id'] ?? null;
$current_user_role = $_SESSION['role'] ?? '';
$current_user_name = $_SESSION['name'] ?? '';

// Get user status for landlords
$user_status = null;
if ($current_user_role === 'landlord' && $current_user_id) {
    $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->execute([$current_user_id]);
    $user_status = $stmt->fetchColumn();
}

// Add body class to hide sidebar when dashboard header is present
echo '<script>document.body.classList.add("dashboard-header-active");</script>';
?>

<!-- Dashboard Navigation Header -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">
                     <!-- Sidebar Toggle Button -->
                     <button class="btn btn-outline-light me-3" onclick="toggleDashboardSidebar()" title="Toggle Sidebar (Press S)" data-bs-toggle="tooltip" data-bs-placement="bottom">
                         <i class="bi bi-list"></i>
                     </button>

                     <!-- Brand/Logo -->
                     <a class="navbar-brand" href="/nan_ana/index.php">
                         <img src="/nan_ana/assets/img/logo.png" alt="Logo" class="me-2" style="height: 35px;">
                         <strong>Home</strong>
                     </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#dashboardNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Items -->
        <div class="collapse navbar-collapse" id="dashboardNavbar">
            <ul class="navbar-nav me-auto">
                <!-- Dashboard Home -->
                <li class="nav-item">
                    <?php if ($current_user_role === 'admin'): ?>
                        <a class="nav-link" href="/nan_ana/dashboard/admin_dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    <?php elseif ($current_user_role === 'landlord'): ?>
                        <a class="nav-link" href="/nan_ana/dashboard/landlord_dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    <?php elseif ($current_user_role === 'student'): ?>
                        <a class="nav-link" href="/nan_ana/dashboard/student_dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    <?php endif; ?>
                </li>

                <!-- Admin Navigation -->
                <?php if ($current_user_role === 'admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-gear me-1"></i>Management
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/nan_ana/dashboard/manage_users.php">
                                <i class="bi bi-people me-2"></i>Manage Users
                            </a></li>
                            <li><a class="dropdown-item" href="/nan_ana/dashboard/manage_properties.php">
                                <i class="bi bi-house me-2"></i>Manage Properties
                            </a></li>
                            <li><a class="dropdown-item" href="/nan_ana/dashboard/manage_verifications.php">
                                <i class="bi bi-shield-check me-2"></i>Landlord Verifications
                            </a></li>
                            <li><a class="dropdown-item" href="/nan_ana/dashboard/manage_support.php">
                                <i class="bi bi-headset me-2"></i>Support Tickets
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/nan_ana/dashboard/system_stats.php">
                                <i class="bi bi-graph-up me-2"></i>System Statistics
                            </a></li>
                        </ul>
                    </li>
                <?php endif; ?>

                <!-- Landlord Navigation -->
                <?php if ($current_user_role === 'landlord'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-house me-1"></i>Properties
                        </a>
                        <ul class="dropdown-menu">
                            <?php if ($user_status === 'active'): ?>
                                <li><a class="dropdown-item" href="/nan_ana/listings/add_property.php">
                                    <i class="bi bi-plus-circle me-2"></i>Add New Property
                                </a></li>
                                <li><a class="dropdown-item" href="/nan_ana/dashboard/my_properties.php">
                                    <i class="bi bi-list-ul me-2"></i>My Properties
                                </a></li>
                            <?php else: ?>
                                <li><span class="dropdown-item-text text-muted">
                                    <i class="bi bi-lock me-2"></i>Complete verification to add properties
                                </span></li>
                            <?php endif; ?>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-calendar me-1"></i>Bookings
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/nan_ana/dashboard/manage_bookings.php">
                                <i class="bi bi-calendar-check me-2"></i>Manage Bookings
                            </a></li>
                            <li><a class="dropdown-item" href="/nan_ana/dashboard/manage_reservations.php">
                                <i class="bi bi-calendar-range me-2"></i>Manage Reservations
                            </a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/nan_ana/dashboard/landlord_verification.php">
                            <i class="bi bi-shield-check me-1"></i>Verification
                            <?php if ($user_status === 'pending_verification'): ?>
                                <span class="badge bg-warning ms-1">Pending</span>
                            <?php elseif ($user_status === 'active'): ?>
                                <span class="badge bg-success ms-1">Verified</span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Student Navigation -->
                <?php if ($current_user_role === 'student'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/nan_ana/browse_properties.php">
                            <i class="bi bi-search me-1"></i>Search Properties
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/nan_ana/my_bookings.php">
                            <i class="bi bi-calendar-check me-1"></i>My Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/nan_ana/browse_users.php">
                            <i class="bi bi-people me-1"></i>Browse Users
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Common Navigation for All Users -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person me-1"></i>Account
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/nan_ana/profile.php">
                            <i class="bi bi-person-circle me-2"></i>My Profile
                        </a></li>
                        <li><a class="dropdown-item" href="/nan_ana/messages/inbox.php">
                            <i class="bi bi-envelope me-2"></i>Messages
                        </a></li>
                        <li><a class="dropdown-item" href="/nan_ana/feedback.php">
                            <i class="bi bi-chat-dots me-2"></i>Feedback
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/nan_ana/help.php">
                            <i class="bi bi-question-circle me-2"></i>Help & Support
                        </a></li>
                    </ul>
                </li>
            </ul>

            <!-- User Menu -->
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= htmlspecialchars($current_user_name) ?>
                        <span class="badge bg-light text-dark ms-1"><?= ucfirst($current_user_role) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text">
                            <small class="text-muted">Logged in as</small><br>
                            <strong><?= htmlspecialchars($current_user_name) ?></strong>
                        </span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/nan_ana/profile.php">
                            <i class="bi bi-person me-2"></i>Edit Profile
                        </a></li>
                        <li><a class="dropdown-item" href="/nan_ana/contact_support.php">
                            <i class="bi bi-headset me-2"></i>Contact Support
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/nan_ana/logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Breadcrumb (if needed) -->
<?php if (isset($page_title)): ?>
<div class="container-fluid mt-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="/nan_ana/index.php">
                    <i class="bi bi-house"></i> Home
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="/nan_ana/dashboard/<?= $current_user_role ?>_dashboard.php">Dashboard</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($page_title) ?></li>
        </ol>
    </nav>
</div>
<?php endif; ?>
