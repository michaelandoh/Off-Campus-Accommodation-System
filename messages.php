<?php
session_start();
include 'includes/config.php';
include 'includes/header.php';

// Set page title for breadcrumb
$page_title = 'Messages';

// Include dashboard header
include 'includes/dashboard_header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get recent conversations (people you've messaged with or received messages from)
$stmt = $pdo->prepare("
    SELECT DISTINCT 
        u.id,
        u.name,
        u.role,
        (SELECT COUNT(*) FROM messages 
         WHERE ((sender_id = ? AND receiver_id = u.id) OR (sender_id = u.id AND receiver_id = ?))
         AND is_read = 0 AND receiver_id = ?) as unread_count,
        (SELECT MAX(created_at) FROM messages 
         WHERE (sender_id = ? AND receiver_id = u.id) OR (sender_id = u.id AND receiver_id = ?)) as last_message_time
    FROM users u
    WHERE u.id IN (
        SELECT DISTINCT 
            CASE 
                WHEN sender_id = ? THEN receiver_id 
                ELSE sender_id 
            END
        FROM messages 
        WHERE sender_id = ? OR receiver_id = ?
    )
    ORDER BY last_message_time DESC
");
$stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id]);
$conversations = $stmt->fetchAll();

// Get unread message count
$unread_stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
$unread_stmt->execute([$user_id]);
$unread_count = $unread_stmt->fetchColumn();
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">
                    <i class="bi bi-chat-dots"></i> Messages
                    <?php if ($unread_count > 0): ?>
                        <span class="badge bg-danger ms-2"><?= $unread_count ?> new</span>
                    <?php endif; ?>
                </h3>
                <div>
                    <a href="messages/send_message.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> New Message
                    </a>
                    <a href="messages/inbox.php" class="btn btn-outline-primary">
                        <i class="bi bi-inbox"></i> View All Messages
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($conversations)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-chat-dots" style="font-size: 3rem; color: #ccc;"></i>
                        <h4 class="mt-3 text-muted">No conversations yet</h4>
                        <p class="text-muted">Start messaging with other users to see your conversations here.</p>
                        <a href="messages/send_message.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Send Your First Message
                        </a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($conversations as $conv): ?>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="card-title mb-1">
                                                    <?= htmlspecialchars($conv['name']) ?>
                                                    <span class="badge bg-secondary ms-1"><?= ucfirst($conv['role']) ?></span>
                                                </h6>
                                                <small class="text-muted">
                                                    <?= date('M j, g:i A', strtotime($conv['last_message_time'])) ?>
                                                </small>
                                            </div>
                                            <?php if ($conv['unread_count'] > 0): ?>
                                                <span class="badge bg-danger"><?= $conv['unread_count'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <a href="messages/chat.php?with=<?= $conv['id'] ?>" 
                                           class="btn btn-outline-primary btn-sm w-100">
                                            <i class="bi bi-chat"></i> Open Chat
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-inbox-fill text-primary" style="font-size: 2rem;"></i>
                <h5 class="mt-2">Inbox</h5>
                <p class="text-muted">View all your received and sent messages</p>
                <a href="messages/inbox.php" class="btn btn-primary">Open Inbox</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-plus-circle text-success" style="font-size: 2rem;"></i>
                <h5 class="mt-2">New Message</h5>
                <p class="text-muted">Send a message to any user</p>
                <a href="messages/send_message.php" class="btn btn-success">Send Message</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-people-fill text-info" style="font-size: 2rem;"></i>
                <h5 class="mt-2">Browse Users</h5>
                <p class="text-muted">Find students, landlords, and admins</p>
                <a href="browse_users.php" class="btn btn-info">Browse Users</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 