<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Manage Support';

// Include dashboard header
include '../includes/dashboard_header.php';

$success = $error = '';

// Handle status updates and responses
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message_id = $_POST['message_id'] ?? null;
    $status = $_POST['status'] ?? null;
    $response = trim($_POST['response'] ?? '');
    
    if ($message_id && $status) {
        try {
            $stmt = $pdo->prepare("UPDATE support_messages SET status = ?, admin_response = ?, admin_id = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$status, $response, $_SESSION['user_id'], $message_id]);
            
            $success = "Support message updated successfully.";
            
            // Log the action
            logActivity("Admin updated support message #$message_id to status: $status", $_SESSION['user_id']);
            
        } catch (PDOException $e) {
            $error = "Failed to update message.";
            logError("Support update error: " . $e->getMessage(), 'SUPPORT');
        }
    }
}

// Fetch support messages
$stmt = $pdo->prepare("
    SELECT sm.*, u.name AS user_name, u.email AS user_email, a.name AS admin_name
    FROM support_messages sm
    LEFT JOIN users u ON sm.user_id = u.id
    LEFT JOIN users a ON sm.admin_id = a.id
    ORDER BY sm.created_at DESC
");
$stmt->execute();
$messages = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">📞 Manage Support Messages</h3>
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-2"></i>
                            <?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>From</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $msg): ?>
                                    <tr>
                                        <td><?= $msg['id'] ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($msg['name']) ?></strong><br>
                                            <small class="text-muted"><?= htmlspecialchars($msg['email']) ?></small>
                                            <?php if ($msg['user_name']): ?>
                                                <br><small class="text-info">User: <?= htmlspecialchars($msg['user_name']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($msg['subject']) ?></td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($msg['message']) ?>">
                                                <?= htmlspecialchars(substr($msg['message'], 0, 100)) ?>...
                                            </div>
                                            <button class="btn btn-sm btn-link" data-bs-toggle="modal" data-bs-target="#messageModal<?= $msg['id'] ?>">
                                                View Full Message
                                            </button>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $msg['status'] === 'pending' ? 'warning' : 
                                                ($msg['status'] === 'in_progress' ? 'info' : 
                                                ($msg['status'] === 'resolved' ? 'success' : 'secondary')) 
                                            ?>">
                                                <?= ucfirst(str_replace('_', ' ', $msg['status'])) ?>
                                            </span>
                                        </td>
                                        <td><?= date('M j, Y g:i A', strtotime($msg['created_at'])) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#responseModal<?= $msg['id'] ?>">
                                                <i class="bi bi-reply"></i> Respond
                                            </button>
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

<!-- Message Detail Modals -->
<?php foreach ($messages as $msg): ?>
    <div class="modal fade" id="messageModal<?= $msg['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Support Message #<?= $msg['id'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>From:</strong> <?= htmlspecialchars($msg['name']) ?><br>
                            <strong>Email:</strong> <?= htmlspecialchars($msg['email']) ?><br>
                            <strong>Subject:</strong> <?= htmlspecialchars($msg['subject']) ?><br>
                            <strong>Date:</strong> <?= date('M j, Y g:i A', strtotime($msg['created_at'])) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong> 
                            <span class="badge bg-<?= 
                                $msg['status'] === 'pending' ? 'warning' : 
                                ($msg['status'] === 'in_progress' ? 'info' : 
                                ($msg['status'] === 'resolved' ? 'success' : 'secondary')) 
                            ?>">
                                <?= ucfirst(str_replace('_', ' ', $msg['status'])) ?>
                            </span><br>
                            <?php if ($msg['admin_name']): ?>
                                <strong>Handled by:</strong> <?= htmlspecialchars($msg['admin_name']) ?><br>
                            <?php endif; ?>
                            <strong>Updated:</strong> <?= date('M j, Y g:i A', strtotime($msg['updated_at'])) ?>
                        </div>
                    </div>
                    <hr>
                    <h6>Message:</h6>
                    <div class="border p-3 bg-light">
                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                    </div>
                    <?php if ($msg['admin_response']): ?>
                        <hr>
                        <h6>Admin Response:</h6>
                        <div class="border p-3 bg-info text-white">
                            <?= nl2br(htmlspecialchars($msg['admin_response'])) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#responseModal<?= $msg['id'] ?>" data-bs-dismiss="modal">
                        Respond
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Response Modal -->
    <div class="modal fade" id="responseModal<?= $msg['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Respond to Message #<?= $msg['id'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="message_id" value="<?= $msg['id'] ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Update Status</label>
                            <select name="status" class="form-select" required>
                                <option value="pending" <?= $msg['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="in_progress" <?= $msg['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="resolved" <?= $msg['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                                <option value="closed" <?= $msg['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Response Message</label>
                            <textarea name="response" class="form-control" rows="5" placeholder="Enter your response to the user..."><?= htmlspecialchars($msg['admin_response'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update & Respond</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php include '../includes/footer.php'; ?> 