<?php
session_start();
include '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'landlord') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "No property selected.";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    echo "Property not found or not yours.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = $_POST['title'];
    $location  = $_POST['location'];
    $price     = $_POST['price'];
    $room_type = $_POST['room_type'];
    $amenities = $_POST['amenities'];

    $stmt = $pdo->prepare("UPDATE properties SET title = ?, location = ?, price = ?, room_type = ?, amenities = ? WHERE id = ?");
    $stmt->execute([$title, $location, $price, $room_type, $amenities, $id]);

    echo "<div class='alert alert-success'>Property updated!</div>";
}

include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Edit Property';

// Include dashboard header
include '../includes/dashboard_header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="bi bi-pencil"></i> Edit Property
                </h3>
            </div>
            <div class="card-body">
<form method="post" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($property['title']) ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($property['location']) ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Room Type</label>
        <input type="text" name="room_type" class="form-control" value="<?= $property['room_type'] ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Annual Rent (GHS)</label>
        <input type="number" name="price" class="form-control" value="<?= $property['price'] ?>" required>
        <div class="form-text">Annual rental amount</div>
    </div>
    <div class="col-12">
        <label class="form-label">Amenities</label>
        <textarea name="amenities" class="form-control"><?= htmlspecialchars($property['amenities']) ?></textarea>
    </div>
                <div class="col-12">
                    <button class="btn btn-success" type="submit">
                        <i class="bi bi-check-circle"></i> Update Property
                    </button>
                    <a href="../dashboard/my_properties.php" class="btn btn-outline-secondary ms-2">
                        <i class="bi bi-arrow-left"></i> Back to Properties
                    </a>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
