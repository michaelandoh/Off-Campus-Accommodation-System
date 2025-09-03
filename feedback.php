<?php
session_start();
include 'includes/config.php';
include 'includes/auth.php';
include 'includes/header.php';

// Set page title for breadcrumb
$page_title = 'Feedback & Support';

// Include dashboard header
include 'includes/dashboard_header.php';

$message = '';
$error = '';

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $feedback_type = $_POST['feedback_type'];
    $subject = trim($_POST['subject']);
    $message_text = trim($_POST['message']);
    $priority = $_POST['priority'];
    
    // Validate input
    if (empty($subject) || empty($message_text)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $user_id = $_SESSION['user_id'] ?? null;
            
            $stmt = $pdo->prepare("
                INSERT INTO user_feedback (user_id, feedback_type, subject, message, priority) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$user_id, $feedback_type, $subject, $message_text, $priority]);
            
            $message = "Thank you for your feedback! We'll review it and get back to you soon.";
            logUserActivity('feedback_submitted', "Type: $feedback_type, Subject: $subject");
        } catch (PDOException $e) {
            $error = "Failed to submit feedback. Please try again.";
            logError("Feedback submission failed: " . $e->getMessage());
        }
    }
}

// Get user's previous feedback
$user_feedback = [];
if (isset($_SESSION['user_id'])) {
    $feedback_stmt = $pdo->prepare("
        SELECT * FROM user_feedback 
        WHERE user_id = ? 
        ORDER BY created_at DESC 
        LIMIT 10
    ");
    $feedback_stmt->execute([$_SESSION['user_id']]);
    $user_feedback = $feedback_stmt->fetchAll();
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="bi bi-chat-dots"></i> Feedback & Support
                </h3>
                <p class="text-muted mb-0">Help us improve Home Away From Home</p>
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
                
                <!-- Feedback Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Submit Feedback</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="feedback_type" class="form-label">Feedback Type *</label>
                                        <select class="form-control" id="feedback_type" name="feedback_type" required>
                                            <option value="">Select type</option>
                                            <option value="bug_report">🐛 Bug Report</option>
                                            <option value="feature_request">💡 Feature Request</option>
                                            <option value="general">💬 General Feedback</option>
                                            <option value="complaint">⚠️ Complaint</option>
                                            <option value="praise">⭐ Praise</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="priority" class="form-label">Priority</label>
                                        <select class="form-control" id="priority" name="priority">
                                            <option value="low">Low</option>
                                            <option value="medium" selected>Medium</option>
                                            <option value="high">High</option>
                                            <option value="critical">Critical</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject *</label>
                                <input type="text" class="form-control" id="subject" name="subject" 
                                       placeholder="Brief description of your feedback..." required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control" id="message" name="message" rows="6" 
                                          placeholder="Please provide detailed information about your feedback..." required></textarea>
                                <div class="form-text">
                                    <strong>For bug reports:</strong> Include steps to reproduce, browser/device info<br>
                                    <strong>For feature requests:</strong> Explain the problem you're trying to solve<br>
                                    <strong>For complaints:</strong> Provide specific details about the issue
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Submit Feedback
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Feedback History -->
                <?php if (!empty($user_feedback)): ?>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Your Previous Feedback</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>Subject</th>
                                            <th>Status</th>
                                            <th>Submitted</th>
                                            <th>Response</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($user_feedback as $feedback): ?>
                                            <tr>
                                                <td>
                                                    <?php
                                                    $type_icons = [
                                                        'bug_report' => '🐛',
                                                        'feature_request' => '💡',
                                                        'general' => '💬',
                                                        'complaint' => '⚠️',
                                                        'praise' => '⭐'
                                                    ];
                                                    $icon = $type_icons[$feedback['feedback_type']] ?? '📝';
                                                    echo $icon . ' ' . ucfirst(str_replace('_', ' ', $feedback['feedback_type']));
                                                    ?>
                                                </td>
                                                <td><?= htmlspecialchars($feedback['subject']) ?></td>
                                                <td>
                                                    <?php
                                                    $status_colors = [
                                                        'open' => 'warning',
                                                        'in_progress' => 'info',
                                                        'resolved' => 'success',
                                                        'closed' => 'secondary'
                                                    ];
                                                    $color = $status_colors[$feedback['status']] ?? 'secondary';
                                                    ?>
                                                    <span class="badge bg-<?= $color ?>">
                                                        <?= ucfirst(str_replace('_', ' ', $feedback['status'])) ?>
                                                    </span>
                                                </td>
                                                <td><?= date('M j, Y', strtotime($feedback['created_at'])) ?></td>
                                                <td>
                                                    <?php if ($feedback['resolution_notes']): ?>
                                                        <button class="btn btn-sm btn-outline-primary" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#responseModal<?= $feedback['id'] ?>">
                                                            View Response
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="text-muted">No response yet</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            
                                            <!-- Response Modal -->
                                            <?php if ($feedback['resolution_notes']): ?>
                                                <div class="modal fade" id="responseModal<?= $feedback['id'] ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Response to Your Feedback</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <h6>Your Feedback:</h6>
                                                                <p class="text-muted"><?= htmlspecialchars($feedback['message']) ?></p>
                                                                <hr>
                                                                <h6>Our Response:</h6>
                                                                <p><?= nl2br(htmlspecialchars($feedback['resolution_notes'])) ?></p>
                                                                <?php if ($feedback['resolved_at']): ?>
                                                                    <small class="text-muted">
                                                                        Resolved on <?= date('M j, Y g:i A', strtotime($feedback['resolved_at'])) ?>
                                                                    </small>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Help & Support -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Help & Support</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Quick Help:</h6>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-question-circle text-primary"></i> 
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#faqModal">Frequently Asked Questions</a>
                                    </li>
                                    <li><i class="bi bi-book text-info"></i> 
                                        <a href="includes/terms.php">Terms of Service</a>
                                    </li>
                                    <li><i class="bi bi-shield-check text-success"></i> 
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Contact Options:</h6>
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-envelope text-primary"></i> 
                                        <a href="mailto:support@hafh.com">support@hafh.com</a>
                                    </li>
                                    <li><i class="bi bi-telephone text-success"></i> 
                                        <a href="tel:+233554335765">+233 12 345 6789</a>
                                    </li>
                                    <li><i class="bi bi-clock text-warning"></i> 
                                        Support Hours: Mon-Fri 9AM-6PM
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Modal -->
<div class="modal fade" id="faqModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Frequently Asked Questions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How do I find accommodation?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Use our search page to filter properties by location, price, room type, and amenities. You can also browse all available properties and contact landlords directly.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                How do I contact a landlord?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Once you find a property you're interested in, click "View Details" and use the messaging system to contact the landlord directly. You can also send an enquiry from the property page.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How do I list my property?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Register as a landlord, complete the verification process, and then you can add properties through your dashboard. All properties are reviewed before being published.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Is the platform secure?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, we use industry-standard security measures to protect your data. All landlords are verified, and we monitor all activities to ensure a safe environment for students.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Privacy Modal -->
<div class="modal fade" id="privacyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Privacy Policy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>Data Protection</h6>
                <p>We are committed to protecting your privacy and personal information. Your data is used only for the purposes of providing our accommodation services.</p>
                
                <h6>Information We Collect</h6>
                <ul>
                    <li>Account information (name, email, role)</li>
                    <li>Property listings and details</li>
                    <li>Messages between users</li>
                    <li>Feedback and reviews</li>
                </ul>
                
                <h6>How We Use Your Information</h6>
                <ul>
                    <li>To provide our accommodation services</li>
                    <li>To verify landlord identities</li>
                    <li>To improve our platform</li>
                    <li>To communicate with you</li>
                </ul>
                
                <h6>Data Security</h6>
                <p>We implement appropriate security measures to protect your personal information from unauthorized access, alteration, or disclosure.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 