<?php
// products.php — All Products with Search & Filter
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';

$where = "WHERE p.is_active = 1";

// Search
if (!empty($_GET['q'])) {
    $q = mysqli_real_escape_string($conn, $_GET['q']);
    $where .= " AND (p.name LIKE '%$q%' OR p.description LIKE '%$q%')";
}

// Category filter
if (!empty($_GET['category'])) {
    $slug = mysqli_real_escape_string($conn, $_GET['category']);
    $where .= " AND c.slug = '$slug'";
}

// Price filter
if (!empty($_GET['min_price'])) {
    $min = (float)$_GET['min_price'];
    $where .= " AND p.price >= $min";
}
if (!empty($_GET['max_price'])) {
    $max = (float)$_GET['max_price'];
    $where .= " AND p.price <= $max";
}

// Sort
$sort = "p.created_at DESC";
if (!empty($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'price_asc':  $sort = "p.price ASC"; break;
        case 'price_desc': $sort = "p.price DESC"; break;
        case 'newest':     $sort = "p.created_at DESC"; break;
    }
}

$query = "SELECT p.*, c.name AS category_name, u.name AS seller_name
          FROM products p
          JOIN categories c ON p.category_id = c.id
          JOIN users u ON p.seller_id = u.id
          $where ORDER BY $sort";
$result = mysqli_query($conn, $query);

$cat_result = mysqli_query($conn, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row g-4">

        <!-- ── Sidebar Filters ── -->
        <div class="col-md-3">
            <div class="sidebar">
                <h5 class="fw-bold mb-3"><i class="fas fa-filter me-2 text-primary"></i>Filters</h5>
                <form method="GET" action="products.php">
                    <!-- Keep search query -->
                    <?php if (!empty($_GET['q'])): ?>
                        <input type="hidden" name="q" value="<?= htmlspecialchars($_GET['q']) ?>">
                    <?php endif; ?>

                    <!-- Categories -->
                    <h6 class="fw-semibold mt-3 mb-2">Category</h6>
                    <div class="list-group list-group-flush mb-3">
                        <a href="products.php" class="list-group-item list-group-item-action <?= empty($_GET['category']) ? 'active' : '' ?>">
                            All Categories
                        </a>
                        <?php while ($cat = mysqli_fetch_assoc($cat_result)): ?>
                        <a href="?category=<?= $cat['slug'] ?>"
                           class="list-group-item list-group-item-action <?= ($_GET['category'] ?? '') === $cat['slug'] ? 'active' : '' ?>">
                            <i class="fas fa-<?= $cat['icon'] ?> me-2"></i><?= htmlspecialchars($cat['name']) ?>
                        </a>
                        <?php endwhile; ?>
                    </div>

                    <!-- Price Range -->
                    <h6 class="fw-semibold mb-2">Price Range</h6>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <input type="number" name="min_price" class="form-control form-control-sm"
                                   placeholder="Min ₹" value="<?= $_GET['min_price'] ?? '' ?>">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_price" class="form-control form-control-sm"
                                   placeholder="Max ₹" value="<?= $_GET['max_price'] ?? '' ?>">
                        </div>
                    </div>

                    <!-- Sort -->
                    <h6 class="fw-semibold mb-2">Sort By</h6>
                    <select name="sort" class="form-select form-select-sm mb-3">
                        <option value="newest" <?= ($_GET['sort'] ?? '') === 'newest' ? 'selected' : '' ?>>Newest First</option>
                        <option value="price_asc" <?= ($_GET['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= ($_GET['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Apply Filters</button>
                        <a href="products.php" class="btn btn-outline-secondary btn-sm">Clear All</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- ── Products Grid ── -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">
                    <?= !empty($_GET['q']) ? 'Results for "'.htmlspecialchars($_GET['q']).'"' : 'All Products' ?>
                </h4>
                <span class="text-muted"><?= mysqli_num_rows($result) ?> products found</span>
            </div>

            <?php if (mysqli_num_rows($result) === 0): ?>
                <div class="text-center py-5">
                    <i class="fas fa-search fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No products found</h5>
                    <a href="products.php" class="btn btn-primary mt-2">View All Products</a>
                </div>
            <?php else: ?>
            <div class="row g-4">
                <?php while ($p = mysqli_fetch_assoc($result)): ?>
                <div class="col-6 col-md-4">
                    <div class="card product-card h-100 shadow-sm">
                        <div class="position-relative overflow-hidden">
                            <img src="assets/uploads/<?= htmlspecialchars($p['image']) ?>"
                                 class="card-img-top product-img" alt="<?= htmlspecialchars($p['name']) ?>">
                            <?php if ($p['stock'] == 0): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-primary border border-primary-subtle mb-1" style="width:fit-content">
                                <?= htmlspecialchars($p['category_name']) ?>
                            </span>
                            <h6 class="card-title"><?= htmlspecialchars($p['name']) ?></h6>
                            <small class="text-muted mb-2">By <?= htmlspecialchars($p['seller_name']) ?></small>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary fs-5">₹<?= number_format($p['price'], 2) ?></span>
                                <div class="d-flex gap-1">
                                    <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($p['stock'] > 0): ?>
                                    <button class="btn btn-sm btn-primary" onclick="addToCart(<?= $p['id'] ?>)">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
