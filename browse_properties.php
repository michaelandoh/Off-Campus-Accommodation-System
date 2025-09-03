<?php
session_start();
include 'includes/config.php';
include 'includes/middleware.php';

// Require login for browse functionality
requireSearchAccess();

include 'includes/header.php';

// Set page title for breadcrumb
$page_title = 'Browse Properties';

// Include dashboard header
include 'includes/dashboard_header.php';

// Get search parameters (same as search.php)
$search = $_GET['search'] ?? '';
$location = $_GET['location'] ?? '';
$price_min = $_GET['price_min'] ?? '';
$price_max = $_GET['price_max'] ?? '';
$room_type = $_GET['room_type'] ?? '';
$amenities = $_GET['amenities'] ?? '';
$sort_by = $_GET['sort_by'] ?? 'created_at';
$sort_order = $_GET['sort_order'] ?? 'DESC';

// Build the query (same as search.php)
$where_conditions = ["p.status = 'approved'"];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(p.title LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($location)) {
    $where_conditions[] = "p.location LIKE ?";
    $params[] = "%$location%";
}

if (!empty($price_min)) {
    $where_conditions[] = "p.price >= ?";
    $params[] = $price_min;
}

if (!empty($price_max)) {
    $where_conditions[] = "p.price <= ?";
    $params[] = $price_max;
}

if (!empty($room_type)) {
    $where_conditions[] = "p.room_type = ?";
    $params[] = $room_type;
}

if (!empty($amenities)) {
    $where_conditions[] = "p.amenities LIKE ?";
    $params[] = "%$amenities%";
}

$where_clause = implode(" AND ", $where_conditions);

// Get total count for pagination
$count_stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM properties p 
    JOIN users u ON p.landlord_id = u.id 
    WHERE $where_clause
");
$count_stmt->execute($params);
$total_properties = $count_stmt->fetchColumn();

// Pagination
$per_page = 12;
$page = max(1, $_GET['page'] ?? 1);
$offset = ($page - 1) * $per_page;
$total_pages = ceil($total_properties / $per_page);

// Get properties (same as search.php)
$stmt = $pdo->prepare("
    SELECT p.*, u.name AS landlord_name, u.email AS landlord_email,
           (SELECT AVG(rating) FROM reviews r WHERE r.property_id = p.id AND r.status = 'approved') as avg_rating,
           (SELECT COUNT(*) FROM reviews r WHERE r.property_id = p.id AND r.status = 'approved') as review_count
    FROM properties p 
    JOIN users u ON p.landlord_id = u.id 
    WHERE $where_clause
    ORDER BY p.$sort_by $sort_order
    LIMIT $per_page OFFSET $offset
");
$stmt->execute(array_merge($params, [$per_page, $offset]));
$properties = $stmt->fetchAll();

// Get unique locations for filter dropdown (same as search.php)
$locations_stmt = $pdo->query("SELECT DISTINCT location FROM properties WHERE status = 'approved' AND location IS NOT NULL AND location != '' ORDER BY location");
$locations = $locations_stmt->fetchAll(PDO::FETCH_COLUMN);

// Get room types for filter dropdown (same as search.php)
$room_types = ['Single', 'Shared', 'Studio', 'Apartment'];
?>

<div class="container-fluid">
    <!-- Search Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">
                        <i class="bi bi-search"></i> Find Your Perfect Home
                    </h3>
                    <p class="text-muted mb-0">Search through verified student accommodations</p>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="<?= htmlspecialchars($search) ?>" placeholder="Search properties...">
                        </div>
                        <div class="col-md-3">
                            <label for="location" class="form-label">Location</label>
                            <select class="form-control" id="location" name="location">
                                <option value="">All Locations</option>
                                <?php foreach ($locations as $loc): ?>
                                    <option value="<?= htmlspecialchars($loc) ?>" 
                                            <?= $location === $loc ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($loc) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="price_min" class="form-label">Min Price</label>
                            <input type="number" class="form-control" id="price_min" name="price_min" 
                                   value="<?= htmlspecialchars($price_min) ?>" placeholder="Min">
                        </div>
                        <div class="col-md-2">
                            <label for="price_max" class="form-label">Max Price</label>
                            <input type="number" class="form-control" id="price_max" name="price_max" 
                                   value="<?= htmlspecialchars($price_max) ?>" placeholder="Max">
                        </div>
                        <div class="col-md-2">
                            <label for="room_type" class="form-label">Room Type</label>
                            <select class="form-control" id="room_type" name="room_type">
                                <option value="">All Types</option>
                                <?php foreach ($room_types as $type): ?>
                                    <option value="<?= $type ?>" <?= $room_type === $type ? 'selected' : '' ?>>
                                        <?= $type ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="amenities" class="form-label">Amenities</label>
                            <input type="text" class="form-control" id="amenities" name="amenities" 
                                   value="<?= htmlspecialchars($amenities) ?>" placeholder="WiFi, Kitchen, etc.">
                        </div>
                        <div class="col-md-2">
                            <label for="sort_by" class="form-label">Sort By</label>
                            <select class="form-control" id="sort_by" name="sort_by">
                                <option value="created_at" <?= $sort_by === 'created_at' ? 'selected' : '' ?>>Newest</option>
                                <option value="price" <?= $sort_by === 'price' ? 'selected' : '' ?>>Price</option>
                                <option value="title" <?= $sort_by === 'title' ? 'selected' : '' ?>>Name</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label for="sort_order" class="form-label">Order</label>
                            <select class="form-control" id="sort_order" name="sort_order">
                                <option value="DESC" <?= $sort_order === 'DESC' ? 'selected' : '' ?>>↓</option>
                                <option value="ASC" <?= $sort_order === 'ASC' ? 'selected' : '' ?>>↑</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="browse_properties.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Clear Filters
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Summary -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h5>
                    <?= $total_properties ?> property<?= $total_properties !== 1 ? 'ies' : '' ?> found
                    <?php if (!empty($search) || !empty($location) || !empty($price_min) || !empty($price_max) || !empty($room_type) || !empty($amenities)): ?>
                        <small class="text-muted">(filtered results)</small>
                    <?php endif; ?>
                </h5>
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Search results pagination">
                        <ul class="pagination pagination-sm mb-0">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Properties Grid -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">
                        <i class="bi bi-house"></i> Available Properties
                    </h3>
                    <p class="text-muted mb-0">Discover your perfect accommodation from our verified listings</p>
                </div>
                <div class="card-body">
                    <?php if (empty($properties)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-house" style="font-size: 3rem; color: #ccc;"></i>
                            <h4 class="mt-3 text-muted">No properties found</h4>
                            <p class="text-muted">Try adjusting your search criteria or browse all properties.</p>
                            <a href="browse_properties.php" class="btn btn-primary">View All Properties</a>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($properties as $property): ?>
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card h-100 property-card">
                                        <?php if (!empty($property['image'])): ?>
                                            <img src="/nan_ana/uploads/<?= htmlspecialchars($property['image']) ?>" 
                                                 class="card-img-top" alt="Property Image" style="height: 200px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                                 style="height: 200px;">
                                                <i class="bi bi-house" style="font-size: 3rem; color: #ccc;"></i>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="card-title mb-0"><?= htmlspecialchars($property['title']) ?></h6>
                                                <span class="badge bg-<?= $property['room_type'] === 'Single' ? 'success' : 
                                                                      ($property['room_type'] === 'Shared' ? 'warning' : 
                                                                       ($property['room_type'] === 'Studio' ? 'info' : 'primary')) ?>">
                                                    <?= htmlspecialchars($property['room_type']) ?>
                                                </span>
                                            </div>
                                            
                                            <p class="text-muted small mb-2">
                                                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($property['location']) ?>
                                            </p>
                                            
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="h5 text-primary mb-0">GHS <?= number_format($property['price'], 2) ?></span>
                                                <small class="text-muted">per year</small>
                                            </div>
                                            <?php if ($property['avg_rating']): ?>
                                                <div class="text-warning">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="bi bi-star<?= $i <= $property['avg_rating'] ? '-fill' : '' ?>"></i>
                                                    <?php endfor; ?>
                                                    <small class="text-muted">(<?= $property['review_count'] ?>)</small>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <p class="card-text small text-muted">
                                                <?= htmlspecialchars(substr($property['description'], 0, 100)) ?>...
                                            </p>
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="bi bi-person"></i> <?= htmlspecialchars($property['landlord_name']) ?>
                                                </small>
                                                <a href="listings/property_detail.php?id=<?= $property['id'] ?>" 
                                                   class="btn btn-primary btn-sm">
                                                    <i class="bi bi-eye"></i> View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                            <div class="row mt-4">
                                <div class="col-12">
                                    <nav aria-label="Search results pagination">
                                        <ul class="pagination justify-content-center">
                                            <?php if ($page > 1): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                                                        <i class="bi bi-chevron-left"></i> Previous
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                                                        <?= $i ?>
                                                    </a>
                                                </li>
                                            <?php endfor; ?>
                                            
                                            <?php if ($page < $total_pages): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                                                        Next <i class="bi bi-chevron-right"></i>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.property-card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.property-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.property-card .card-img-top {
    transition: transform 0.2s;
}

.property-card:hover .card-img-top {
    transform: scale(1.05);
}
</style>

<?php include 'includes/footer.php'; ?>
