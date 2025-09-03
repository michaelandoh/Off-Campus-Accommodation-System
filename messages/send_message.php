<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Send Message';

// Include dashboard header
include '../includes/dashboard_header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Validate session data
if (!is_numeric($_SESSION['user_id'])) {
    session_destroy();
    header("Location: ../login.php");
    exit;
}

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sender_id = $_SESSION['user_id'];
    $receiver_id = isset($_POST['receiver_id']) ? (int)$_POST['receiver_id'] : 0;
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    if ($receiver_id && $message) {
    try {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)");
        $stmt->execute([$sender_id, $receiver_id, $message]);
        $success = "Message sent successfully!";
    } catch (PDOException $e) {
        $error = "Failed to send message. Please try again.";
        error_log("Message send error: " . $e->getMessage());
    }
} else {
    $error = "All fields are required.";
}
}

// Get receiver_id from URL if provided
$selected_receiver = $_GET['receiver_id'] ?? '';

// Fetch all users to select a receiver (excluding current user)
try {
    $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE id != ? ORDER BY name");
    $stmt->execute([$_SESSION['user_id']]);
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Failed to load users. Please try again.";
    error_log("User fetch error: " . $e->getMessage());
    $users = [];
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">📤 Send a Message</h3>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?= $success ?>
                        <a href="inbox.php" class="btn btn-outline-primary btn-sm ms-2">View Messages</a>
                    </div>
                <?php elseif ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="receiver_id" class="form-label">Select Recipient</label>
                        <select name="receiver_id" id="receiver_id" class="form-control" required>
                            <option value="">-- Select a recipient --</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user['id'] ?>" <?= $selected_receiver == $user['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($user['name']) ?> (<?= ucfirst($user['role']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea name="message" id="message" rows="4" class="form-control" 
                                  placeholder="Type your message here..." required></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Send Message
                        </button>
                        <a href="inbox.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Inbox
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
