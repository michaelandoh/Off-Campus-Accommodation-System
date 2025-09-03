<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Admin Dashboard';

// Include dashboard header
include '../includes/dashboard_header.php';
?>

<h2 class="mb-4">📊 Admin Dashboard</h2>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-light shadow-sm">
            <div class="card-body">
                <h5>Total Users</h5>
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) FROM users");
                echo "<p><strong>{$stmt->fetchColumn()}</strong> registered users</p>";
                ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-light shadow-sm">
            <div class="card-body">
                <h5>Total Admins</h5>
                <?php
                $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
                echo "<p><strong>{$stmt->fetchColumn()}</strong> admin accounts</p>";
                ?>
            </div>
        </div>
    </div>
</div>

<!-- NEW Management Buttons -->
<div class="row mt-4">
    <div class="col-md-6 mb-3">
        <div class="card text-white bg-primary h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title">👥 Manage Users</h5>
                    <p class="card-text">View, edit, and delete user accounts (students, landlords, admins).</p>
                </div>
                <a href="manage_users.php" class="btn btn-light mt-3">Go to User Management</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card text-white bg-success h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title">🏠 Manage Properties</h5>
                    <p class="card-text">Review property listings and take action if needed.</p>
                </div>
                <a href="manage_properties.php" class="btn btn-light mt-3">Go to Property Management</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-warning h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title">📞 Support Messages</h5>
                    <p class="card-text">Respond to user support requests and inquiries.</p>
                </div>
                <a href="manage_support.php" class="btn btn-light mt-3">Manage Support</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card text-white bg-info h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title">📊 System Statistics</h5>
                    <p class="card-text">View platform statistics and analytics.</p>
                </div>
                <a href="system_stats.php" class="btn btn-light mt-3">View Statistics</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card text-white bg-danger h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title">🛡️ Landlord Verifications</h5>
                    <p class="card-text">Review and approve landlord verification documents.</p>
                </div>
                <a href="manage_verifications.php" class="btn btn-light mt-3">Manage Verifications</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
