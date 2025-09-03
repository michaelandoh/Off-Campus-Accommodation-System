<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Manage Users';

// Include dashboard header
include '../includes/dashboard_header.php';

// Handle actions
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
}
if (isset($_GET['suspend'])) {
    $id = $_GET['suspend'];
    $pdo->prepare("UPDATE users SET status = 'suspended' WHERE id = ?")->execute([$id]);
}
if (isset($_GET['unsuspend'])) {
    $id = $_GET['unsuspend'];
    $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([$id]);
}

// Fetch users
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<h2>👥 Manage Users</h2>

<a href="add_user.php" class="btn btn-success mb-3">➕ Add New User</a>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th>City</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $i => $user): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td>
                    <img src="<?= $user['profile_photo'] ? '../' . $user['profile_photo'] : '../assets/img/default-avatar.png' ?>" 
                         alt="Profile Photo" 
                         class="rounded-circle" 
                         style="width: 40px; height: 40px; object-fit: cover;">
                </td>
                <td>
                    <strong><?= htmlspecialchars($user['name']) ?></strong>
                    <?php if ($user['gender']): ?>
                        <br><small class="text-muted"><?= ucfirst(str_replace('_', ' ', $user['gender'])) ?></small>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td>
                    <?php if ($user['phone']): ?>
                        <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($user['phone']) ?>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'landlord' ? 'success' : 'primary') ?>">
                        <?= ucfirst($user['role']) ?>
                    </span>
                </td>
                <td>
                    <?php if ($user['status'] === 'active'): ?>
                        <span class="badge bg-success">Active</span>
                    <?php elseif ($user['status'] === 'suspended'): ?>
                        <span class="badge bg-danger">Suspended</span>
                    <?php else: ?>
                        <span class="badge bg-warning">Pending</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($user['city']): ?>
                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($user['city']) ?>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="../view_profile.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-info" title="View Profile">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <?php if ($user['status'] === 'active'): ?>
                            <a href="?suspend=<?= $user['id'] ?>" class="btn btn-sm btn-warning" title="Suspend">
                                <i class="bi bi-pause-circle"></i>
                            </a>
                        <?php else: ?>
                            <a href="?unsuspend=<?= $user['id'] ?>" class="btn btn-sm btn-success" title="Activate">
                                <i class="bi bi-play-circle"></i>
                            </a>
                        <?php endif; ?>
                        <a href="?delete=<?= $user['id'] ?>" onclick="return confirm('Delete this user? This action cannot be undone.')" 
                           class="btn btn-sm btn-danger" title="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
