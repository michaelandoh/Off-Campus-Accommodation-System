<?php 
session_start();
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Student Dashboard';

// Include dashboard header
include '../includes/dashboard_header.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

$student_id = $_SESSION['user_id'] ?? null;

// Fetch messages sent to student
$msgStmt = $pdo->prepare("SELECT m.*, u.name AS sender_name FROM messages m 
    JOIN users u ON m.sender_id = u.id 
    WHERE m.receiver_id = ? ORDER BY m.created_at DESC");
$msgStmt->execute([$student_id]);
$messages = $msgStmt->fetchAll();
?>

<div class="text-center">
    <h2>Welcome, <?= $_SESSION['name']; ?> 👋</h2>
    <p>You are logged in as a <strong>Student</strong>.</p>

    <a href="../search.php" class="btn btn-primary">Browse Properties</a>
    <a href="../logout.php" class="btn btn-danger mt-3">Logout</a>
</div>

<!-- ✨ Add any other student-specific info here -->

<!-- Recent Bookings -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-calendar-check"></i> Recent Bookings
                    </h4>
                    <a href="../my_bookings.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye"></i> View All Bookings
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php
                // Fetch recent bookings
                $stmt = $pdo->prepare("
                    SELECT b.*, p.title, p.location, p.image 
                    FROM bookings b 
                    JOIN properties p ON b.property_id = p.id 
                    WHERE b.student_id = ? 
                    ORDER BY b.created_at DESC 
                    LIMIT 5
                ");
                $stmt->execute([$student_id]);
                $recent_bookings = $stmt->fetchAll();
                ?>
                
                <?php if ($recent_bookings): ?>
                    <div class="row">
                        <?php foreach ($recent_bookings as $booking): ?>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><?= htmlspecialchars($booking['title']) ?></h6>
                                        <span class="badge bg-<?= getStatusBadgeColor($booking['status']) ?>">
                                            <?= ucfirst($booking['status']) ?>
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <?php if ($booking['image']): ?>
                                            <img src="../uploads/<?= htmlspecialchars($booking['image']) ?>" 
                                                 class="img-fluid rounded mb-2" alt="<?= htmlspecialchars($booking['title']) ?>">
                                        <?php endif; ?>
                                        
                                        <p class="text-muted mb-2">
                                            <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($booking['location']) ?>
                                        </p>
                                        
                                        <div class="row mb-2">
                                            <div class="col-6">
                                                <small class="text-muted">Check-in:</small><br>
                                                <strong><?= date('M j', strtotime($booking['check_in_date'])) ?></strong>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Check-out:</small><br>
                                                <strong><?= date('M j', strtotime($booking['check_out_date'])) ?></strong>
                                            </div>
                                        </div>
                                        
                                        <div class="text-center">
                                            <strong class="text-primary">$<?= number_format($booking['total_amount'], 2) ?></strong>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="d-grid">
                                            <a href="../my_bookings.php" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i> View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x display-1 text-muted"></i>
                        <h5 class="mt-3">No Bookings Yet</h5>
                        <p class="text-muted">Start exploring properties and make your first booking!</p>
                        <a href="../search.php" class="btn btn-primary">
                            <i class="bi bi-search"></i> Search Properties
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Messages -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="bi bi-chat"></i> Your Messages
                </h4>
            </div>
            <div class="card-body">
                <?php if ($messages): ?>
                    <div class="list-group">
                        <?php foreach ($messages as $msg): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong><?= htmlspecialchars($msg['sender_name']) ?>:</strong>
                                        <p class="mb-1"><?= nl2br(htmlspecialchars($msg['content'])) ?></p>
                                    </div>
                                    <small class="text-muted"><?= date('M j, Y', strtotime($msg['created_at'])) ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No messages yet.</p>
                <?php endif; ?>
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
