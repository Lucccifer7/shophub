<?php
// index.php — Marketplace Homepage
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';

// Fetch featured products (latest 8)
$products_query = "
    SELECT p.*, c.name AS category_name, u.name AS seller_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    JOIN users u ON p.seller_id = u.id
    WHERE p.is_active = 1
    ORDER BY p.created_at DESC
    LIMIT 8
";
$products_result = mysqli_query($conn, $products_query);

// Fetch all categories
$cat_query = "SELECT * FROM categories";
$cat_result = mysqli_query($conn, $cat_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopHub — Multi-Vendor Marketplace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ── NAVBAR ── -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
            <i class="fas fa-store me-2"></i>ShopHub
        </a>

        <!-- Search Bar -->
        <form class="d-flex mx-auto w-50" action="search.php" method="GET">
            <input class="form-control me-2" type="search" name="q" placeholder="Search products...">
            <button class="btn btn-light" type="submit"><i class="fas fa-search"></i></button>
        </form>

        <div class="d-flex align-items-center gap-3">
            <?php if (isLoggedIn()): ?>
                <!-- Cart Icon -->
                <a href="cart.php" class="text-white position-relative">
                    <i class="fas fa-shopping-cart fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">0</span>
                </a>
                <!-- User Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['user_name']) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if (isAdmin()): ?>
                            <li><a class="dropdown-item" href="admin/dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Admin Panel</a></li>
                        <?php elseif (isSeller()): ?>
                            <li><a class="dropdown-item" href="seller/dashboard.php"><i class="fas fa-store me-2"></i>Seller Dashboard</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="customer/orders.php"><i class="fas fa-box me-2"></i>My Orders</a></li>
                            <li><a class="dropdown-item" href="customer/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="auth/login.php" class="btn btn-outline-light">Login</a>
                <a href="auth/register.php" class="btn btn-light">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- ── HERO SECTION ── -->
<section class="hero-section text-white text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Shop from Multiple Sellers</h1>
        <p class="lead mb-4">Discover thousands of products from verified sellers across India</p>
        <a href="products.php" class="btn btn-light btn-lg px-5 me-3">
            <i class="fas fa-shopping-bag me-2"></i>Shop Now
        </a>
        <a href="auth/register.php?role=seller" class="btn btn-outline-light btn-lg px-5">
            <i class="fas fa-store me-2"></i>Become a Seller
        </a>
    </div>
</section>

<!-- ── CATEGORIES ── -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Shop by Category</h2>
        <div class="row g-3 justify-content-center">
            <?php while ($cat = mysqli_fetch_assoc($cat_result)): ?>
            <div class="col-6 col-md-2">
                <a href="products.php?category=<?= $cat['slug'] ?>" class="text-decoration-none">
                    <div class="card text-center category-card h-100 p-3">
                        <i class="fas fa-<?= htmlspecialchars($cat['icon']) ?> fa-2x mb-2 text-primary"></i>
                        <p class="mb-0 fw-semibold text-dark"><?= htmlspecialchars($cat['name']) ?></p>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- ── FEATURED PRODUCTS ── -->
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">Featured Products</h2>
        <div class="row g-4">
            <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
            <div class="col-6 col-md-3">
                <div class="card product-card h-100 shadow-sm">
                    <img src="assets/uploads/<?= htmlspecialchars($product['image']) ?>"
                         class="card-img-top product-img" alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="card-body d-flex flex-column">
                        <p class="text-muted small mb-1"><?= htmlspecialchars($product['category_name']) ?></p>
                        <h6 class="card-title"><?= htmlspecialchars($product['name']) ?></h6>
                        <p class="text-muted small">By <?= htmlspecialchars($product['seller_name']) ?></p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary fs-5">₹<?= number_format($product['price'], 2) ?></span>
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-primary">View</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-4">
            <a href="products.php" class="btn btn-outline-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- ── FEATURES BANNER ── -->
<section class="py-4 bg-primary text-white">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <i class="fas fa-truck fa-2x mb-2"></i>
                <p class="mb-0 fw-semibold">Free Delivery</p>
                <small>On orders above ₹500</small>
            </div>
            <div class="col-6 col-md-3">
                <i class="fas fa-shield-alt fa-2x mb-2"></i>
                <p class="mb-0 fw-semibold">Secure Payment</p>
                <small>100% safe transactions</small>
            </div>
            <div class="col-6 col-md-3">
                <i class="fas fa-undo fa-2x mb-2"></i>
                <p class="mb-0 fw-semibold">Easy Returns</p>
                <small>7-day return policy</small>
            </div>
            <div class="col-6 col-md-3">
                <i class="fas fa-headset fa-2x mb-2"></i>
                <p class="mb-0 fw-semibold">24/7 Support</p>
                <small>Always here to help</small>
            </div>
        </div>
    </div>
</section>

<!-- ── FOOTER ── -->
<footer class="bg-dark text-white py-5 mt-0">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold"><i class="fas fa-store me-2"></i>ShopHub</h5>
                <p class="text-muted">Your trusted multi-vendor marketplace. Buy from verified sellers across India.</p>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold">Quick Links</h6>
                <ul class="list-unstyled text-muted">
                    <li><a href="index.php" class="text-muted text-decoration-none">Home</a></li>
                    <li><a href="products.php" class="text-muted text-decoration-none">Products</a></li>
                    <li><a href="auth/login.php" class="text-muted text-decoration-none">Login</a></li>
                    <li><a href="auth/register.php" class="text-muted text-decoration-none">Register</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold">For Sellers</h6>
                <ul class="list-unstyled text-muted">
                    <li><a href="auth/register.php?role=seller" class="text-muted text-decoration-none">Become a Seller</a></li>
                    <li><a href="seller/dashboard.php" class="text-muted text-decoration-none">Seller Dashboard</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold">Contact</h6>
                <p class="text-muted mb-1"><i class="fas fa-envelope me-2"></i>support@shophub.com</p>
                <p class="text-muted mb-1"><i class="fas fa-phone me-2"></i>+91 98765 43210</p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center text-muted mb-0">&copy; <?= date('Y') ?> ShopHub. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
