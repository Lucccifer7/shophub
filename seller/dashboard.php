<?php
// seller/dashboard.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotSeller();

$sid = $_SESSION['user_id'];

$my_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM products WHERE seller_id=$sid"))['c'];
$my_orders   = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(DISTINCT o.id) AS c FROM orders o
     JOIN order_items oi ON o.id=oi.order_id
     JOIN products p ON oi.product_id=p.id
     WHERE p.seller_id=$sid"))['c'];
$my_revenue  = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(oi.price*oi.quantity) AS s FROM order_items oi
     JOIN products p ON oi.product_id=p.id
     JOIN orders o ON oi.order_id=o.id
     WHERE p.seller_id=$sid AND o.status='delivered'"))['s'] ?? 0;

$recent_products = mysqli_query($conn,
    "SELECT p.*, c.name AS cat FROM products p JOIN categories c ON p.category_id=c.id
     WHERE p.seller_id=$sid ORDER BY p.created_at DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .seller-sidebar{background:#0f172a;min-height:100vh;width:230px;position:fixed;top:0;left:0;z-index:100}
        .seller-sidebar .nav-link{color:#94a3b8;padding:.6rem 1.2rem;border-radius:8px;margin:2px 8px}
        .seller-sidebar .nav-link:hover,.seller-sidebar .nav-link.active{background:#1e293b;color:#fff}
        .seller-sidebar .nav-link i{width:20px}
        .seller-main{margin-left:230px;min-height:100vh;background:#f8fafc}
        .topbar{background:#fff;padding:.8rem 1.5rem;border-bottom:1px solid #e2e8f0}
    </style>
</head>
<body>
<div class="seller-sidebar d-flex flex-column py-3">
    <div class="text-white fw-bold fs-5 px-4 py-2 mb-3">
        <i class="fas fa-store me-2"></i>ShopHub
        <div class="text-muted" style="font-size:11px;font-weight:400">Seller Panel</div>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
        <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i>My Products</a>
        <a class="nav-link" href="add_product.php"><i class="fas fa-plus-circle me-2"></i>Add Product</a>
        <a class="nav-link" href="orders.php"><i class="fas fa-shopping-bag me-2"></i>My Orders</a>
        <a class="nav-link" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </nav>
</div>
<div class="seller-main">
    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">My Dashboard</h5>
        <a href="add_product.php" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Product</a>
    </div>
    <div class="p-4">
        <!-- Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stat-card" style="background:linear-gradient(135deg,#6366f1,#4f46e5)">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><div class="opacity-75 small">My Products</div><div class="fs-2 fw-bold"><?= $my_products ?></div></div>
                        <i class="fas fa-box fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card" style="background:linear-gradient(135deg,#10b981,#059669)">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><div class="opacity-75 small">Total Orders</div><div class="fs-2 fw-bold"><?= $my_orders ?></div></div>
                        <i class="fas fa-shopping-bag fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><div class="opacity-75 small">Revenue Earned</div><div class="fs-3 fw-bold">₹<?= number_format($my_revenue) ?></div></div>
                        <i class="fas fa-rupee-sign fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Products -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between">
                <h6 class="fw-bold mb-0">My Products</h6>
                <a href="products.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body px-4">
                <div class="row g-3">
                <?php while ($p = mysqli_fetch_assoc($recent_products)): ?>
                    <div class="col-md-4">
                        <div class="card border shadow-sm h-100">
                            <img src="../assets/uploads/<?= htmlspecialchars($p['image']) ?>"
                                 class="card-img-top" style="height:140px;object-fit:cover" alt="">
                            <div class="card-body p-3">
                                <span class="badge bg-light text-primary border border-primary-subtle mb-1" style="font-size:10px"><?= htmlspecialchars($p['cat']) ?></span>
                                <h6 class="card-title mb-1" style="font-size:14px"><?= htmlspecialchars($p['name']) ?></h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">₹<?= number_format($p['price'],2) ?></span>
                                    <span class="small text-muted">Stock: <?= $p['stock'] ?></span>
                                </div>
                                <div class="d-flex gap-1 mt-2">
                                    <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary flex-fill">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this product?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
