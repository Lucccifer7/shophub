<?php
// seller/products.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotSeller();

$sid      = $_SESSION['user_id'];
$products = mysqli_query($conn,
    "SELECT p.*, c.name AS cat FROM products p
     JOIN categories c ON p.category_id=c.id
     WHERE p.seller_id=$sid ORDER BY p.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Products — Seller</title>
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
        <a class="nav-link" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
        <a class="nav-link active" href="products.php"><i class="fas fa-box me-2"></i>My Products</a>
        <a class="nav-link" href="add_product.php"><i class="fas fa-plus-circle me-2"></i>Add Product</a>
        <a class="nav-link" href="orders.php"><i class="fas fa-shopping-bag me-2"></i>My Orders</a>
        <a class="nav-link" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </nav>
</div>
<div class="seller-main">
    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">My Products</h5>
        <a href="add_product.php" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Product</a>
    </div>
    <div class="p-4">
        <?php if (!empty($_GET['deleted'])): ?>
            <div class="alert alert-success alert-dismissible">Product deleted successfully! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Image</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($products) === 0): ?>
                            <tr><td colspan="7" class="text-center py-4 text-muted">No products yet. <a href="add_product.php">Add your first product</a></td></tr>
                        <?php endif; ?>
                        <?php while ($p = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td>
                                <img src="../assets/uploads/<?= htmlspecialchars($p['image']) ?>"
                                     style="width:55px;height:55px;object-fit:cover;border-radius:8px" alt="">
                            </td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars(substr($p['description'],0,40)) ?>...</small>
                            </td>
                            <td><span class="badge bg-light text-primary border"><?= htmlspecialchars($p['cat']) ?></span></td>
                            <td class="fw-bold text-primary">₹<?= number_format($p['price'],2) ?></td>
                            <td>
                                <span class="badge <?= $p['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $p['stock'] > 0 ? $p['stock'].' left' : 'Out of stock' ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= $p['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $p['is_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="../product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank" title="Preview">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete"
                                       onclick="return confirm('Delete this product permanently?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
