<?php 
include 'includes/config.php'; 
include 'includes/middleware.php';
include 'includes/header.php'; 
?>

<!-- HERO SECTION -->
<div class="p-5 mb-4 bg-light rounded-3">
    <div class="container-fluid py-5 text-center">
        <h1 class="display-5 fw-bold">🏡 Home Away From Home</h1>
        <p class="fs-4">Your trusted platform for safe, affordable off-campus housing.</p>
        <a href="register.php" class="btn btn-primary btn-lg">Get Started</a>
    </div>
</div>

<!-- SEARCH FORM -->
<?php if (isLoggedIn()): ?>
<form method="GET" action="search.php" class="row g-3 mb-5">
    <div class="col-md-4">
        <input type="text" name="location" class="form-control" placeholder="Search by location">
    </div>
    <div class="col-md-3">
        <select name="room_type" class="form-select">
            <option value="">Room Type</option>
            <option value="Single">Single</option>
            <option value="Shared">Shared</option>
            <option value="Studio">Studio</option>
        </select>
    </div>
    <div class="col-md-3">
        <input type="number" name="max_price" class="form-control" placeholder="Max Price (GHS)">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Search</button>
    </div>
</form>
<?php else: ?>
    <div class="row g-3 mb-5">
        <div class="col-md-12">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <h5 class="card-title">🔍 Search Properties</h5>
                    <p class="card-text">Please login or register to search for available properties.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="login.php" class="btn btn-primary">Login</a>
                        <a href="register.php" class="btn btn-outline-primary">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- FEATURES -->
<section class="mb-5">
    <h2 class="text-center mb-4">Why Choose Us?</h2>
    <div class="row text-center">
        <div class="col-md-3">
            <div class="card p-3">
                <h4>Verified Listings</h4>
                <p>Every property is screened to ensure safety and quality.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h4>Easy Messaging</h4>
                <p>Chat with landlords directly from your dashboard.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h4>Affordable Options</h4>
                <p>Choose from a wide range of pricing to suit your budget.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h4>Student Reviews</h4>
                <p>See honest reviews from past tenants before renting.</p>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="mb-5 bg-light p-4 rounded" id="about">
    <h2 class="text-center">About Us</h2>
    <p class="text-center">
        Home Away From Home is a platform created to bridge the gap between students and safe, verified housing near campus.
        We believe in transparency, comfort, and accessibility. Whether you're a student looking for peace of mind or a landlord
        hoping to find the right tenant — we’ve got you covered.
    </p>
</section>

<!-- LATEST LISTINGS -->
<h2 class="mb-4">Latest Listings</h2>
<div class="row">
<?php
$stmt = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC LIMIT 3");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="Property Image" height="200">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                <p class="card-text"><?= htmlspecialchars($row['location']) ?> | GHS <?= $row['price'] ?></p>
                <a href="listings/property_detail.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">View Details</a>
            </div>
        </div>
    </div>
<?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
