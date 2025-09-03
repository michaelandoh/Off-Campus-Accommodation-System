<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'landlord') {
    header("Location: ../login.php");
    exit;
}
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'My Properties';

// Include dashboard header
include '../includes/dashboard_header.php';

$landlord_id = $_SESSION['user_id'];

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ? AND landlord_id = ?");
    $stmt->execute([$id, $landlord_id]);
}

// Fetch landlord properties
$stmt = $pdo->prepare("SELECT * FROM properties WHERE landlord_id = ? ORDER BY id DESC");
$stmt->execute([$landlord_id]);
$properties = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">🏘️ My Properties</h3>
                <a href="add_property.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Add Property
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($properties)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-house" style="font-size: 3rem; color: #ccc;"></i>
                        <h4 class="mt-3 text-muted">No properties yet</h4>
                        <p class="text-muted">Start by adding your first property listing.</p>
                        <a href="add_property.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add Your First Property
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Location</th>
                                    <th>Room Type</th>
                                    <th>Price</th>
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
                                            <a href="edit_property.php?id=<?= $p['id'] ?>" 
                                               class="btn btn-sm btn-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
