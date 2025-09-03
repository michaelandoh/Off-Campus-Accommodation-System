<?php
session_start();
include 'includes/config.php';
include 'includes/middleware.php';
requireSearchAccess(); // Requires login

// Get property details
$property_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$property_id) {
    header("Location: search.php?error=invalid_property");
    exit();
}

// Fetch property details
$stmt = $pdo->prepare("
    SELECT p.*, u.name as landlord_name, u.email as landlord_email 
    FROM properties p 
    JOIN users u ON p.landlord_id = u.id 
    WHERE p.id = ? AND p.status = 'approved' AND p.is_available = 1
");
$stmt->execute([$property_id]);
$property = $stmt->fetch();

if (!$property) {
    header("Location: search.php?error=property_not_found");
    exit();
}

// Check if student already has an approved booking (not just pending)
$stmt = $pdo->prepare("
    SELECT b.*, p.title as existing_property_title 
    FROM bookings b 
    JOIN properties p ON b.property_id = p.id 
    WHERE b.student_id = ? AND b.status IN ('approved', 'student_confirmed')
    LIMIT 1
");
$stmt->execute([$_SESSION['user_id']]);
$existing_approved_booking = $stmt->fetch();

// Count pending bookings for info display
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM bookings 
    WHERE student_id = ? AND status = 'pending'
");
$stmt->execute([$_SESSION['user_id']]);
$pending_bookings_count = $stmt->fetchColumn();

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $check_in_date = $_POST['check_in_date'];
    $check_out_date = $_POST['check_out_date'];
    $message = trim($_POST['message']);
    
    // Validate dates
    $today = date('Y-m-d');
    $errors = [];
    
    if ($check_in_date < $today) {
        $errors[] = "Check-in date cannot be in the past";
    }
    
    if ($check_out_date <= $check_in_date) {
        $errors[] = "Check-out date must be after check-in date";
    }
    
    // Calculate total amount (annual rental)
    $check_in = new DateTime($check_in_date);
    $check_out = new DateTime($check_out_date);
    $years = $check_in->diff($check_out)->days / 365.25; // Convert days to years
    $total_amount = $years * $property['price'];
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Check if student already has an approved booking (not just pending)
            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM bookings 
                WHERE student_id = ? AND status IN ('approved', 'student_confirmed')
            ");
            $stmt->execute([$_SESSION['user_id']]);
            
            if ($stmt->fetchColumn() > 0) {
                $errors[] = "You already have an approved booking. Please cancel your approved booking before making a new one.";
            } else {
                // Check if property is available for the selected dates
                $stmt = $pdo->prepare("
                    SELECT COUNT(*) FROM bookings 
                    WHERE property_id = ? AND status IN ('pending', 'approved', 'student_confirmed') 
                    AND (
                        (check_in_date <= ? AND check_out_date >= ?) OR
                        (check_in_date <= ? AND check_out_date >= ?) OR
                        (check_in_date >= ? AND check_out_date <= ?)
                    )
                ");
                $stmt->execute([$property_id, $check_in_date, $check_in_date, $check_out_date, $check_out_date, $check_in_date, $check_out_date]);
                
                if ($stmt->fetchColumn() > 0) {
                    $errors[] = "Property is not available for the selected dates";
                } else {
                    // Create booking
                    $stmt = $pdo->prepare("
                        INSERT INTO bookings (student_id, property_id, landlord_id, booking_date, check_in_date, check_out_date, total_amount, message) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $_SESSION['user_id'],
                        $property_id,
                        $property['landlord_id'],
                        date('Y-m-d'),
                        $check_in_date,
                        $check_out_date,
                        $total_amount,
                        $message
                    ]);
                    
                    $booking_id = $pdo->lastInsertId();
                    
                    // Send notification message to landlord
                    $stmt = $pdo->prepare("
                        INSERT INTO messages (sender_id, receiver_id, content) 
                        VALUES (?, ?, ?)
                    ");
                    $stmt->execute([
                        $_SESSION['user_id'],
                        $property['landlord_id'],
                        "New booking request for {$property['title']} from " . date('M j, Y', strtotime($check_in_date)) . " to " . date('M j, Y', strtotime($check_out_date)) . ". Total: $" . number_format($total_amount, 2)
                    ]);
                    
                    $pdo->commit();
                    
                    // Log activity
                    logUserActivity('property_booking_created', "Property: {$property['title']}, Dates: $check_in_date to $check_out_date");
                    
                    header("Location: my_bookings.php?success=booking_created");
                    exit();
                }
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = "Failed to create booking. Please try again.";
            logError("Booking creation failed: " . $e->getMessage());
        }
    }
}

include 'includes/header.php';
$page_title = 'Book Property';
include 'includes/dashboard_header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4><i class="bi bi-calendar-check"></i> Book Property</h4>
                </div>
                <div class="card-body">
                    <?php if ($existing_approved_booking): ?>
                        <div class="alert alert-warning">
                            <h6><i class="bi bi-exclamation-triangle"></i> Approved Booking Found</h6>
                            <p class="mb-2">You already have an approved booking for <strong><?= htmlspecialchars($existing_approved_booking['existing_property_title']) ?></strong>.</p>
                            <p class="mb-0">Please cancel your approved booking before making a new one. You can have multiple pending bookings, but only one approved booking at a time.</p>
                            <div class="mt-2">
                                <a href="my_bookings.php" class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-calendar-check"></i> View My Bookings
                                </a>
                            </div>
                        </div>
                    <?php elseif ($pending_bookings_count > 0): ?>
                        <div class="alert alert-info">
                            <h6><i class="bi bi-info-circle"></i> Multiple Bookings Allowed</h6>
                            <p class="mb-0">You currently have <strong><?= $pending_bookings_count ?></strong> pending booking(s). You can book multiple properties until you get an approval. Once approved, you'll need to cancel that booking before making new ones.</p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="needs-validation" novalidate <?= $existing_approved_booking ? 'style="opacity: 0.6; pointer-events: none;"' : '' ?>>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="check_in_date" class="form-label">Academic Year Start *</label>
                                    <input type="date" class="form-control" id="check_in_date" name="check_in_date" 
                                           value="<?= htmlspecialchars($_POST['check_in_date'] ?? '') ?>" 
                                           min="<?= date('Y-m-d') ?>" required>
                                    <div class="invalid-feedback">Please select the start of your academic year.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="check_out_date" class="form-label">Academic Year End *</label>
                                    <input type="date" class="form-control" id="check_out_date" name="check_out_date" 
                                           value="<?= htmlspecialchars($_POST['check_out_date'] ?? '') ?>" 
                                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                                    <div class="invalid-feedback">Please select the end of your academic year.</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message to Landlord</label>
                            <textarea class="form-control" id="message" name="message" rows="4" 
                                      placeholder="Tell the landlord about your stay plans, any special requirements, or questions..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-calendar-check"></i> Book Property
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-house"></i> Property Details</h5>
                </div>
                <div class="card-body">
                    <?php if ($property['image']): ?>
                        <img src="uploads/<?= htmlspecialchars($property['image']) ?>" 
                             class="img-fluid rounded mb-3" alt="<?= htmlspecialchars($property['title']) ?>">
                    <?php endif; ?>
                    
                    <h6 class="card-title"><?= htmlspecialchars($property['title']) ?></h6>
                    <p class="text-muted mb-2"><?= htmlspecialchars($property['location']) ?></p>
                    
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Room Type:</span>
                        <span class="badge bg-info"><?= htmlspecialchars($property['room_type']) ?></span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Annual Rent:</span>
                        <span class="h5 text-primary mb-0">$<?= number_format($property['price'], 2) ?></span>
                        <small class="text-muted">per year</small>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-2">
                        <small class="text-muted">Landlord:</small><br>
                        <strong><?= htmlspecialchars($property['landlord_name']) ?></strong>
                    </div>
                    
                    <div class="mb-2">
                        <small class="text-muted">Contact:</small><br>
                        <a href="mailto:<?= htmlspecialchars($property['landlord_email']) ?>" class="text-decoration-none">
                            <?= htmlspecialchars($property['landlord_email']) ?>
                        </a>
                    </div>
                    
                    <div class="mt-3">
                        <a href="property_detail.php?id=<?= $property_id ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-eye"></i> View Full Details
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Price Calculator -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6><i class="bi bi-calculator"></i> Price Calculator</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <label for="calc_check_in" class="form-label">Academic Year Start:</label>
                        <input type="date" class="form-control form-control-sm" id="calc_check_in" 
                               min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="mb-2">
                        <label for="calc_check_out" class="form-label">Academic Year End:</label>
                        <input type="date" class="form-control form-control-sm" id="calc_check_out" 
                               min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                    </div>
                    <div class="text-center">
                        <span class="h6 text-primary" id="calculated_price">$0.00</span>
                        <small class="d-block text-muted">Total for academic year</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Price calculator
function calculatePrice() {
    const checkIn = document.getElementById('calc_check_in').value;
    const checkOut = document.getElementById('calc_check_out').value;
    const annualPrice = <?= $property['price'] ?>;
    
    if (checkIn && checkOut && checkIn < checkOut) {
        const start = new Date(checkIn);
        const end = new Date(checkOut);
        const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
        const years = days / 365.25; // Convert days to years
        const total = years * annualPrice;
        document.getElementById('calculated_price').textContent = '$' + total.toFixed(2);
    } else {
        document.getElementById('calculated_price').textContent = '$0.00';
    }
}

// Update main form dates when calculator changes
document.getElementById('calc_check_in').addEventListener('change', function() {
    document.getElementById('check_in_date').value = this.value;
    calculatePrice();
});

document.getElementById('calc_check_out').addEventListener('change', function() {
    document.getElementById('check_out_date').value = this.value;
    calculatePrice();
});

// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();
</script>

<?php include 'includes/footer.php'; ?>
