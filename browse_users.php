<?php
session_start();
include 'includes/config.php';
include 'includes/header.php';

// Set page title for breadcrumb
$page_title = 'Browse Users';

// Include dashboard header
include 'includes/dashboard_header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role_filter = $_GET['role'] ?? '';
$search = $_GET['search'] ?? '';

// Build the query
$where_conditions = ["id != ?"];
$params = [$user_id];

if ($role_filter) {
    $where_conditions[] = "role = ?";
    $params[] = $role_filter;
}

if ($search) {
    $where_conditions[] = "(name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = implode(" AND ", $where_conditions);

$stmt = $pdo->prepare("
    SELECT id, name, email, role, created_at,
           (SELECT COUNT(*) FROM messages WHERE sender_id = ? AND receiver_id = users.id) as messages_sent,
           (SELECT COUNT(*) FROM messages WHERE sender_id = users.id AND receiver_id = ?) as messages_received
    FROM users 
    WHERE $where_clause
    ORDER BY name
");
$stmt->execute(array_merge([$user_id, $user_id], $params));
$users = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="bi bi-people"></i> Browse Users
                </h3>
            </div>
            <div class="card-body">
                <!-- Search and Filter -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by name or email..." 
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="role" class="form-control">
                            <option value="">All Roles</option>
                            <option value="student" <?= $role_filter === 'student' ? 'selected' : '' ?>>Students</option>
                            <option value="landlord" <?= $role_filter === 'landlord' ? 'selected' : '' ?>>Landlords</option>
                            <option value="admin" <?= $role_filter === 'admin' ? 'selected' : '' ?>>Admins</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="browse_users.php" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-clockwise"></i> Clear
                        </a>
                    </div>
                </form>

                <!-- Users List -->
                <?php if (empty($users)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-people" style="font-size: 3rem; color: #ccc;"></i>
                        <h4 class="mt-3 text-muted">No users found</h4>
                        <p class="text-muted">Try adjusting your search criteria.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($users as $user): ?>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">
                                                <?= htmlspecialchars($user['name']) ?>
                                            </h6>
                                            <span class="badge bg-<?= $user['role'] === 'student' ? 'success' : ($user['role'] === 'landlord' ? 'warning' : 'danger') ?>">
                                                <?= ucfirst($user['role']) ?>
                                            </span>
                                        </div>
                                        <p class="text-muted small mb-2">
                                            <i class="bi bi-envelope"></i> <?= htmlspecialchars($user['email']) ?>
                                        </p>
                                        <div class="row text-center mb-3">
                                            <div class="col-6">
                                                <small class="text-muted">Sent</small>
                                                <div class="fw-bold"><?= $user['messages_sent'] ?></div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Received</small>
                                                <div class="fw-bold"><?= $user['messages_received'] ?></div>
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            Member since <?= date('M Y', strtotime($user['created_at'])) ?>
                                        </small>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <div class="d-flex gap-2">
                                            <a href="messages/chat.php?with=<?= $user['id'] ?>" 
                                               class="btn btn-primary btn-sm flex-fill">
                                                <i class="bi bi-chat"></i> Chat
                                            </a>
                                            <a href="messages/send_message.php?receiver_id=<?= $user['id'] ?>" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-send"></i>
                                            </a>
                                        </div>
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

<?php include 'includes/footer.php'; ?> 