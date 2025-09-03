<?php 
session_start();
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/middleware.php';

// Check if user is a landlord (verified or pending verification)
requireLandlordAccess();

$landlord_id = $_SESSION['user_id'] ?? null;

// Get landlord's verification status
$user_stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
$user_stmt->execute([$landlord_id]);
$user_status = $user_stmt->fetchColumn();

// Delete property
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ? AND landlord_id = ?");
    $stmt->execute([$delete_id, $landlord_id]);
    $delete_message = "Property deleted successfully.";
}

// Fetch landlord properties
$propStmt = $pdo->prepare("SELECT * FROM properties WHERE landlord_id = ?");
$propStmt->execute([$landlord_id]);
$properties = $propStmt->fetchAll();

// Fetch messages
$msgStmt = $pdo->prepare("SELECT m.*, u.name AS sender_name FROM messages m 
    JOIN users u ON m.sender_id = u.id 
    WHERE m.receiver_id = ? ORDER BY m.created_at DESC");
$msgStmt->execute([$landlord_id]);
$messages = $msgStmt->fetchAll();

// Include header
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Landlord Dashboard';

// Include dashboard header
include '../includes/dashboard_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="text-center mb-4">
    <h2>Welcome, <?= $_SESSION['name']; ?> 🏠</h2>
    <p>You are logged in as a <strong>Landlord</strong>.</p>

    <?php if ($user_status !== 'active'): ?>
        <div class="alert alert-warning alert-dismissible fade show mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Verification Required:</strong> Your account needs to be verified before you can manage properties. 
            <a href="landlord_verification.php" class="alert-link">Complete verification here</a>.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

                <div class="d-flex justify-content-center gap-3 mb-4">
                    <?php if ($user_status === 'active'): ?>
                        <a href="../listings/add_property.php" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Add New Property
                        </a>
                    <?php else: ?>
                        <button class="btn btn-success" disabled title="Complete verification to add properties">
                            <i class="bi bi-plus-circle"></i> Add New Property
                        </button>
                    <?php endif; ?>
                    
                    <a href="landlord_verification.php" class="btn btn-warning">
                        <i class="bi bi-shield-check"></i> Verification Status
                    </a>
                    <a href="../logout.php" class="btn btn-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
</div>

    <!-- Success Message -->
    <?php if (isset($delete_message)): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    <?= htmlspecialchars($delete_message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Properties Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-house"></i> Your Properties
                    </h4>
                </div>
                <div class="card-body">
    <?php if ($properties): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Room Type</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Posted On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($properties as $prop): ?>
                    <tr>
                        <td><?= htmlspecialchars($prop['title']) ?></td>
                        <td><?= htmlspecialchars($prop['room_type']) ?></td>
                                            <td><strong>GHS <?= number_format($prop['price'], 2) ?></strong></td>
                                            <td>
                                                <span class="badge bg-<?= $prop['status'] === 'approved' ? 'success' : ($prop['status'] === 'pending' ? 'warning' : 'danger') ?>">
                                                    <?= ucfirst($prop['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= date('M j, Y', strtotime($prop['created_at'])) ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="../listings/view_property.php?id=<?= $prop['id'] ?>" 
                                                       class="btn btn-sm btn-info" title="View Property">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="?delete=<?= $prop['id'] ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Are you sure you want to delete this property?')"
                                                       title="Delete Property">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-house display-1 text-muted"></i>
                            <h5 class="mt-3">No Properties Listed</h5>
                            <p class="text-muted">
                                <?php if ($user_status === 'active'): ?>
                                    You haven't added any properties yet.
                                <?php else: ?>
                                    Complete your verification to start adding properties.
                                <?php endif; ?>
                            </p>
                            <?php if ($user_status === 'active'): ?>
                                <a href="../listings/add_property.php" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Add Your First Property
                                </a>
    <?php else: ?>
                                <a href="landlord_verification.php" class="btn btn-warning">
                                    <i class="bi bi-shield-check"></i> Complete Verification
                                </a>
                            <?php endif; ?>
                        </div>
    <?php endif; ?>
                </div>
            </div>
        </div>
</div>

    <!-- Recent Bookings Section -->
    <?php if ($user_status === 'active'): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="bi bi-calendar-check"></i> Recent Bookings
                            </h4>
                            <a href="manage_bookings.php" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye"></i> View All Bookings
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        // Fetch recent bookings
                        $stmt = $pdo->prepare("
                            SELECT b.*, p.title as property_title, u.name as student_name 
                            FROM bookings b 
                            JOIN properties p ON b.property_id = p.id 
                            JOIN users u ON b.student_id = u.id 
                            WHERE b.landlord_id = ? 
                            ORDER BY b.created_at DESC 
                            LIMIT 5
                        ");
                        $stmt->execute([$_SESSION['user_id']]);
                        $recent_bookings = $stmt->fetchAll();
                        ?>
                        
                        <?php if ($recent_bookings): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Property</th>
                                            <th>Student</th>
                                            <th>Dates</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_bookings as $booking): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= htmlspecialchars($booking['property_title']) ?></strong>
                                                </td>
                                                <td><?= htmlspecialchars($booking['student_name']) ?></td>
                                                <td>
                                                    <small>
                                                        <?= date('M j', strtotime($booking['check_in_date'])) ?> - 
                                                        <?= date('M j', strtotime($booking['check_out_date'])) ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <strong class="text-primary">$<?= number_format($booking['total_amount'], 2) ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?= getStatusBadgeColor($booking['status']) ?>">
                                                        <?= ucfirst($booking['status']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="manage_bookings.php" class="btn btn-outline-primary btn-sm">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="../messages.php?user_id=<?= $booking['student_id'] ?>" 
                                                           class="btn btn-outline-info btn-sm">
                                                            <i class="bi bi-chat"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-3">
                                <i class="bi bi-calendar-x text-muted" style="font-size: 2rem;"></i>
                                <p class="text-muted mb-0">No bookings yet. Start promoting your properties!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Messages Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-chat-dots"></i> Your Messages
                    </h4>
                </div>
                <div class="card-body">
    <?php if ($messages): ?>
                        <div class="list-group">
            <?php foreach ($messages as $msg): ?>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">
                                            <i class="bi bi-person"></i> 
                                            <?= htmlspecialchars($msg['sender_name']) ?>
                                        </h6>
                                        <small class="text-muted">
                                            <?= date('M j, Y g:i A', strtotime($msg['created_at'])) ?>
                                        </small>
                                    </div>
                                    <p class="mb-1"><?= nl2br(htmlspecialchars($msg['content'])) ?></p>
                                </div>
            <?php endforeach; ?>
                        </div>
    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-chat-dots display-1 text-muted"></i>
                            <h5 class="mt-3">No Messages</h5>
                            <p class="text-muted">You haven't received any messages yet.</p>
                        </div>
    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
function getStatusBadgeColor($status) {
    switch ($status) {
        case 'pending': return 'warning';
        case 'approved': return 'success';
        case 'rejected': return 'danger';
        case 'cancelled': return 'secondary';
        case 'completed': return 'info';
        default: return 'secondary';
    }
}
?>

<?php include '../includes/footer.php'; ?>

