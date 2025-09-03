<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'System Statistics';

// Include dashboard header
include '../includes/dashboard_header.php';

// Fetch statistics
try {
    // User statistics
    $user_stats = $pdo->query("SELECT 
        COUNT(*) as total_users,
        SUM(CASE WHEN role = 'student' THEN 1 ELSE 0 END) as students,
        SUM(CASE WHEN role = 'landlord' THEN 1 ELSE 0 END) as landlords,
        SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admins,
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_users,
        SUM(CASE WHEN status = 'suspended' THEN 1 ELSE 0 END) as suspended_users
        FROM users")->fetch();

    // Property statistics
    $property_stats = $pdo->query("SELECT 
        COUNT(*) as total_properties,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_properties,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_properties,
        SUM(CASE WHEN status = 'suspended' THEN 1 ELSE 0 END) as suspended_properties,
        AVG(price) as avg_price
        FROM properties")->fetch();

    // Message statistics
    $message_stats = $pdo->query("SELECT 
        COUNT(*) as total_messages,
        COUNT(DISTINCT sender_id) as unique_senders,
        COUNT(DISTINCT receiver_id) as unique_receivers
        FROM messages")->fetch();

    // Support statistics
    $support_stats = $pdo->query("SELECT 
        COUNT(*) as total_support_messages,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_support,
        SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved_support
        FROM support_messages")->fetch();

    // Recent activity
    $recent_users = $pdo->query("SELECT name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
    $recent_properties = $pdo->query("SELECT title, location, price, status, created_at FROM properties ORDER BY created_at DESC LIMIT 5")->fetchAll();

} catch (PDOException $e) {
    $error = "Failed to fetch statistics: " . $e->getMessage();
    logError("Statistics error: " . $e->getMessage(), 'STATS');
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">📊 System Statistics</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php else: ?>
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <!-- User Statistics -->
                    <div class="col-md-3 mb-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title"><?= number_format($user_stats['total_users']) ?></h4>
                                        <p class="card-text">Total Users</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-people" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title"><?= number_format($property_stats['total_properties']) ?></h4>
                                        <p class="card-text">Total Properties</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-house" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title"><?= number_format($message_stats['total_messages']) ?></h4>
                                        <p class="card-text">Total Messages</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-chat" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title"><?= number_format($support_stats['pending_support']) ?></h4>
                                        <p class="card-text">Pending Support</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-question-circle" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Statistics -->
                <div class="row">
                    <!-- User Breakdown -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">👥 User Breakdown</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <p><strong>Students:</strong> <?= number_format($user_stats['students']) ?></p>
                                        <p><strong>Landlords:</strong> <?= number_format($user_stats['landlords']) ?></p>
                                        <p><strong>Admins:</strong> <?= number_format($user_stats['admins']) ?></p>
                                    </div>
                                    <div class="col-6">
                                        <p><strong>Active Users:</strong> <?= number_format($user_stats['active_users']) ?></p>
                                        <p><strong>Suspended Users:</strong> <?= number_format($user_stats['suspended_users']) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Property Breakdown -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">🏠 Property Breakdown</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <p><strong>Approved:</strong> <?= number_format($property_stats['approved_properties']) ?></p>
                                        <p><strong>Pending:</strong> <?= number_format($property_stats['pending_properties']) ?></p>
                                        <p><strong>Suspended:</strong> <?= number_format($property_stats['suspended_properties']) ?></p>
                                    </div>
                                    <div class="col-6">
                                        <p><strong>Average Price:</strong> GHS <?= number_format($property_stats['avg_price'], 2) ?></p>
                                        <p><strong>Total Messages:</strong> <?= number_format($message_stats['total_messages']) ?></p>
                                        <p><strong>Support Resolved:</strong> <?= number_format($support_stats['resolved_support']) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="row">
                    <!-- Recent Users -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">🆕 Recent Users</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Role</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_users as $user): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($user['name']) ?></td>
                                                    <td><span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'landlord' ? 'success' : 'primary') ?>"><?= ucfirst($user['role']) ?></span></td>
                                                    <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Properties -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">🏠 Recent Properties</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Price</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_properties as $property): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars(substr($property['title'], 0, 30)) ?>...</td>
                                                    <td>GHS <?= number_format($property['price']) ?></td>
                                                    <td><span class="badge bg-<?= $property['status'] === 'approved' ? 'success' : ($property['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= ucfirst($property['status']) ?></span></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">⚡ Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <a href="manage_users.php" class="btn btn-outline-primary w-100">
                                            <i class="bi bi-people me-2"></i>Manage Users
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="manage_properties.php" class="btn btn-outline-success w-100">
                                            <i class="bi bi-house me-2"></i>Manage Properties
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="manage_support.php" class="btn btn-outline-warning w-100">
                                            <i class="bi bi-question-circle me-2"></i>Support Messages
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="../help.php" class="btn btn-outline-info w-100">
                                            <i class="bi bi-book me-2"></i>Help & Support
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?> 