<?php
session_start();
include 'includes/config.php';
include 'includes/middleware.php';

// Only allow admins to access this test page
requireAdmin();

$message = '';
$error = '';

// Test functions
function testVerificationSystem() {
    global $pdo;
    $results = [];
    
    // Test 1: Check if landlord_verifications table exists
    try {
        $stmt = $pdo->query("DESCRIBE landlord_verifications");
        $results['table_exists'] = true;
    } catch (PDOException $e) {
        $results['table_exists'] = false;
        $results['table_error'] = $e->getMessage();
    }
    
    // Test 2: Check if users table has status column
    try {
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $results['status_column_exists'] = in_array('status', $columns);
    } catch (PDOException $e) {
        $results['status_column_exists'] = false;
        $results['status_error'] = $e->getMessage();
    }
    
    // Test 3: Count pending verifications
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM landlord_verifications WHERE verification_status = 'pending'");
        $stmt->execute();
        $results['pending_verifications'] = $stmt->fetchColumn();
    } catch (PDOException $e) {
        $results['pending_verifications'] = 'Error: ' . $e->getMessage();
    }
    
    // Test 4: Count landlords with pending verification status
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'landlord' AND status = 'pending_verification'");
        $stmt->execute();
        $results['pending_landlords'] = $stmt->fetchColumn();
    } catch (PDOException $e) {
        $results['pending_landlords'] = 'Error: ' . $e->getMessage();
    }
    
    // Test 5: Count active landlords
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'landlord' AND status = 'active'");
        $stmt->execute();
        $results['active_landlords'] = $stmt->fetchColumn();
    } catch (PDOException $e) {
        $results['active_landlords'] = 'Error: ' . $e->getMessage();
    }
    
    return $results;
}

if (isset($_GET['test'])) {
    $test_results = testVerificationSystem();
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">
                        <i class="bi bi-gear"></i> Verification System Test
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">This page tests the landlord verification system to ensure it's working correctly.</p>
                    
                    <a href="?test=1" class="btn btn-primary mb-4">Run Verification System Test</a>
                    
                    <?php if (isset($test_results)): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Test</th>
                                        <th>Result</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Landlord Verifications Table</td>
                                        <td><?= $test_results['table_exists'] ? 'Exists' : 'Missing' ?></td>
                                        <td>
                                            <?php if ($test_results['table_exists']): ?>
                                                <span class="badge bg-success">✓ PASS</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">✗ FAIL</span>
                                                <small class="text-muted d-block"><?= $test_results['table_error'] ?? '' ?></small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Users Status Column</td>
                                        <td><?= $test_results['status_column_exists'] ? 'Exists' : 'Missing' ?></td>
                                        <td>
                                            <?php if ($test_results['status_column_exists']): ?>
                                                <span class="badge bg-success">✓ PASS</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">✗ FAIL</span>
                                                <small class="text-muted d-block"><?= $test_results['status_error'] ?? '' ?></small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Pending Verifications</td>
                                        <td><?= $test_results['pending_verifications'] ?></td>
                                        <td><span class="badge bg-info">INFO</span></td>
                                    </tr>
                                    <tr>
                                        <td>Landlords Pending Verification</td>
                                        <td><?= $test_results['pending_landlords'] ?></td>
                                        <td><span class="badge bg-info">INFO</span></td>
                                    </tr>
                                    <tr>
                                        <td>Active Landlords</td>
                                        <td><?= $test_results['active_landlords'] ?></td>
                                        <td><span class="badge bg-info">INFO</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            <h5>System Status Summary:</h5>
                            <?php if ($test_results['table_exists'] && $test_results['status_column_exists']): ?>
                                <div class="alert alert-success">
                                    <i class="bi bi-check-circle me-2"></i>
                                    <strong>Verification system is properly configured!</strong>
                                    <ul class="mb-0 mt-2">
                                        <li>Database tables are set up correctly</li>
                                        <li>User status tracking is enabled</li>
                                        <li>Ready to process landlord verifications</li>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Verification system has configuration issues!</strong>
                                    <ul class="mb-0 mt-2">
                                        <?php if (!$test_results['table_exists']): ?>
                                            <li>Landlord verifications table is missing</li>
                                        <?php endif; ?>
                                        <?php if (!$test_results['status_column_exists']): ?>
                                            <li>Users table is missing status column</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-4">
                        <h5>Quick Links:</h5>
                        <div class="d-flex gap-2">
                            <a href="dashboard/manage_verifications.php" class="btn btn-outline-primary">Manage Verifications</a>
                            <a href="dashboard/admin_dashboard.php" class="btn btn-outline-secondary">Admin Dashboard</a>
                            <a href="index.php" class="btn btn-outline-info">Home Page</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
