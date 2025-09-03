<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/config.php';
include 'includes/header.php';

// Set page title for breadcrumb
$page_title = 'My Profile';

// Include dashboard header
include 'includes/dashboard_header.php';

$user_id = $_SESSION['user_id'] ?? null;
$role = $_SESSION['role'] ?? '';

if (!$user_id) {
    header("Location: login.php");
    exit;
}

$success = $error = '';

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $date_of_birth = $_POST['date_of_birth'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? 'Ghana');
    $emergency_contact_name = trim($_POST['emergency_contact_name'] ?? '');
    $emergency_contact_phone = trim($_POST['emergency_contact_phone'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate required fields
    if (empty($name) || empty($email)) {
        $error = "Name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        try {
            // Handle profile photo upload
            $profile_photo = $user['profile_photo']; // Keep existing photo by default
            
            if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = 'uploads/profile_photos/';
                
                // Create directory if it doesn't exist
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $file_info = pathinfo($_FILES['profile_photo']['name']);
                $file_extension = strtolower($file_info['extension']);
                
                // Validate file type
                $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
                if (!in_array($file_extension, $allowed_types)) {
                    $error = "Only JPG, PNG, and GIF files are allowed.";
                } else {
                    // Generate unique filename
                    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $upload_path)) {
                        // Delete old photo if exists
                        if ($user['profile_photo'] && file_exists($user['profile_photo'])) {
                            unlink($user['profile_photo']);
                        }
                        $profile_photo = $upload_path;
                    } else {
                        $error = "Failed to upload photo. Please try again.";
                    }
                }
            }

            if (empty($error)) {
                // Build update query
                $updateQuery = "UPDATE users SET 
                    name = ?, email = ?, phone = ?, profile_photo = ?, bio = ?, 
                    date_of_birth = ?, gender = ?, address = ?, city = ?, country = ?,
                    emergency_contact_name = ?, emergency_contact_phone = ?";
                $params = [
                    $name, $email, $phone, $profile_photo, $bio, 
                    $date_of_birth ?: null, $gender, $address, $city, $country,
                    $emergency_contact_name, $emergency_contact_phone
                ];

                // Add password if provided
                if (!empty($password)) {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $updateQuery .= ", password = ?";
                    $params[] = $hashed;
                }

                $updateQuery .= " WHERE id = ?";
                $params[] = $user_id;

                $updateStmt = $pdo->prepare($updateQuery);
                $updateStmt->execute($params);

                // Update session data
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;

                // Log the activity
                logActivity("User updated profile", $user_id);

                $success = "Profile updated successfully!";
                
                // Refresh user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();
            }
        } catch (PDOException $e) {
            $error = "Failed to update profile. Please try again.";
            logError("Profile update error: " . $e->getMessage(), 'PROFILE');
        }
    }
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Header -->
            <div class="text-center mb-4">
                <h2 class="display-5">👤 Profile Settings</h2>
                <p class="text-muted">Update your personal information and preferences</p>
            </div>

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

            <div class="card shadow">
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <!-- Profile Photo Section -->
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                <img src="<?= $user['profile_photo'] ? '/nan_ana/' . $user['profile_photo'] : '/nan_ana/assets/img/default-avatar.png' ?>" 
                                     alt="Profile Photo" 
                                     class="rounded-circle border" 
                                     style="width: 120px; height: 120px; object-fit: cover;">
                                <label for="profile_photo" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2" 
                                       style="cursor: pointer; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-camera"></i>
                                </label>
                            </div>
                            <input type="file" id="profile_photo" name="profile_photo" class="d-none" accept="image/*">
                            <p class="text-muted mt-2">Click the camera icon to upload a new photo</p>
                        </div>

                        <!-- Basic Information -->
                        <h5 class="mb-3"><i class="bi bi-person me-2"></i>Basic Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" 
                                       value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" 
                                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>" 
                                       placeholder="+233 XX XXX XXXX">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control" 
                                       value="<?= $user['date_of_birth'] ?? '' ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="">Select Gender</option>
                                    <option value="male" <?= ($user['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                                    <option value="female" <?= ($user['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                                    <option value="other" <?= ($user['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                                    <option value="prefer_not_to_say" <?= ($user['gender'] ?? '') === 'prefer_not_to_say' ? 'selected' : '' ?>>Prefer not to say</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control" value="<?= ucfirst($user['role']) ?>" readonly>
                            </div>
                        </div>

                        <!-- Bio Section -->
                        <div class="mb-3">
                            <label class="form-label">Bio</label>
                            <textarea name="bio" class="form-control" rows="3" 
                                      placeholder="Tell us a bit about yourself..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                        </div>

                        <!-- Address Information -->
                        <h5 class="mb-3 mt-4"><i class="bi bi-geo-alt me-2"></i>Address Information</h5>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2" 
                                      placeholder="Enter your full address"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" 
                                       value="<?= htmlspecialchars($user['city'] ?? '') ?>" 
                                       placeholder="e.g., Accra, Kumasi">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" 
                                       value="<?= htmlspecialchars($user['country'] ?? 'Ghana') ?>">
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <h5 class="mb-3 mt-4"><i class="bi bi-telephone me-2"></i>Emergency Contact</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Emergency Contact Name</label>
                                <input type="text" name="emergency_contact_name" class="form-control" 
                                       value="<?= htmlspecialchars($user['emergency_contact_name'] ?? '') ?>" 
                                       placeholder="Full name of emergency contact">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Emergency Contact Phone</label>
                                <input type="tel" name="emergency_contact_phone" class="form-control" 
                                       value="<?= htmlspecialchars($user['emergency_contact_phone'] ?? '') ?>" 
                                       placeholder="+233 XX XXX XXXX">
                            </div>
                        </div>

                        <!-- Security Section -->
                        <h5 class="mb-3 mt-4"><i class="bi bi-shield-lock me-2"></i>Security</h5>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" 
                                   placeholder="Leave empty to keep current password">
                            <small class="text-muted">Minimum 6 characters</small>
                        </div>

                        <!-- Account Information -->
                        <div class="bg-light p-3 rounded mb-4">
                            <h6 class="mb-2"><i class="bi bi-info-circle me-2"></i>Account Information</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Member since:</small><br>
                                    <strong><?= date('F j, Y', strtotime($user['created_at'])) ?></strong>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Last updated:</small><br>
                                    <strong><?= $user['updated_at'] ? date('F j, Y', strtotime($user['updated_at'])) : 'Never' ?></strong>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Back to Home
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Preview profile photo before upload
document.getElementById('profile_photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('img[alt="Profile Photo"]').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include 'includes/footer.php'; ?>
