<?php
session_start();
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Chat';

// Include dashboard header
include '../includes/dashboard_header.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['with'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$chat_with = (int)$_GET['with']; // The ID of the person you're chatting with

// Fetch receiver details
$receiver = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$receiver->execute([$chat_with]);
$receiver_name = $receiver->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message']);
    if (!empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $chat_with, $message]);
        // Redirect to refresh the page and show the new message
        header("Location: chat.php?with=$chat_with");
        exit;
    }
}

// Mark messages as read when viewing chat
$mark_read_stmt = $pdo->prepare("UPDATE messages SET is_read = TRUE WHERE receiver_id = ? AND sender_id = ? AND is_read = FALSE");
$mark_read_stmt->execute([$user_id, $chat_with]);

// Fetch chat history
$stmt = $pdo->prepare("
    SELECT m.*, u.name AS sender_name
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
    ORDER BY created_at ASC
");
$stmt->execute([$user_id, $chat_with, $chat_with, $user_id]);
$chat_messages = $stmt->fetchAll();
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">💬 Chat with <?= htmlspecialchars($receiver_name) ?></h3>
        <a href="inbox.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Back to Inbox
        </a>
    </div>
    <div class="card-body">
        <div class="border rounded p-3 mb-3" style="height: 400px; overflow-y: auto; background: #f8f9fa;">
            <?php if (empty($chat_messages)): ?>
                <p class="text-muted text-center mt-4">No messages yet. Start the conversation!</p>
            <?php else: ?>
                <?php foreach ($chat_messages as $msg): ?>
                    <div class="mb-3 <?= $msg['sender_id'] == $user_id ? 'text-end' : '' ?>">
                        <div class="d-inline-block">
                            <div class="bg-<?= $msg['sender_id'] == $user_id ? 'primary text-white' : 'light' ?> p-2 rounded" style="max-width: 70%;">
                                <?= nl2br(htmlspecialchars($msg['content'])) ?>
                            </div>
                            <div class="small text-muted mt-1">
                                <?= $msg['sender_id'] == $user_id ? 'You' : htmlspecialchars($msg['sender_name']) ?> • 
                                <?= date('M j, g:i A', strtotime($msg['created_at'])) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <form method="POST" class="d-flex gap-2">
            <input type="text" name="message" class="form-control" placeholder="Type a message..." required>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-send"></i> Send
            </button>
        </form>
    </div>
</div>

<form method="POST" class="d-flex gap-2">
    <input type="text" name="message" class="form-control" placeholder="Type a message..." required>
    <button type="submit" class="btn btn-primary">Send</button>
</form>

<?php include '../includes/footer.php'; ?>
