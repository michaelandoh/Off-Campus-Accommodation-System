<?php
session_start();
include '../includes/config.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

$student_id  = $_SESSION['user_id'];
$property_id = $_GET['property_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating  = $_POST['rating'];
    $comment = $_POST['comment'];

    $stmt = $pdo->prepare("INSERT INTO reviews (student_id, property_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$student_id, $property_id, $rating, $comment]);

    echo "<div class='alert alert-success'>Review submitted.</div>";
}

include '../includes/header.php';

// Set page title for breadcrumb
$page_title = 'Add Review';

// Include dashboard header
include '../includes/dashboard_header.php';
?>

<h2>Submit Review</h2>
<form method="POST" class="row g-3">
    <div class="col-md-3">
        <label class="form-label">Rating (1 to 5)</label>
        <select name="rating" class="form-select" required>
            <option value="">Select</option>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="col-md-9">
        <label class="form-label">Comment</label>
        <textarea name="comment" class="form-control" required></textarea>
    </div>
    <div class="col-12">
        <button class="btn btn-primary" type="submit">Submit Review</button>
    </div>
</form>

<?php include '../includes/footer.php'; ?>
