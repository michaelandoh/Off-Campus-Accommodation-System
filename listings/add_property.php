<?php
session_start();
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/middleware.php';

// Check if user is a verified landlord or admin
if ($_SESSION['role'] === 'landlord') {
    requireVerifiedLandlord();
} else {
    requireAdmin();
}

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price       = $_POST['price'];
    $location    = trim($_POST['location']);
    $room_type   = $_POST['room_type'];
    $amenities   = trim($_POST['amenities']);
    $landlord_id = $_SESSION['user_id'];
    $image       = null;

    // Image upload
    if (!empty($_FILES['image']['name'])) {
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed_types)) {
            $image = uniqid() . '.' . $ext;
            $target = '../uploads/' . $image;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                // Image uploaded successfully
            } else {
                $error = "Failed to upload image. Please try again.";
            }
        } else {
            $error = "Invalid image format. Please use JPG, PNG, or GIF.";
        }
    }

    // Validate input
    if (empty($title) || empty($price) || empty($location) || empty($room_type)) {
        $error = "Please fill all required fields.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Please enter a valid price.";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO properties (landlord_id, title, description, price, location, room_type, amenities, image, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
            ");
            $stmt->execute([$landlord_id, $title, $description, $price, $location, $room_type, $amenities, $image]);
            $success = "Property added successfully! It will be reviewed by our team before being published.";
            logUserActivity('property_added', "Title: $title, Price: $price, Location: $location");
        } catch (PDOException $e) {
            $error = "Failed to add property. Please try again.";
            logError("Property addition failed: " . $e->getMessage());
        }
    }
}

// Include header
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Add New Property';

// Include dashboard header
include '../includes/dashboard_header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="bi bi-plus-circle"></i> Add New Property
                </h3>
                <p class="text-muted mb-0">Create a detailed listing for your accommodation</p>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i>
                        <?= htmlspecialchars($success) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="mt-4">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label">Property Title *</label>
                                <input type="text" name="title" id="title" class="form-control" 
                                       placeholder="e.g., Cozy Student Apartment near Campus" required>
                                <div class="form-text">Make it descriptive and appealing to students</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="room_type" class="form-label">Room Type *</label>
                                <select name="room_type" id="room_type" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <option value="Single">Single Room</option>
                                    <option value="Shared">Shared Room</option>
                                    <option value="Studio">Studio Apartment</option>
                                    <option value="Apartment">Full Apartment</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label">Annual Rent (GHS) *</label>
                                <input type="number" name="price" id="price" class="form-control" 
                                       placeholder="0.00" min="0" step="0.01" required>
                                <div class="form-text">Enter the total annual rental amount for this property</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="location" class="form-label">Location *</label>
                                <input type="text" name="location" id="location" class="form-control" 
                                       placeholder="e.g., East Legon, Accra" required>
                                <div class="form-text">Be specific about the area and nearby landmarks</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Detailed Description</label>
                        <textarea name="description" id="description" rows="6" class="form-control" 
                                  placeholder="Describe the property, its features, what makes it special for students..."></textarea>
                        <div class="form-text">
                            Include details about: room size, furniture, utilities, nearby facilities, 
                            transportation, and any special features that would appeal to students.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="amenities" class="form-label">Amenities & Features</label>
                        <textarea name="amenities" id="amenities" rows="4" class="form-control" 
                                  placeholder="WiFi, Kitchen, Laundry, Security, Parking, etc."></textarea>
                        <div class="form-text">
                            List all amenities included with the rent. Separate with commas.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Property Photos</label>
                        <input type="file" name="image" id="image" accept="image/*" class="form-control">
                        <div class="form-text">
                            Upload clear, high-quality photos of the property. 
                            Accepted formats: JPG, PNG, GIF (Max 5MB)
                        </div>
                    </div>

                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title">
                                <i class="bi bi-info-circle"></i> Listing Guidelines
                            </h6>
                            <ul class="mb-0 small">
                                <li>Be honest and accurate about your property</li>
                                <li>Include all relevant details that students would want to know</li>
                                <li>Use clear, professional photos</li>
                                <li>Respond promptly to student inquiries</li>
                                <li>Keep your listing information up to date</li>
                            </ul>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add Property
                        </button>
                        <a href="../dashboard/my_properties.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to My Properties
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
