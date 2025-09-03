<?php
session_start();
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Messages';

// Include dashboard header
include '../includes/dashboard_header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT m.*, u.name AS sender_name
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.receiver_id = ?
    ORDER BY m.created_at DESC
");
$stmt->execute([$user_id]);
$messages = $stmt->fetchAll();

// Also get sent messages
$sent_stmt = $pdo->prepare("
    SELECT m.*, u.name AS receiver_name
    FROM messages m
    JOIN users u ON m.receiver_id = u.id
    WHERE m.sender_id = ?
    ORDER BY m.created_at DESC
");
$sent_stmt->execute([$user_id]);
$sent_messages = $sent_stmt->fetchAll();
?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">📥 Received Messages</h3>
            </div>
            <div class="card-body">
                <?php if (empty($messages)): ?>
                    <p class="text-muted">No received messages yet.</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($messages as $msg): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong><?= htmlspecialchars($msg['sender_name']) ?></strong>
                                        <small class="text-muted d-block"><?= date('M j, Y g:i A', strtotime($msg['created_at'])) ?></small>
                                    </div>
                                    <a href="chat.php?with=<?= $msg['sender_id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-chat"></i> Reply
                                    </a>
                                </div>
                                <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($msg['content'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">📤 Sent Messages</h3>
            </div>
            <div class="card-body">
                <?php if (empty($sent_messages)): ?>
                    <p class="text-muted">No sent messages yet.</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($sent_messages as $msg): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>To: <?= htmlspecialchars($msg['receiver_name']) ?></strong>
                                        <small class="text-muted d-block"><?= date('M j, Y g:i A', strtotime($msg['created_at'])) ?></small>
                                    </div>
                                    <a href="chat.php?with=<?= $msg['receiver_id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-chat"></i> Continue Chat
                                    </a>
                                </div>
                                <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($msg['content'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
