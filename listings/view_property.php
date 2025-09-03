<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'View Property';

// Include dashboard header
include '../includes/dashboard_header.php';

$property_id = $_GET['id'] ?? null;

if (!$property_id || !is_numeric($property_id)) {
    echo "<div class='alert alert-danger text-center'>Invalid property ID.</div>";
    include '../includes/footer.php';
    exit;
}

// Fetch property details
$stmt = $pdo->prepare("SELECT p.*, u.name AS landlord_name, u.email AS landlord_email 
                       FROM properties p 
                       JOIN users u ON p.landlord_id = u.id 
                       WHERE p.id = ?");
$stmt->execute([$property_id]);
$property = $stmt->fetch();

if (!$property) {
    echo "<div class='alert alert-warning text-center'>Property not found.</div>";
    include '../includes/footer.php';
    exit;
}
?>

<div class="container mt-5">
    <h2><?= htmlspecialchars($property['title']) ?></h2>

    <?php if (!empty($property['image'])): ?>
        <img src="/nan_ana/uploads/<?= htmlspecialchars($property['image']) ?>" alt="Property Image" class="img-fluid mb-3 rounded" style="max-height: 400px;">
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Property Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Room Type:</strong><br>
                            <span class="badge bg-info"><?= htmlspecialchars($property['room_type'] ?? 'Single') ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Location:</strong><br>
                            <span class="text-muted"><?= htmlspecialchars($property['location']) ?></span>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Price:</strong><br>
                            <span class="h5 text-primary">GHS <?= number_format($property['price'], 2) ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong><br>
                            <?php if ($property['status'] === 'approved'): ?>
                                <span class="badge bg-success">Approved</span>
                            <?php elseif ($property['status'] === 'pending'): ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Suspended</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <hr>
                    <div>
                        <strong>Description:</strong><br>
                        <span class="text-muted"><?= nl2br(htmlspecialchars($property['description'])) ?></span>
                    </div>
                    <?php if (!empty($property['amenities'])): ?>
                        <hr>
                        <div>
                            <strong>Amenities:</strong><br>
                            <span class="text-muted"><?= nl2br(htmlspecialchars($property['amenities'])) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Landlord Information</h6>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong><br><?= htmlspecialchars($property['landlord_name']) ?></p>
                    <p><strong>Email:</strong><br>
                        <a href="mailto:<?= htmlspecialchars($property['landlord_email']) ?>">
                            <?= htmlspecialchars($property['landlord_email']) ?>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Send Enquiry Form (for students only) -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
        <div class="mt-4">
            <h5>Send Enquiry</h5>
            <form method="post" action="/nan_ana/messages/send_enquiry.php">
                <input type="hidden" name="receiver_id" value="<?= $property['landlord_id'] ?>">
                <input type="hidden" name="property_id" value="<?= $property['id'] ?>">
                <div class="mb-3">
                    <textarea name="content" class="form-control" rows="4" placeholder="Write your message to the landlord..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
