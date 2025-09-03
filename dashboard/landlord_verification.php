<?php
session_start();
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/middleware.php';

// Check if user is landlord (verified or pending verification)
requireLandlordAccess();

$landlord_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Check for verification requirement error
if (isset($_GET['error']) && $_GET['error'] === 'verification_required') {
    $error = "Your account needs to be verified before you can manage properties. Please submit verification documents below.";
}

// Handle document upload
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $verification_type = $_POST['verification_type'];
    $document_description = $_POST['document_description'];
    
    // Validate file upload
    if (isset($_FILES['document']) && $_FILES['document']['error'] == 0) {
        $allowed_types = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        $file_extension = strtolower(pathinfo($_FILES['document']['name'], PATHINFO_EXTENSION));
        
        if (in_array($file_extension, $allowed_types)) {
            $upload_dir = '../uploads/verifications/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $filename = uniqid() . '_' . time() . '.' . $file_extension;
            $filepath = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['document']['tmp_name'], $filepath)) {
                try {
                    // Start transaction
                    $pdo->beginTransaction();
                    
                    // Insert verification document
                    $stmt = $pdo->prepare("
                        INSERT INTO landlord_verifications (landlord_id, verification_type, document_path) 
                        VALUES (?, ?, ?)
                    ");
                    $stmt->execute([$landlord_id, $verification_type, $filename]);
                    
                    // Update user status to pending verification if not already active
                    $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
                    $stmt->execute([$landlord_id]);
                    $current_status = $stmt->fetchColumn();
                    
                    if ($current_status !== 'active') {
                        $stmt = $pdo->prepare("UPDATE users SET status = 'pending_verification' WHERE id = ?");
                        $stmt->execute([$landlord_id]);
                    }
                    
                    $pdo->commit();
                    
                    $message = "Verification document uploaded successfully. It will be reviewed by our team.";
                    logUserActivity('verification_document_uploaded', "Type: $verification_type");
                } catch (PDOException $e) {
                    $pdo->rollBack();
                    $error = "Failed to save verification document. Please try again.";
                    logError("Verification upload failed: " . $e->getMessage());
                }
            } else {
                $error = "Failed to upload document. Please try again.";
            }
        } else {
            $error = "Invalid file type. Please upload PDF, JPG, PNG, or DOC files only.";
        }
    } else {
        $error = "Please select a document to upload.";
    }
}

// Get landlord's verification status
$verification_stmt = $pdo->prepare("
    SELECT * FROM landlord_verifications 
    WHERE landlord_id = ? 
    ORDER BY created_at DESC
");
$verification_stmt->execute([$landlord_id]);
$verifications = $verification_stmt->fetchAll();

// Get landlord's current status
$user_stmt = $pdo->prepare("SELECT status FROM users WHERE id = ?");
$user_stmt->execute([$landlord_id]);
$user_status = $user_stmt->fetchColumn();
?>

<?php 
include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Landlord Verification';

// Include dashboard header
include '../includes/dashboard_header.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="bi bi-shield-check"></i> Landlord Verification
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i>
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Current Status -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Account Status</h6>
                                <div class="d-flex align-items-center">
                                    <?php if ($user_status === 'active'): ?>
                                        <span class="badge bg-success me-2">Verified</span>
                                        <span class="text-success">Your account is verified and active</span>
                                    <?php elseif ($user_status === 'pending_verification'): ?>
                                        <span class="badge bg-warning me-2">Pending Verification</span>
                                        <span class="text-warning">Your verification is under review</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary me-2">Unverified</span>
                                        <span class="text-muted">Please submit verification documents</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Verification Benefits</h6>
                                <ul class="list-unstyled mb-0">
                                    <li><i class="bi bi-check text-success"></i> Trust badge on your listings</li>
                                    <li><i class="bi bi-check text-success"></i> Higher visibility in search results</li>
                                    <li><i class="bi bi-check text-success"></i> Student confidence in your properties</li>
                                    <li><i class="bi bi-check text-success"></i> Priority support from our team</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Upload New Document -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Upload Verification Document</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="verification_type" class="form-label">Document Type</label>
                                        <select class="form-control" id="verification_type" name="verification_type" required>
                                            <option value="">Select document type</option>
                                            <option value="identity">Government ID (Passport, Driver's License)</option>
                                            <option value="property_ownership">Property Ownership Document</option>
                                            <option value="business_license">Business License</option>
                                            <option value="reference">Professional Reference Letter</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="document" class="form-label">Document File</label>
                                        <input type="file" class="form-control" id="document" name="document" required>
                                        <div class="form-text">Accepted formats: PDF, JPG, PNG, DOC, DOCX (Max 5MB)</div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="document_description" class="form-label">Description</label>
                                <textarea class="form-control" id="document_description" name="document_description" 
                                          rows="3" placeholder="Brief description of the document..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload"></i> Upload Document
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Verification History -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Verification History</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($verifications)): ?>
                            <p class="text-muted text-center py-3">No verification documents submitted yet.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Document Type</th>
                                            <th>Status</th>
                                            <th>Submitted</th>
                                            <th>Reviewed</th>
                                            <th>Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($verifications as $verification): ?>
                                            <tr>
                                                <td>
                                                    <?php
                                                    $type_labels = [
                                                        'identity' => 'Government ID',
                                                        'property_ownership' => 'Property Ownership',
                                                        'business_license' => 'Business License',
                                                        'reference' => 'Reference Letter'
                                                    ];
                                                    echo $type_labels[$verification['verification_type']] ?? ucfirst($verification['verification_type']);
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php if ($verification['verification_status'] === 'approved'): ?>
                                                        <span class="badge bg-success">Approved</span>
                                                    <?php elseif ($verification['verification_status'] === 'rejected'): ?>
                                                        <span class="badge bg-danger">Rejected</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning">Pending</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= date('M j, Y g:i A', strtotime($verification['created_at'])) ?></td>
                                                <td>
                                                    <?= $verification['verified_at'] ? 
                                                        date('M j, Y g:i A', strtotime($verification['verified_at'])) : 
                                                        '<span class="text-muted">Not reviewed</span>' ?>
                                                </td>
                                                <td>
                                                    <?php if ($verification['rejection_reason']): ?>
                                                        <span class="text-danger"><?= htmlspecialchars($verification['rejection_reason']) ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Verification Guidelines -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Verification Guidelines</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Required Documents:</h6>
                                <ul>
                                    <li><strong>Government ID:</strong> Valid passport, driver's license, or national ID</li>
                                    <li><strong>Property Ownership:</strong> Title deed, lease agreement, or property tax receipt</li>
                                    <li><strong>Business License:</strong> Valid business registration or license</li>
                                    <li><strong>Reference Letter:</strong> Professional reference from a recognized institution</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Document Requirements:</h6>
                                <ul>
                                    <li>Documents must be clear and legible</li>
                                    <li>File size should not exceed 5MB</li>
                                    <li>Accepted formats: PDF, JPG, PNG, DOC, DOCX</li>
                                    <li>Documents should be current and valid</li>
                                    <li>Personal information may be redacted for privacy</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?> 