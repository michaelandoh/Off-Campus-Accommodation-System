<?php
session_start();
include '../includes/config.php';
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Property Details';

// Include dashboard header
include '../includes/dashboard_header.php';

// Validate property ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger'>Invalid property ID.</div>";
    include '../includes/footer.php';
    exit;
}

$property_id = (int)$_GET['id'];

// Fetch property with landlord info
$stmt = $pdo->prepare("
    SELECT properties.*, users.name AS landlord_name, users.email AS landlord_email
    FROM properties
    JOIN users ON properties.landlord_id = users.id
    WHERE properties.id = ? AND properties.status = 'approved'
");
$stmt->execute([$property_id]);
$property = $stmt->fetch();

if (!$property) {
    echo "<div class='alert alert-warning'>Property not found or not approved yet.</div>";
    include '../includes/footer.php';
    exit;
}
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <h2 class="mb-0"><?= htmlspecialchars($property['title']) ?></h2>
            </div>
            <div class="card-body">
                <?php if (!empty($property['image'])): ?>
                    <div class="text-center mb-4">
                        <img src="/nan_ana/uploads/<?= htmlspecialchars($property['image']) ?>" 
                             class="img-fluid rounded" style="max-height:400px; max-width:100%;">
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-8">
                        <h5>📋 Property Details</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Location:</strong><br>
                                <span class="text-muted"><?= htmlspecialchars($property['location']) ?></span>
                            </div>
                            <div class="col-md-6">
                                <strong>Room Type:</strong><br>
                                <span class="badge bg-info"><?= htmlspecialchars($property['room_type']) ?></span>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Annual Rent:</strong><br>
                                <span class="h5 text-primary">GHS <?= number_format($property['price'], 2) ?></span>
                                <small class="text-muted d-block">per year</small>
                            </div>
                            <div class="col-md-6">
                                <strong>Status:</strong><br>
                                <?php if ($property['status'] === 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php elseif ($property['status'] === 'pending'): ?>
                                    <span class="badge bg-warning">Pending Approval</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Suspended</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (!empty($property['amenities'])): ?>
                            <div class="mb-3">
                                <strong>Amenities:</strong><br>
                                <span class="text-muted"><?= nl2br(htmlspecialchars($property['amenities'])) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <strong>Description:</strong><br>
                            <span class="text-muted"><?= nl2br(htmlspecialchars($property['description'])) ?></span>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h6 class="mb-0">🏠 Landlord Information</h6>
                            </div>
                            <div class="card-body">
                                <p><strong>Name:</strong><br><?= htmlspecialchars($property['landlord_name']) ?></p>
                                <p><strong>Email:</strong><br>
                                    <a href="mailto:<?= htmlspecialchars($property['landlord_email']) ?>">
                                        <?= htmlspecialchars($property['landlord_email']) ?>
                                    </a>
                                </p>
                                <p><strong>Contact:</strong><br>
                                    <a href="messages/send_message.php?receiver_id=<?= $property['landlord_id'] ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-chat"></i> Send Message
                                    </a>
                                </p>
                                
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $property['landlord_id'] && $_SESSION['role'] === 'student'): ?>
                                    <div class="mt-3">
                                        <a href="../book_property.php?id=<?= $property_id ?>" 
                                           class="btn btn-success btn-lg w-100">
                                            <i class="bi bi-calendar-check"></i> Book This Property
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $property['landlord_id']): ?>
                    <hr>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">📩 Send an Enquiry to <?= htmlspecialchars($property['landlord_name']) ?></h5>
                        </div>
                        <div class="card-body">
                            <?php
                            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enquiry_message'])) {
                                $msg = trim($_POST['enquiry_message']);
                                if (!empty($msg)) {
                                    $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)");
                                    $stmt->execute([$_SESSION['user_id'], $property['landlord_id'], $msg]);
                                    echo "<div class='alert alert-success'>
                                            <i class='bi bi-check-circle'></i> Your message has been sent successfully!
                                          </div>";
                                } else {
                                    echo "<div class='alert alert-danger'>
                                            <i class='bi bi-exclamation-triangle'></i> Message cannot be empty.
                                          </div>";
                                }
                            }
                            ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label for="enquiry_message" class="form-label">Your Message</label>
                                    <textarea name="enquiry_message" id="enquiry_message" rows="4" 
                                              class="form-control" placeholder="Type your enquiry here..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Send Enquiry
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
