<?php
session_start();
include 'includes/dev_config.php'; // Enable error display for debugging
include 'includes/config.php';
include 'includes/auth.php';
include 'includes/middleware.php';
include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">✅ Blank Pages Test</h3>
                </div>
                <div class="card-body">
                    <h4>Function Tests:</h4>
                    <ul class="list-group">
                        <li class="list-group-item">
                            <strong>isLoggedIn():</strong> 
                            <?php echo function_exists('isLoggedIn') ? '✅ Available' : '❌ Missing'; ?>
                        </li>
                        <li class="list-group-item">
                            <strong>logUserActivity():</strong> 
                            <?php echo function_exists('logUserActivity') ? '✅ Available' : '❌ Missing'; ?>
                        </li>
                        <li class="list-group-item">
                            <strong>requireVerifiedLandlord():</strong> 
                            <?php echo function_exists('requireVerifiedLandlord') ? '✅ Available' : '❌ Missing'; ?>
                        </li>
                        <li class="list-group-item">
                            <strong>requireSearchAccess():</strong> 
                            <?php echo function_exists('requireSearchAccess') ? '✅ Available' : '❌ Missing'; ?>
                        </li>
                    </ul>
                    
                    <h4 class="mt-4">Page Links Test:</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="dashboard/landlord_dashboard.php" class="btn btn-primary">Landlord Dashboard</a>
                        <a href="dashboard/student_dashboard.php" class="btn btn-success">Student Dashboard</a>
                        <a href="dashboard/admin_dashboard.php" class="btn btn-warning">Admin Dashboard</a>
                        <a href="dashboard/landlord_verification.php" class="btn btn-info">Landlord Verification</a>
                        <a href="listings/add_property.php" class="btn btn-secondary">Add Property</a>
                        <a href="feedback.php" class="btn btn-dark">Feedback</a>
                    </div>
                    
                    <div class="alert alert-info mt-4">
                        <strong>Note:</strong> Some pages may redirect to login if you're not authenticated or don't have the required role.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
