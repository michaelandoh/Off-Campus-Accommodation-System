<?php
session_start();
include 'includes/config.php';
include 'includes/middleware.php';
requireSearchAccess(); // Requires login

// Handle booking actions (cancel, confirm, reject)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = (int)$_POST['booking_id'];
    $action = $_POST['action'] ?? '';
    $response_message = trim($_POST['response_message'] ?? '');
    
    try {
        $pdo->beginTransaction();
        
        // Get booking details
        $stmt = $pdo->prepare("
            SELECT b.*, p.title as property_title, u.name as landlord_name, u.phone as landlord_phone 
            FROM bookings b 
            JOIN properties p ON b.property_id = p.id 
            JOIN users u ON b.landlord_id = u.id 
            WHERE b.id = ? AND b.student_id = ?
        ");
        $stmt->execute([$booking_id, $_SESSION['user_id']]);
        $booking = $stmt->fetch();
        
        if ($booking) {
            $new_status = '';
            $notification_message = '';
            $update_response = false;
            
            switch ($action) {
                case 'cancel':
                    if (in_array($booking['status'], ['pending', 'approved'])) {
                        $new_status = 'cancelled';
                        $notification_message = "I have cancelled my booking for {$booking['property_title']} from " . date('M j, Y', strtotime($booking['check_in_date'])) . " to " . date('M j, Y', strtotime($booking['check_out_date']));
                        logUserActivity('booking_cancelled', "Property: {$booking['property_title']}");
                        $success_message = "Booking cancelled successfully. Landlord has been notified.";
                    }
                    break;
                    
                case 'confirm':
                    if ($booking['status'] === 'approved') {
                        $new_status = 'student_confirmed';
                        $notification_message = "I have confirmed my booking for {$booking['property_title']} from " . date('M j, Y', strtotime($booking['check_in_date'])) . " to " . date('M j, Y', strtotime($booking['check_out_date'])) . ". " . ($response_message ? "Message: $response_message" : "Looking forward to my stay!");
                        $update_response = true;
                        logUserActivity('booking_confirmed', "Property: {$booking['property_title']}");
                        $success_message = "Booking confirmed successfully. Landlord has been notified.";
                    }
                    break;
                    
                case 'reject':
                    if ($booking['status'] === 'approved') {
                        $new_status = 'student_rejected';
                        $notification_message = "I have rejected the approved booking for {$booking['property_title']} from " . date('M j, Y', strtotime($booking['check_in_date'])) . " to " . date('M j, Y', strtotime($booking['check_out_date'])) . ". " . ($response_message ? "Reason: $response_message" : "No longer interested in this property.");
                        $update_response = true;
                        logUserActivity('booking_rejected', "Property: {$booking['property_title']}");
                        $success_message = "Booking rejected successfully. Landlord has been notified.";
                    }
                    break;
            }
            
            if ($new_status) {
                // Update booking status and response
                if ($update_response) {
                    $stmt = $pdo->prepare("UPDATE bookings SET status = ?, student_response = ? WHERE id = ?");
                    $stmt->execute([$new_status, $response_message, $booking_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
                    $stmt->execute([$new_status, $booking_id]);
                }
                
                // Send notification to landlord
                $stmt = $pdo->prepare("
                    INSERT INTO messages (sender_id, receiver_id, content) 
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([
                    $_SESSION['user_id'],
                    $booking['landlord_id'],
                    $notification_message
                ]);
                
                // Send SMS notification to landlord for cancellations
                if ($action === 'cancel' && !empty($booking['landlord_phone'])) {
                    $to = normalizePhoneToE164($booking['landlord_phone']);
                    if ($to) {
                        $smsText = "Booking cancelled for {$booking['property_title']} by student. Check-in: " . date('M j, Y', strtotime($booking['check_in_date'])) . ", Check-out: " . date('M j, Y', strtotime($booking['check_out_date']));
                        if (strlen($smsText) > 300) {
                            $smsText = substr($smsText, 0, 297) . '...';
                        }
                        @sendSms($to, $smsText);
                    }
                }
                
                $pdo->commit();
            }
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error_message = "Failed to process booking action. Please try again.";
        logError("Booking action failed: " . $e->getMessage());
    }
}

// Fetch user's bookings
$stmt = $pdo->prepare("
    SELECT b.*, p.title, p.location, p.image, p.price, u.name as landlord_name, u.email as landlord_email
    FROM bookings b 
    JOIN properties p ON b.property_id = p.id 
    JOIN users u ON b.landlord_id = u.id 
    WHERE b.student_id = ? 
    ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

include 'includes/header.php';
$page_title = 'My Bookings';
include 'includes/dashboard_header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar-check"></i> My Bookings</h2>
        <a href="search.php" class="btn btn-primary">
            <i class="bi bi-search"></i> Find More Properties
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
    
    <?php if (empty($bookings)): ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-x display-1 text-muted"></i>
            <h4 class="mt-3">No Bookings Yet</h4>
            <p class="text-muted">You haven't made any property bookings yet.</p>
            <a href="search.php" class="btn btn-primary">
                <i class="bi bi-search"></i> Start Searching for Properties
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($bookings as $booking): ?>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><?= htmlspecialchars($booking['title']) ?></h6>
                            <span class="badge bg-<?= getStatusBadgeColor($booking['status']) ?>">
                                <?= ucfirst($booking['status']) ?>
                            </span>
                        </div>
                        
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <?php if ($booking['image']): ?>
                                        <img src="uploads/<?= htmlspecialchars($booking['image']) ?>" 
                                             class="img-fluid rounded" alt="<?= htmlspecialchars($booking['title']) ?>">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 120px;">
                                            <i class="bi bi-house text-muted" style="font-size: 2rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-8">
                                    <p class="text-muted mb-2">
                                        <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($booking['location']) ?>
                                    </p>
                                    
                                    <div class="row mb-2">
                                        <div class="col-6">
                                            <small class="text-muted">Academic Year Start:</small><br>
                                            <strong><?= date('M j, Y', strtotime($booking['check_in_date'])) ?></strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Academic Year End:</small><br>
                                            <strong><?= date('M j, Y', strtotime($booking['check_out_date'])) ?></strong>
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-2">
                                        <div class="col-6">
                                            <small class="text-muted">Duration:</small><br>
                                            <strong><?= calculateDuration($booking['check_in_date'], $booking['check_out_date']) ?> days</strong>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Total Amount:</small><br>
                                            <strong class="text-primary">$<?= number_format($booking['total_amount'], 2) ?></strong>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <small class="text-muted">Landlord:</small><br>
                                        <strong><?= htmlspecialchars($booking['landlord_name']) ?></strong>
                                    </div>
                                    
                                    <?php if ($booking['message']): ?>
                                        <div class="mb-2">
                                            <small class="text-muted">Your Message:</small><br>
                                            <em>"<?= htmlspecialchars($booking['message']) ?>"</em>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="mb-2">
                                        <small class="text-muted">Booked on:</small><br>
                                        <?= date('M j, Y', strtotime($booking['created_at'])) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if ($booking['status'] === 'pending'): ?>
                                        <span class="text-warning">
                                            <i class="bi bi-clock"></i> Waiting for landlord approval
                                        </span>
                                    <?php elseif ($booking['status'] === 'approved'): ?>
                                        <span class="text-success">
                                            <i class="bi bi-check-circle"></i> Approved! Please confirm or reject
                                        </span>
                                    <?php elseif ($booking['status'] === 'student_confirmed'): ?>
                                        <span class="text-success">
                                            <i class="bi bi-check-circle"></i> Confirmed! Contact landlord for details
                                        </span>
                                    <?php elseif ($booking['status'] === 'student_rejected'): ?>
                                        <span class="text-danger">
                                            <i class="bi bi-x-circle"></i> You rejected this booking
                                        </span>
                                    <?php elseif ($booking['status'] === 'rejected'): ?>
                                        <span class="text-danger">
                                            <i class="bi bi-x-circle"></i> Booking was rejected by landlord
                                        </span>
                                    <?php elseif ($booking['status'] === 'cancelled'): ?>
                                        <span class="text-secondary">
                                            <i class="bi bi-x-circle"></i> Cancelled
                                        </span>
                                    <?php elseif ($booking['status'] === 'completed'): ?>
                                        <span class="text-info">
                                            <i class="bi bi-check-circle"></i> Stay completed
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="btn-group">
                                    <a href="property_detail.php?id=<?= $booking['property_id'] ?>" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye"></i> View Property
                                    </a>
                                    
                                    <a href="messages.php?user_id=<?= $booking['landlord_id'] ?>" 
                                       class="btn btn-outline-info btn-sm">
                                        <i class="bi bi-chat"></i> Message Landlord
                                    </a>
                                    
                                    <?php if ($booking['status'] === 'approved'): ?>
                                        <!-- Confirm/Reject buttons for approved bookings -->
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-success btn-sm" 
                                                    onclick="showConfirmModal(<?= $booking['id'] ?>)">
                                                <i class="bi bi-check-circle"></i> Confirm
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" 
                                                    onclick="showRejectModal(<?= $booking['id'] ?>)">
                                                <i class="bi bi-x-circle"></i> Reject
                                            </button>
                                        </div>
                                    <?php elseif (in_array($booking['status'], ['pending'])): ?>
                                        <!-- Cancel button for pending bookings -->
                                        <form method="POST" class="d-inline" 
                                              onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                            <input type="hidden" name="action" value="cancel">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-x-circle"></i> Cancel
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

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

<!-- Confirm Booking Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">Confirm Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="booking_id" id="confirm_booking_id">
                    <input type="hidden" name="action" value="confirm">
                    <p>Are you sure you want to confirm this booking? This will notify the landlord that you're ready to proceed.</p>
                    <div class="mb-3">
                        <label for="confirm_message" class="form-label">Optional Message to Landlord</label>
                        <textarea class="form-control" id="confirm_message" name="response_message" rows="3" 
                                  placeholder="Add any additional message or special requests..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Booking Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Reject Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="booking_id" id="reject_booking_id">
                    <input type="hidden" name="action" value="reject">
                    <p>Are you sure you want to reject this approved booking? This will notify the landlord.</p>
                    <div class="mb-3">
                        <label for="reject_message" class="form-label">Reason for Rejection (Optional)</label>
                        <textarea class="form-control" id="reject_message" name="response_message" rows="3" 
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
function showConfirmModal(bookingId) {
    document.getElementById('confirm_booking_id').value = bookingId;
    new bootstrap.Modal(document.getElementById('confirmModal')).show();
}

function showRejectModal(bookingId) {
    document.getElementById('reject_booking_id').value = bookingId;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>
