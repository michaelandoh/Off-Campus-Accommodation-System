<?php
session_start();
include 'includes/config.php';
include 'includes/header.php';

// Set page title for breadcrumb
$page_title = 'Help & Support';

// Include dashboard header
include 'includes/dashboard_header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Header -->
            <div class="text-center mb-5">
                <h1 class="display-4">🆘 Help & Support</h1>
                <p class="lead text-muted">Find answers to common questions and get the help you need</p>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-5">
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-question-circle text-primary" style="font-size: 2rem;"></i>
                            <h5 class="card-title mt-2">FAQ</h5>
                            <p class="card-text">Find answers to frequently asked questions</p>
                            <a href="#faq" class="btn btn-outline-primary">View FAQ</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-envelope text-success" style="font-size: 2rem;"></i>
                            <h5 class="card-title mt-2">Contact Us</h5>
                            <p class="card-text">Get in touch with our support team</p>
                            <a href="#contact" class="btn btn-outline-success">Contact Support</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-book text-info" style="font-size: 2rem;"></i>
                            <h5 class="card-title mt-2">User Guides</h5>
                            <p class="card-text">Step-by-step guides for using the platform</p>
                            <a href="#guides" class="btn btn-outline-info">View Guides</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div id="faq" class="mb-5">
                <h2 class="mb-4">📋 Frequently Asked Questions</h2>
                
                <div class="accordion" id="faqAccordion">
                    <!-- General Questions -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What is Home Away From Home?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Home Away From Home is a student housing platform that connects students with verified landlords to find safe, affordable accommodation near their campus. We ensure all properties are screened for safety and quality.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                How do I create an account?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Click on "Register" in the top navigation, fill in your details (name, email, password), select your role (student or landlord), and click "Register". You'll receive a confirmation and can then log in to your account.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How do I reset my password?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                On the login page, click "Forgot Password?" and enter your email address. You'll receive a password reset link via email. Click the link and follow the instructions to set a new password.
                            </div>
                        </div>
                    </div>

                    <!-- Student Questions -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                How do I find accommodation as a student?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                After logging in as a student, go to "Browse Properties" to view available accommodations. You can filter by location, room type, and price. Click on any property to view details and contact the landlord.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                How do I contact a landlord?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                On any property page, you'll find the landlord's contact information. You can also use the messaging system to send them a direct message through the platform.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Can I leave reviews for properties?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! Students can leave reviews and ratings for properties they've stayed at. This helps other students make informed decisions. Go to the property page and click "Add Review" to share your experience.
                            </div>
                        </div>
                    </div>

                    <!-- Landlord Questions -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                How do I list my property as a landlord?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                After logging in as a landlord, click "Add New Property" in your dashboard. Fill in all the details including title, description, price, location, room type, and upload photos. Your listing will be reviewed and approved within 24-48 hours.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                                How do I manage my property listings?
                            </button>
                        </h2>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                In your landlord dashboard, you can view all your properties, edit details, update photos, change prices, and delete listings. You can also see messages from interested students and manage your responses.
                            </div>
                        </div>
                    </div>

                    <!-- Technical Questions -->
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                                What if I can't log in to my account?
                            </button>
                        </h2>
                        <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                First, make sure you're using the correct email and password. If you've forgotten your password, use the "Forgot Password?" feature. If you're still having issues, contact our support team.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                                Is my personal information secure?
                            </button>
                        </h2>
                        <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, we take your privacy and security seriously. All personal information is encrypted and stored securely. We never share your contact details without your permission, and you can control what information is visible to others.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Guides Section -->
            <div id="guides" class="mb-5">
                <h2 class="mb-4">📚 User Guides</h2>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="bi bi-mortarboard me-2"></i>Student Guide</h5>
                            </div>
                            <div class="card-body">
                                <h6>Getting Started:</h6>
                                <ol>
                                    <li>Register as a student</li>
                                    <li>Complete your profile</li>
                                    <li>Browse available properties</li>
                                    <li>Contact landlords via messaging</li>
                                    <li>Schedule viewings</li>
                                    <li>Leave reviews after staying</li>
                                </ol>
                                <h6>Tips:</h6>
                                <ul>
                                    <li>Use filters to find properties in your preferred area</li>
                                    <li>Read reviews from other students</li>
                                    <li>Ask questions before committing</li>
                                    <li>Check the property status (approved/pending)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="bi bi-house me-2"></i>Landlord Guide</h5>
                            </div>
                            <div class="card-body">
                                <h6>Getting Started:</h6>
                                <ol>
                                    <li>Register as a landlord</li>
                                    <li>Complete your profile</li>
                                    <li>Add your first property</li>
                                    <li>Upload quality photos</li>
                                    <li>Respond to student inquiries</li>
                                    <li>Manage your listings</li>
                                </ol>
                                <h6>Tips:</h6>
                                <ul>
                                    <li>Provide detailed descriptions</li>
                                    <li>Upload clear, well-lit photos</li>
                                    <li>Respond quickly to messages</li>
                                    <li>Keep your listings updated</li>
                                    <li>Set competitive prices</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Support Section -->
            <div id="contact" class="mb-5">
                <h2 class="mb-4">📞 Contact Support</h2>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Get in Touch</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <i class="bi bi-envelope-fill text-primary me-2"></i>
                                    <strong>Email:</strong> support@hafh.com
                                </div>
                                <div class="mb-3">
                                    <i class="bi bi-telephone-fill text-success me-2"></i>
                                    <strong>Phone:</strong> +233 123 456 789
                                </div>
                                <div class="mb-3">
                                    <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                    <strong>Address:</strong> University Avenue, Accra, Ghana
                                </div>
                                <div class="mb-3">
                                    <i class="bi bi-clock-fill text-warning me-2"></i>
                                    <strong>Hours:</strong> Monday - Friday, 8:00 AM - 6:00 PM GMT
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Send us a Message</h5>
                            </div>
                            <div class="card-body">
                                <form action="contact_support.php" method="POST">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Your Name</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="subject" class="form-label">Subject</label>
                                        <select class="form-select" id="subject" name="subject" required>
                                            <option value="">Select a topic</option>
                                            <option value="Account Issues">Account Issues</option>
                                            <option value="Property Listing">Property Listing</option>
                                            <option value="Payment Problems">Payment Problems</option>
                                            <option value="Technical Support">Technical Support</option>
                                            <option value="General Inquiry">General Inquiry</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send me-2"></i>Send Message
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="alert alert-warning">
                <h5><i class="bi bi-exclamation-triangle me-2"></i>Emergency Contact</h5>
                <p class="mb-1">For urgent issues or safety concerns, please contact us immediately:</p>
                <p class="mb-0"><strong>Emergency Hotline:</strong> +233 123 456 789 (24/7)</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 