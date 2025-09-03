<?php
session_start();
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/middleware.php';
requireLandlordAccess();

// Handle reservation creation/update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $property_id = (int)$_POST['property_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $status = $_POST['status'];
    $notes = trim($_POST['notes'] ?? '');
    $reservation_id = isset($_POST['reservation_id']) ? (int)$_POST['reservation_id'] : 0;
    
    // Validate dates
    $errors = [];
    if ($start_date >= $end_date) {
        $errors[] = "End date must be after start date";
    }
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            if ($reservation_id > 0) {
                // Update existing reservation
                $stmt = $pdo->prepare("
                    UPDATE reservations 
                    SET start_date = ?, end_date = ?, status = ?, notes = ? 
                    WHERE id = ? AND landlord_id = ?
                ");
                $stmt->execute([$start_date, $end_date, $status, $notes, $reservation_id, $_SESSION['user_id']]);
                $success_message = "Reservation updated successfully.";
            } else {
                // Create new reservation
                $stmt = $pdo->prepare("
                    INSERT INTO reservations (property_id, landlord_id, start_date, end_date, status, notes) 
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$property_id, $_SESSION['user_id'], $start_date, $end_date, $status, $notes]);
                $success_message = "Reservation created successfully.";
            }
            
            $pdo->commit();
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error_message = "Failed to save reservation. Please try again.";
            logError("Reservation save failed: " . $e->getMessage());
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}

// Handle reservation deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_reservation'])) {
    $reservation_id = (int)$_POST['reservation_id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ? AND landlord_id = ?");
        $stmt->execute([$reservation_id, $_SESSION['user_id']]);
        $success_message = "Reservation deleted successfully.";
    } catch (PDOException $e) {
        $error_message = "Failed to delete reservation. Please try again.";
        logError("Reservation deletion failed: " . $e->getMessage());
    }
}

// Fetch landlord's properties
$stmt = $pdo->prepare("
    SELECT id, title, location, status, is_available 
    FROM properties 
    WHERE landlord_id = ? AND status = 'approved'
    ORDER BY title
");
$stmt->execute([$_SESSION['user_id']]);
$properties = $stmt->fetchAll();

// Fetch existing reservations
$stmt = $pdo->prepare("
    SELECT r.*, p.title as property_title, p.location 
    FROM reservations r 
    JOIN properties p ON r.property_id = p.id 
    WHERE r.landlord_id = ? 
    ORDER BY r.start_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$reservations = $stmt->fetchAll();

include '../includes/header.php';
$page_title = 'Manage Reservations';
include '../includes/dashboard_header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar-range"></i> Manage Reservations</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reservationModal">
            <i class="bi bi-plus-circle"></i> Add Reservation
        </button>
    </div>
    
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($success_message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($error_message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Property Availability Overview -->
    <div class="row mb-4">
        <?php foreach ($properties as $property): ?>
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><?= htmlspecialchars($property['title']) ?></h6>
                        <span class="badge bg-<?= $property['is_available'] ? 'success' : 'danger' ?>">
                            <?= $property['is_available'] ? 'Available' : 'Unavailable' ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-2">
                            <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($property['location']) ?>
                        </p>
                        <div class="d-grid">
                            <button type="button" class="btn btn-outline-primary btn-sm" 
                                    onclick="addReservationForProperty(<?= $property['id'] ?>, '<?= htmlspecialchars($property['title']) ?>')">
                                <i class="bi bi-calendar-plus"></i> Add Reservation
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Existing Reservations -->
    <?php if (!empty($reservations)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-check"></i> Current Reservations (<?= count($reservations) ?>)
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Date Range</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($reservation['property_title']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($reservation['location']) ?></small>
                                    </td>
                                    <td>
                                        <strong><?= date('M j, Y', strtotime($reservation['start_date'])) ?></strong> to<br>
                                        <strong><?= date('M j, Y', strtotime($reservation['end_date'])) ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= getStatusBadgeColor($reservation['status']) ?>">
                                            <?= ucfirst($reservation['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($reservation['notes']): ?>
                                            <small><?= htmlspecialchars($reservation['notes']) ?></small>
                                        <?php else: ?>
                                            <em class="text-muted">No notes</em>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary btn-sm" 
                                                    onclick="editReservation(<?= $reservation['id'] ?>, '<?= $reservation['property_id'] ?>', '<?= $reservation['start_date'] ?>', '<?= $reservation['end_date'] ?>', '<?= $reservation['status'] ?>', '<?= htmlspecialchars($reservation['notes']) ?>')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to delete this reservation?')">
                                                <input type="hidden" name="reservation_id" value="<?= $reservation['id'] ?>">
                                                <button type="submit" name="delete_reservation" class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-x display-1 text-muted"></i>
            <h4 class="mt-3">No Reservations Yet</h4>
            <p class="text-muted">You haven't set any property reservations yet.</p>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reservationModal">
                <i class="bi bi-plus-circle"></i> Add Your First Reservation
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Reservation Modal -->
<div class="modal fade" id="reservationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reservationModalTitle">Add New Reservation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="reservation_id" id="reservation_id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="property_id" class="form-label">Property *</label>
                                <select class="form-select" id="property_id" name="property_id" required>
                                    <option value="">Select Property</option>
                                    <?php foreach ($properties as $property): ?>
                                        <option value="<?= $property['id'] ?>"><?= htmlspecialchars($property['title']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="available">Available</option>
                                    <option value="reserved">Reserved</option>
                                    <option value="booked">Booked</option>
                                    <option value="maintenance">Maintenance</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date *</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date *</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" 
                                  placeholder="Optional notes about this reservation period..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="reservationSubmitBtn">Save Reservation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function addReservationForProperty(propertyId, propertyTitle) {
    document.getElementById('reservation_id').value = '';
    document.getElementById('property_id').value = propertyId;
    document.getElementById('start_date').value = '';
    document.getElementById('end_date').value = '';
    document.getElementById('status').value = 'available';
    document.getElementById('notes').value = '';
    
    document.getElementById('reservationModalTitle').textContent = 'Add Reservation for ' + propertyTitle;
    document.getElementById('reservationSubmitBtn').textContent = 'Save Reservation';
    
    new bootstrap.Modal(document.getElementById('reservationModal')).show();
}

function editReservation(reservationId, propertyId, startDate, endDate, status, notes) {
    document.getElementById('reservation_id').value = reservationId;
    document.getElementById('property_id').value = propertyId;
    document.getElementById('start_date').value = startDate;
    document.getElementById('end_date').value = endDate;
    document.getElementById('status').value = status;
    document.getElementById('notes').value = notes;
    
    document.getElementById('reservationModalTitle').textContent = 'Edit Reservation';
    document.getElementById('reservationSubmitBtn').textContent = 'Update Reservation';
    
    new bootstrap.Modal(document.getElementById('reservationModal')).show();
}

// Set minimum dates for date inputs
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').min = today;
    document.getElementById('end_date').min = today;
    
    // Update end date min when start date changes
    document.getElementById('start_date').addEventListener('change', function() {
        document.getElementById('end_date').min = this.value;
        if (document.getElementById('end_date').value && document.getElementById('end_date').value <= this.value) {
            document.getElementById('end_date').value = '';
        }
    });
});
</script>

<?php
function getStatusBadgeColor($status) {
    switch ($status) {
        case 'available': return 'success';
        case 'reserved': return 'warning';
        case 'booked': return 'danger';
        case 'maintenance': return 'secondary';
        default: return 'secondary';
    }
}
?>

<?php include '../includes/footer.php'; ?>
