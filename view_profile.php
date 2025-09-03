<?php
session_start();
include 'includes/config.php';
include 'includes/header.php';

// Set page title for breadcrumb
$page_title = 'View Profile';

// Include dashboard header
include 'includes/dashboard_header.php';

$user_id = $_GET['id'] ?? null;
$current_user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header("Location: index.php");
    exit;
}

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND status = 'active'");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>User not found or account is not active.</div></div>";
    include 'includes/footer.php';
    exit;
}

// Check if current user can view this profile
$can_view = true;
$is_own_profile = ($current_user_id == $user_id);

// For privacy, only show limited info to non-logged users
if (!$current_user_id) {
    $can_view = false;
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Profile Header -->
            <div class="card shadow">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <img src="<?= $user['profile_photo'] ? '/nan_ana/' . $user['profile_photo'] : '/nan_ana/assets/img/default-avatar.png' ?>" 
                                 alt="Profile Photo" 
                                 class="rounded-circle border" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        </div>
                        <div class="col-md-9">
                            <h3 class="mb-1"><?= htmlspecialchars($user['name']) ?></h3>
                            <p class="text-muted mb-2">
                                <i class="bi bi-person-badge me-2"></i>
                                <?= ucfirst($user['role']) ?>
                            </p>
                            <?php if ($user['city']): ?>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-geo-alt me-2"></i>
                                    <?= htmlspecialchars($user['city']) ?>, <?= htmlspecialchars($user['country']) ?>
                                </p>
                            <?php endif; ?>
                            <p class="text-muted mb-0">
                                <i class="bi bi-calendar me-2"></i>
                                Member since <?= date('F Y', strtotime($user['created_at'])) ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($can_view): ?>
                <!-- Detailed Profile Information -->
                <div class="row mt-4">
                    <!-- Basic Information -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person me-2"></i>Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Email:</strong><br>
                                    <span class="text-muted"><?= htmlspecialchars($user['email']) ?></span>
                                </div>
                                <?php if ($user['phone']): ?>
                                    <div class="mb-3">
                                        <strong>Phone:</strong><br>
                                        <span class="text-muted"><?= htmlspecialchars($user['phone']) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($user['date_of_birth']): ?>
                                    <div class="mb-3">
                                        <strong>Date of Birth:</strong><br>
                                        <span class="text-muted"><?= date('F j, Y', strtotime($user['date_of_birth'])) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($user['gender']): ?>
                                    <div class="mb-3">
                                        <strong>Gender:</strong><br>
                                        <span class="text-muted"><?= ucfirst(str_replace('_', ' ', $user['gender'])) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Address Information</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($user['address']): ?>
                                    <div class="mb-3">
                                        <strong>Address:</strong><br>
                                        <span class="text-muted"><?= nl2br(htmlspecialchars($user['address'])) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($user['city']): ?>
                                    <div class="mb-3">
                                        <strong>City:</strong><br>
                                        <span class="text-muted"><?= htmlspecialchars($user['city']) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($user['country']): ?>
                                    <div class="mb-3">
                                        <strong>Country:</strong><br>
                                        <span class="text-muted"><?= htmlspecialchars($user['country']) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bio Section -->
                <?php if ($user['bio']): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-chat-quote me-2"></i>About</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0"><?= nl2br(htmlspecialchars($user['bio'])) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Emergency Contact (Only show to own profile or admins) -->
                <?php if ($is_own_profile || ($_SESSION['role'] ?? '') === 'admin'): ?>
                    <?php if ($user['emergency_contact_name'] || $user['emergency_contact_phone']): ?>
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-telephone me-2"></i>Emergency Contact</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($user['emergency_contact_name']): ?>
                                    <div class="mb-2">
                                        <strong>Contact Name:</strong> <?= htmlspecialchars($user['emergency_contact_name']) ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($user['emergency_contact_phone']): ?>
                                    <div class="mb-0">
                                        <strong>Contact Phone:</strong> <?= htmlspecialchars($user['emergency_contact_phone']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="text-center mb-4">
                    <?php if ($is_own_profile): ?>
                        <a href="profile.php" class="btn btn-primary">
                            <i class="bi bi-pencil me-2"></i>Edit Profile
                        </a>
                    <?php else: ?>
                        <a href="messages/send_message.php?receiver_id=<?= $user['id'] ?>" class="btn btn-primary">
                            <i class="bi bi-envelope me-2"></i>Send Message
                        </a>
                    <?php endif; ?>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Home
                    </a>
                </div>

            <?php else: ?>
                <!-- Limited View for Non-Logged Users -->
                <div class="card mt-4">
                    <div class="card-body text-center">
                        <h5>Profile Information</h5>
                        <p class="text-muted">Please log in to view detailed profile information.</p>
                        <a href="login.php" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login to View
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 