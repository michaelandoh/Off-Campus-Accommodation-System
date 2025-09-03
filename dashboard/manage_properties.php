<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Manage Properties';

// Include dashboard header
include '../includes/dashboard_header.php';

// Handle actions
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM properties WHERE id = ?")->execute([$id]);
}
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $pdo->prepare("UPDATE properties SET status = 'approved' WHERE id = ?")->execute([$id]);
}
if (isset($_GET['suspend'])) {
    $id = $_GET['suspend'];
    $pdo->prepare("UPDATE properties SET status = 'suspended' WHERE id = ?")->execute([$id]);
}
if (isset($_GET['unsuspend'])) {
    $id = $_GET['unsuspend'];
    $pdo->prepare("UPDATE properties SET status = 'approved' WHERE id = ?")->execute([$id]);
}

// Fetch all properties with landlord names
$stmt = $pdo->prepare("
    SELECT p.*, u.name AS landlord_name, u.email AS landlord_email
    FROM properties p
    JOIN users u ON p.landlord_id = u.id
    ORDER BY p.id DESC
");
$stmt->execute();
$properties = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">🏠 Manage Properties</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Location</th>
                                <th>Room Type</th>
                                <th>Price</th>
                                <th>Owner</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($properties as $i => $p): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($p['title']) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($p['description']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($p['location']) ?></td>
                                <td><span class="badge bg-info"><?= htmlspecialchars($p['room_type']) ?></span></td>
                                <td><strong>GHS <?= number_format($p['price'], 2) ?></strong></td>
                                <td>
                                    <?= htmlspecialchars($p['landlord_name']) ?>
                                    <br><small class="text-muted"><?= htmlspecialchars($p['landlord_email']) ?></small>
                                </td>
                                <td>
                                    <?php if ($p['status'] === 'approved'): ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php elseif ($p['status'] === 'pending'): ?>
                                        <span class="badge bg-warning">Pending</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Suspended</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="../listings/property_detail.php?id=<?= $p['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if ($p['status'] === 'pending'): ?>
                                            <a href="?approve=<?= $p['id'] ?>" class="btn btn-sm btn-success" title="Approve">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($p['status'] === 'approved'): ?>
                                            <a href="?suspend=<?= $p['id'] ?>" class="btn btn-sm btn-warning" title="Suspend">
                                                <i class="bi bi-pause-circle"></i>
                                            </a>
                                        <?php elseif ($p['status'] === 'suspended'): ?>
                                            <a href="?unsuspend=<?= $p['id'] ?>" class="btn btn-sm btn-info" title="Unsuspend">
                                                <i class="bi bi-play-circle"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="?delete=<?= $p['id'] ?>" 
                                           onclick="return confirm('Are you sure you want to delete this property?')" 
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
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
