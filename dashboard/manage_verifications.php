<?php
session_start();
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/middleware.php';

// Check if user is admin
requireAdmin();

$message = '';
$error = '';

// Handle verification actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $verification_id = $_POST['verification_id'];
    $action = $_POST['action'];
    $rejection_reason = $_POST['rejection_reason'] ?? '';
    
    try {
        if ($action === 'approve') {
            // Update verification status
            $stmt = $pdo->prepare("
                UPDATE landlord_verifications 
                SET verification_status = 'approved', 
                    verified_by = ?, 
                    verified_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            $stmt->execute([$_SESSION['user_id'], $verification_id]);
            
            // Get landlord ID from verification
            $stmt = $pdo->prepare("SELECT landlord_id FROM landlord_verifications WHERE id = ?");
            $stmt->execute([$verification_id]);
            $landlord_id = $stmt->fetchColumn();
            
            // Update user status to active
            $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
            $stmt->execute([$landlord_id]);
            
            $message = "Verification approved successfully.";
            logUserActivity('verification_approved', "Verification ID: $verification_id");
            
        } elseif ($action === 'reject') {
            // Update verification status
            $stmt = $pdo->prepare("
                UPDATE landlord_verifications 
                SET verification_status = 'rejected', 
                    verified_by = ?, 
                    verified_at = CURRENT_TIMESTAMP,
                    rejection_reason = ?
                WHERE id = ?
            ");
            $stmt->execute([$_SESSION['user_id'], $rejection_reason, $verification_id]);
            
            $message = "Verification rejected successfully.";
            logUserActivity('verification_rejected', "Verification ID: $verification_id");
        }
    } catch (PDOException $e) {
        $error = "Failed to update verification status. Please try again.";
        logError("Verification update failed: " . $e->getMessage());
    }
}

// Get all pending verifications
$verification_stmt = $pdo->prepare("
    SELECT lv.*, u.name AS landlord_name, u.email AS landlord_email, u.status AS user_status
    FROM landlord_verifications lv
    JOIN users u ON lv.landlord_id = u.id
    WHERE lv.verification_status = 'pending'
    ORDER BY lv.created_at ASC
");
$verification_stmt->execute();
$pending_verifications = $verification_stmt->fetchAll();

// Get all verifications for history
$all_verifications_stmt = $pdo->prepare("
    SELECT lv.*, u.name AS landlord_name, u.email AS landlord_email, 
           verifier.name AS verifier_name
    FROM landlord_verifications lv
    JOIN users u ON lv.landlord_id = u.id
    LEFT JOIN users verifier ON lv.verified_by = verifier.id
    ORDER BY lv.created_at DESC
    LIMIT 50
");
$all_verifications_stmt->execute();
$all_verifications = $all_verifications_stmt->fetchAll();
?>

<?php 
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Manage Verifications';

// Include dashboard header
include '../includes/dashboard_header.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="bi bi-shield-check"></i> Manage Landlord Verifications
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i>
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Pending Verifications -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Pending Verifications (<?= count($pending_verifications) ?>)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($pending_verifications)): ?>
                            <p class="text-muted text-center py-3">No pending verifications.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Landlord</th>
                                            <th>Document Type</th>
                                            <th>Submitted</th>
                                            <th>User Status</th>
                                            <th>Document</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pending_verifications as $verification): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= htmlspecialchars($verification['landlord_name']) ?></strong><br>
                                                    <small class="text-muted"><?= htmlspecialchars($verification['landlord_email']) ?></small>
                                                </td>
                                                <td>
                                                    <?php
                                                    $type_labels = [
                                                        'identity' => 'Government ID',
                                                        'property_ownership' => 'Property Ownership',
                                                        'business_license' => 'Business License',
                                                        'reference' => 'Reference Letter'
                                                    ];
                                                    echo $type_labels[$verification['verification_type']] ?? ucfirst($verification['verification_type']);
                                                    ?>
                                                </td>
                                                <td><?= date('M j, Y g:i A', strtotime($verification['created_at'])) ?></td>
                                                <td>
                                                    <span class="badge bg-<?= $verification['user_status'] === 'active' ? 'success' : 'warning' ?>">
                                                        <?= ucfirst(str_replace('_', ' ', $verification['user_status'])) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="../uploads/verifications/<?= htmlspecialchars($verification['document_path']) ?>" 
                                                       target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i> View Document
                                                    </a>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-sm btn-success" 
                                                                onclick="approveVerification(<?= $verification['id'] ?>)">
                                                            <i class="bi bi-check"></i> Approve
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-danger" 
                                                                onclick="rejectVerification(<?= $verification['id'] ?>)">
                                                            <i class="bi bi-x"></i> Reject
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Verification History -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Verification History</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Landlord</th>
                                        <th>Document Type</th>
                                        <th>Status</th>
                                        <th>Submitted</th>
                                        <th>Reviewed</th>
                                        <th>Reviewed By</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_verifications as $verification): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($verification['landlord_name']) ?></strong><br>
                                                <small class="text-muted"><?= htmlspecialchars($verification['landlord_email']) ?></small>
                                            </td>
                                            <td>
                                                <?php
                                                $type_labels = [
                                                    'identity' => 'Government ID',
                                                    'property_ownership' => 'Property Ownership',
                                                    'business_license' => 'Business License',
                                                    'reference' => 'Reference Letter'
                                                ];
                                                echo $type_labels[$verification['verification_type']] ?? ucfirst($verification['verification_type']);
                                                ?>
                                            </td>
                                            <td>
                                                <?php if ($verification['verification_status'] === 'approved'): ?>
                                                    <span class="badge bg-success">Approved</span>
                                                <?php elseif ($verification['verification_status'] === 'rejected'): ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Pending</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= date('M j, Y g:i A', strtotime($verification['created_at'])) ?></td>
                                            <td>
                                                <?= $verification['verified_at'] ? 
                                                    date('M j, Y g:i A', strtotime($verification['verified_at'])) : 
                                                    '<span class="text-muted">Not reviewed</span>' ?>
                                            </td>
                                            <td>
                                                <?= $verification['verifier_name'] ? 
                                                    htmlspecialchars($verification['verifier_name']) : 
                                                    '<span class="text-muted">-</span>' ?>
                                            </td>
                                            <td>
                                                <?php if ($verification['rejection_reason']): ?>
                                                    <span class="text-danger"><?= htmlspecialchars($verification['rejection_reason']) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approval Modal -->
<div class="modal fade" id="approvalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve Verification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <p>Are you sure you want to approve this verification? This will activate the landlord's account.</p>
                    <input type="hidden" name="verification_id" id="approvalVerificationId">
                    <input type="hidden" name="action" value="approve">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Rejection Modal -->
<div class="modal fade" id="rejectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Verification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <p>Please provide a reason for rejecting this verification:</p>
                    <input type="hidden" name="verification_id" id="rejectionVerificationId">
                    <input type="hidden" name="action" value="reject">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Rejection Reason</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function approveVerification(verificationId) {
    document.getElementById('approvalVerificationId').value = verificationId;
    new bootstrap.Modal(document.getElementById('approvalModal')).show();
}

function rejectVerification(verificationId) {
    document.getElementById('rejectionVerificationId').value = verificationId;
    new bootstrap.Modal(document.getElementById('rejectionModal')).show();
}
</script>

<?php include '../includes/footer.php'; ?>
