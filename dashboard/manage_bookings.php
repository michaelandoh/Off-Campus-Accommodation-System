<?php
session_start();
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/middleware.php';
requireLandlordAccess();

// Handle booking status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = (int)$_POST['booking_id'];
    $action = $_POST['action'];
    $message = trim($_POST['message'] ?? '');
    
    try {
        $pdo->beginTransaction();
        
        // Get booking details
        $stmt = $pdo->prepare("
            SELECT b.*, p.title as property_title, u.name as student_name, u.email as student_email, u.phone as student_phone 
            FROM bookings b 
            JOIN properties p ON b.property_id = p.id 
            JOIN users u ON b.student_id = u.id 
            WHERE b.id = ? AND b.landlord_id = ? AND b.status IN ('pending', 'approved', 'student_confirmed', 'student_rejected')
        ");
        $stmt->execute([$booking_id, $_SESSION['user_id']]);
        $booking = $stmt->fetch();
        
        if ($booking) {
            $new_status = '';
            $notification_message = '';
            
            switch ($action) {
                case 'approve':
                    $new_status = 'approved';
                    $notification_message = "Your booking for {$booking['property_title']} has been approved! Please confirm or reject this booking. Check-in: " . date('M j, Y', strtotime($booking['check_in_date'])) . ", Check-out: " . date('M j, Y', strtotime($booking['check_out_date'])) . ". Total: $" . number_format($booking['total_amount'], 2);
                    break;
                    
                case 'reject':
                    $new_status = 'rejected';
                    $notification_message = "Your booking for {$booking['property_title']} has been rejected. " . ($message ? "Reason: $message" : "Please contact the landlord for more information.");
                    break;
                    
                case 'complete':
                    $new_status = 'completed';
                    $notification_message = "Your stay at {$booking['property_title']} has been marked as completed. Thank you for choosing our property!";
                    break;
            }
            
            if ($new_status) {
                // Update booking status
                $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
                $stmt->execute([$new_status, $booking_id]);
                
                // Send notification message to student
                $stmt = $pdo->prepare("
                    INSERT INTO messages (sender_id, receiver_id, content) 
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([
                    $_SESSION['user_id'],
                    $booking['student_id'],
                    $notification_message
                ]);

                // Attempt SMS notification if student has phone
                if (!empty($booking['student_phone'])) {
                    $to = normalizePhoneToE164($booking['student_phone']);
                    if ($to) {
                        $smsText = $notification_message;
                        // Keep SMS concise (160-320 chars typical). Truncate if very long.
                        if (strlen($smsText) > 300) {
                            $smsText = substr($smsText, 0, 297) . '...';
                        }
                        @sendSms($to, $smsText);
                    }
                }
                
                $pdo->commit();
                
                logUserActivity('booking_status_updated', "Property: {$booking['property_title']}, Status: $new_status, Student: {$booking['student_name']}");
                $success_message = "Booking status updated successfully. Student has been notified.";
            }
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error_message = "Failed to update booking status. Please try again.";
        logError("Booking status update failed: " . $e->getMessage());
    }
}

// Fetch all bookings for landlord's properties
$stmt = $pdo->prepare("
    SELECT b.*, p.title, p.location, p.image, u.name as student_name, u.email as student_email, u.phone as student_phone
    FROM bookings b 
    JOIN properties p ON b.property_id = p.id 
    JOIN users u ON b.student_id = u.id 
    WHERE b.landlord_id = ? 
    ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

// Group bookings by status
$pending_bookings = array_filter($bookings, function($b) { return $b['status'] === 'pending'; });
$approved_bookings = array_filter($bookings, function($b) { return $b['status'] === 'approved'; });
$student_confirmed_bookings = array_filter($bookings, function($b) { return $b['status'] === 'student_confirmed'; });
$student_rejected_bookings = array_filter($bookings, function($b) { return $b['status'] === 'student_rejected'; });
$other_bookings = array_filter($bookings, function($b) { return !in_array($b['status'], ['pending', 'approved', 'student_confirmed', 'student_rejected']); });

include '../includes/header.php';
$page_title = 'Manage Bookings';
include '../includes/dashboard_header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar-check"></i> Manage Bookings</h2>
        <a href="my_properties.php" class="btn btn-outline-primary">
            <i class="bi bi-house"></i> My Properties
        </a>
    </div>
    
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($success_message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($error_message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Pending Bookings -->
    <?php if (!empty($pending_bookings)): ?>
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="bi bi-clock"></i> Pending Bookings (<?= count($pending_bookings) ?>)
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($pending_bookings as $booking): ?>
                        <div class="col-lg-6 mb-3">
                            <div class="card border-warning">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><?= htmlspecialchars($booking['title']) ?></h6>
                                    <span class="badge bg-warning">Pending</span>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <?php if ($booking['image']): ?>
                                                <img src="../uploads/<?= htmlspecialchars($booking['image']) ?>" 
                                                     class="img-fluid rounded" alt="<?= htmlspecialchars($booking['title']) ?>">
                                            <?php else: ?>
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 100px;">
                                                    <i class="bi bi-house text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="text-muted mb-1">
                                                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($booking['location']) ?>
                                            </p>
                                            <div class="row mb-2">
                                                <div class="col-6">
                                                    <small class="text-muted">Check-in:</small><br>
                                                    <strong><?= date('M j, Y', strtotime($booking['check_in_date'])) ?></strong>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">Check-out:</small><br>
                                                    <strong><?= date('M j, Y', strtotime($booking['check_out_date'])) ?></strong>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-6">
                                                    <small class="text-muted">Nights:</small><br>
                                                    <strong><?= calculateNights($booking['check_in_date'], $booking['check_out_date']) ?></strong>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">Total:</small><br>
                                                    <strong class="text-primary">$<?= number_format($booking['total_amount'], 2) ?></strong>
                                                </div>
                                            </div>
                                            <div class="mb-2">
                                                <small class="text-muted">Student:</small><br>
                                                <strong><?= htmlspecialchars($booking['student_name']) ?></strong><br>
                                                <small><?= htmlspecialchars($booking['student_email']) ?></small>
                                                <?php if ($booking['student_phone']): ?>
                                                    <br><small><?= htmlspecialchars($booking['student_phone']) ?></small>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($booking['message']): ?>
                                                <div class="mb-2">
                                                    <small class="text-muted">Student's Message:</small><br>
                                                    <em>"<?= htmlspecialchars($booking['message']) ?>"</em>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success btn-sm" 
                                                    onclick="approveBooking(<?= $booking['id'] ?>)">
                                                <i class="bi bi-check-circle"></i> Approve
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" 
                                                    onclick="rejectBooking(<?= $booking['id'] ?>)">
                                                <i class="bi bi-x-circle"></i> Reject
                                            </button>
                                        </div>
                                        <div class="btn-group">
                                            <a href="../messages.php?user_id=<?= $booking['student_id'] ?>" 
                                               class="btn btn-outline-info btn-sm">
                                                <i class="bi bi-chat"></i> Message
                                            </a>
                                            <a href="../property_detail.php?id=<?= $booking['property_id'] ?>" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i> View Property
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Approved Bookings -->
    <?php if (!empty($approved_bookings)): ?>
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-check-circle"></i> Approved Bookings (<?= count($approved_bookings) ?>)
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($approved_bookings as $booking): ?>
                        <div class="col-lg-6 mb-3">
                            <div class="card border-success">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><?= htmlspecialchars($booking['title']) ?></h6>
                                    <span class="badge bg-success">Approved</span>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <?php if ($booking['image']): ?>
                                                <img src="../uploads/<?= htmlspecialchars($booking['image']) ?>" 
                                                     class="img-fluid rounded" alt="<?= htmlspecialchars($booking['title']) ?>">
                                            <?php else: ?>
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 100px;">
                                                    <i class="bi bi-house text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="text-muted mb-1">
                                                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($booking['location']) ?>
                                            </p>
                                            <div class="row mb-2">
                                                <div class="col-6">
                                                    <small class="text-muted">Check-in:</small><br>
                                                    <strong><?= date('M j, Y', strtotime($booking['check_in_date'])) ?></strong>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">Check-out:</small><br>
                                                    <strong><?= date('M j, Y', strtotime($booking['check_out_date'])) ?></strong>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-6">
                                                    <small class="text-muted">Nights:</small><br>
                                                    <strong><?= calculateNights($booking['check_in_date'], $booking['check_out_date']) ?></strong>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">Total:</small><br>
                                                    <strong class="text-primary">$<?= number_format($booking['total_amount'], 2) ?></strong>
                                                </div>
                                            </div>
                                            <div class="mb-2">
                                                <small class="text-muted">Student:</small><br>
                                                <strong><?= htmlspecialchars($booking['student_name']) ?></strong><br>
                                                <small><?= htmlspecialchars($booking['student_email']) ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-info btn-sm" 
                                                    onclick="completeBooking(<?= $booking['id'] ?>)">
                                                <i class="bi bi-check-circle"></i> Mark Complete
                                            </button>
                                        </div>
                                        <div class="btn-group">
                                            <a href="../messages.php?user_id=<?= $booking['student_id'] ?>" 
                                               class="btn btn-outline-info btn-sm">
                                                <i class="bi bi-chat"></i> Message
                                            </a>
                                            <a href="../property_detail.php?id=<?= $booking['property_id'] ?>" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i> View Property
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Student Confirmed Bookings -->
    <?php if (!empty($student_confirmed_bookings)): ?>
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-check-circle"></i> Confirmed by Students (<?= count($student_confirmed_bookings) ?>)
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Student</th>
                                <th>Dates</th>
                                <th>Amount</th>
                                <th>Student Response</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($student_confirmed_bookings as $booking): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($booking['image']): ?>
                                                <img src="../uploads/<?= htmlspecialchars($booking['image']) ?>" 
                                                     class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= htmlspecialchars($booking['title']) ?></strong><br>
                                                <small class="text-muted"><?= htmlspecialchars($booking['location']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($booking['student_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($booking['student_email']) ?></small>
                                    </td>
                                    <td>
                                        <small>
                                            <strong>In:</strong> <?= date('M j, Y', strtotime($booking['check_in_date'])) ?><br>
                                            <strong>Out:</strong> <?= date('M j, Y', strtotime($booking['check_out_date'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <strong class="text-primary">$<?= number_format($booking['total_amount'], 2) ?></strong>
                                    </td>
                                    <td>
                                        <?php if ($booking['student_response']): ?>
                                            <small class="text-muted">"<?= htmlspecialchars($booking['student_response']) ?>"</small>
                                        <?php else: ?>
                                            <small class="text-muted">No message</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-success btn-sm" 
                                                    onclick="completeBooking(<?= $booking['id'] ?>)">
                                                <i class="bi bi-check-circle"></i> Complete
                                            </button>
                                            <a href="../messages.php?user_id=<?= $booking['student_id'] ?>" 
                                               class="btn btn-outline-info btn-sm">
                                                <i class="bi bi-chat"></i>
                                            </a>
                                            <a href="../property_detail.php?id=<?= $booking['property_id'] ?>" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Student Rejected Bookings -->
    <?php if (!empty($student_rejected_bookings)): ?>
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="bi bi-x-circle"></i> Rejected by Students (<?= count($student_rejected_bookings) ?>)
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Student</th>
                                <th>Dates</th>
                                <th>Amount</th>
                                <th>Rejection Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($student_rejected_bookings as $booking): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($booking['image']): ?>
                                                <img src="../uploads/<?= htmlspecialchars($booking['image']) ?>" 
                                                     class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= htmlspecialchars($booking['title']) ?></strong><br>
                                                <small class="text-muted"><?= htmlspecialchars($booking['location']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($booking['student_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($booking['student_email']) ?></small>
                                    </td>
                                    <td>
                                        <small>
                                            <strong>In:</strong> <?= date('M j, Y', strtotime($booking['check_in_date'])) ?><br>
                                            <strong>Out:</strong> <?= date('M j, Y', strtotime($booking['check_out_date'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <strong class="text-primary">$<?= number_format($booking['total_amount'], 2) ?></strong>
                                    </td>
                                    <td>
                                        <?php if ($booking['student_response']): ?>
                                            <small class="text-danger">"<?= htmlspecialchars($booking['student_response']) ?>"</small>
                                        <?php else: ?>
                                            <small class="text-muted">No reason provided</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="../messages.php?user_id=<?= $booking['student_id'] ?>" 
                                               class="btn btn-outline-info btn-sm">
                                                <i class="bi bi-chat"></i>
                                            </a>
                                            <a href="../property_detail.php?id=<?= $booking['property_id'] ?>" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Other Bookings -->
    <?php if (!empty($other_bookings)): ?>
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history"></i> Other Bookings (<?= count($other_bookings) ?>)
                </h5>
            </div>
            <div class="card-body">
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
                            <?php foreach ($other_bookings as $booking): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($booking['image']): ?>
                                                <img src="../uploads/<?= htmlspecialchars($booking['image']) ?>" 
                                                     class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= htmlspecialchars($booking['title']) ?></strong><br>
                                                <small class="text-muted"><?= htmlspecialchars($booking['location']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($booking['student_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($booking['student_email']) ?></small>
                                    </td>
                                    <td>
                                        <small>
                                            <strong>In:</strong> <?= date('M j, Y', strtotime($booking['check_in_date'])) ?><br>
                                            <strong>Out:</strong> <?= date('M j, Y', strtotime($booking['check_out_date'])) ?>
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
                                            <a href="../messages.php?user_id=<?= $booking['student_id'] ?>" 
                                               class="btn btn-outline-info btn-sm">
                                                <i class="bi bi-chat"></i>
                                            </a>
                                            <a href="../property_detail.php?id=<?= $booking['property_id'] ?>" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if (empty($bookings)): ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-x display-1 text-muted"></i>
            <h4 class="mt-3">No Bookings Yet</h4>
            <p class="text-muted">You don't have any property bookings yet.</p>
            <a href="../listings/add_property.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Your First Property
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Rejection Modal -->
<div class="modal fade" id="rejectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="booking_id" id="reject_booking_id">
                    <input type="hidden" name="action" value="reject">
                    
                    <div class="mb-3">
                        <label for="rejection_message" class="form-label">Reason for Rejection (Optional)</label>
                        <textarea class="form-control" id="rejection_message" name="message" rows="3" 
                                  placeholder="Please provide a reason for rejecting this booking..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function approveBooking(bookingId) {
    if (confirm('Are you sure you want to approve this booking?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="booking_id" value="${bookingId}">
            <input type="hidden" name="action" value="approve">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function rejectBooking(bookingId) {
    document.getElementById('reject_booking_id').value = bookingId;
    new bootstrap.Modal(document.getElementById('rejectionModal')).show();
}

function completeBooking(bookingId) {
    if (confirm('Are you sure you want to mark this booking as completed?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="booking_id" value="${bookingId}">
            <input type="hidden" name="action" value="complete">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php
function getStatusBadgeColor($status) {
    switch ($status) {
        case 'pending': return 'warning';
        case 'approved': return 'success';
        case 'student_confirmed': return 'success';
        case 'student_rejected': return 'danger';
        case 'rejected': return 'danger';
        case 'cancelled': return 'secondary';
        case 'completed': return 'info';
        default: return 'secondary';
    }
}

function calculateDuration($check_in, $check_out) {
    $start = new DateTime($check_in);
    $end = new DateTime($check_out);
    return $start->diff($end)->days;
}
?>

<?php include '../includes/footer.php'; ?>
