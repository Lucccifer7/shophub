<?php
// search.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';

$q = trim($_GET['q'] ?? '');
$results = [];
$count   = 0;

if (!empty($q)) {
    $safe = mysqli_real_escape_string($conn, $q);
    $res  = mysqli_query($conn,
        "SELECT p.*, c.name AS category_name, u.name AS seller_name
         FROM products p
         JOIN categories c ON p.category_id=c.id
         JOIN users u ON p.seller_id=u.id
         WHERE p.is_active=1
           AND (p.name LIKE '%$safe%' OR p.description LIKE '%$safe%' OR c.name LIKE '%$safe%')
         ORDER BY p.created_at DESC");
    while ($row = mysqli_fetch_assoc($res)) $results[] = $row;
    $count = count($results);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $q ? htmlspecialchars($q).' — Search' : 'Search' ?> — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/navbar.php'; ?>

<div class="container py-5">
    <!-- Big search bar -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-7">
            <form action="search.php" method="GET">
                <div class="input-group input-group-lg shadow-sm">
                    <input type="search" name="q" class="form-control border-0"
                           value="<?= htmlspecialchars($q) ?>" placeholder="Search for products, categories...">
                    <button class="btn btn-primary px-4" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($q)): ?>
        <div class="text-center py-4">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">Enter something to search</h5>
        </div>
    <?php elseif ($count === 0): ?>
        <div class="text-center py-4">
            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No results found for "<strong><?= htmlspecialchars($q) ?></strong>"</h5>
            <p class="text-muted">Try different keywords or browse all products.</p>
            <a href="products.php" class="btn btn-primary mt-2">Browse All Products</a>
        </div>
    <?php else: ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">
                <?= $count ?> result<?= $count > 1 ? 's' : '' ?> for "<span class="text-primary"><?= htmlspecialchars($q) ?></span>"
            </h5>
            <a href="products.php" class="btn btn-outline-secondary btn-sm">Browse All</a>
        </div>
        <div class="row g-4">
            <?php foreach ($results as $p): ?>
            <div class="col-6 col-md-3">
                <div class="card product-card h-100 shadow-sm">
                    <div class="overflow-hidden">
                        <img src="assets/uploads/<?= htmlspecialchars($p['image']) ?>"
                             class="card-img-top product-img" alt="<?= htmlspecialchars($p['name']) ?>">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-light text-primary border mb-1" style="width:fit-content;font-size:11px">
                            <?= htmlspecialchars($p['category_name']) ?>
                        </span>
                        <h6 class="card-title"><?= htmlspecialchars($p['name']) ?></h6>
                        <small class="text-muted mb-2">By <?= htmlspecialchars($p['seller_name']) ?></small>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">₹<?= number_format($p['price'],2) ?></span>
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
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
