<?php
// admin/products.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotAdmin();

// Toggle active/inactive
if (!empty($_GET['toggle'])) {
    $pid = (int)$_GET['toggle'];
    mysqli_query($conn, "UPDATE products SET is_active = 1 - is_active WHERE id=$pid");
    header("Location: products.php"); exit();
}

// Delete product
if (!empty($_GET['delete'])) {
    $pid = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$pid");
    header("Location: products.php?deleted=1"); exit();
}

$products = mysqli_query($conn,
    "SELECT p.*, c.name AS cat, u.name AS seller_name
     FROM products p
     JOIN categories c ON p.category_id=c.id
     JOIN users u ON p.seller_id=u.id
     ORDER BY p.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products — Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-sidebar{background:#1e293b;min-height:100vh;width:240px;position:fixed;top:0;left:0;z-index:100}
        .admin-sidebar .nav-link{color:#94a3b8;padding:.6rem 1.2rem;border-radius:8px;margin:2px 8px}
        .admin-sidebar .nav-link:hover,.admin-sidebar .nav-link.active{background:#334155;color:#fff}
        .admin-sidebar .nav-link i{width:20px}
        .admin-main{margin-left:240px;min-height:100vh;background:#f1f5f9}
        .topbar{background:#fff;padding:.8rem 1.5rem;border-bottom:1px solid #e2e8f0}
    </style>
</head>
<body>
<div class="admin-sidebar d-flex flex-column py-3">
    <div class="text-white fw-bold fs-5 px-4 py-2 mb-3">
        <i class="fas fa-store me-2"></i>ShopHub
        <div class="text-muted" style="font-size:11px;font-weight:400">Admin Panel</div>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
        <a class="nav-link" href="users.php"><i class="fas fa-users me-2"></i>Users</a>
        <a class="nav-link" href="sellers.php"><i class="fas fa-store me-2"></i>Sellers</a>
        <a class="nav-link active" href="products.php"><i class="fas fa-box me-2"></i>Products</a>
        <a class="nav-link" href="orders.php"><i class="fas fa-shopping-bag me-2"></i>Orders</a>
        <a class="nav-link" href="categories.php"><i class="fas fa-tags me-2"></i>Categories</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </nav>
</div>
<div class="admin-main">
    <div class="topbar"><h5 class="mb-0 fw-bold">All Products</h5></div>
    <div class="p-4">
        <?php if (!empty($_GET['deleted'])): ?><div class="alert alert-success alert-dismissible">Product deleted! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Image</th><th>Product</th><th>Seller</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($p = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td><img src="../assets/uploads/<?= htmlspecialchars($p['image']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:8px"></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
                                <small class="text-muted"><?= date('d M Y', strtotime($p['created_at'])) ?></small>
                            </td>
                            <td><?= htmlspecialchars($p['seller_name']) ?></td>
                            <td><span class="badge bg-light text-primary border"><?= htmlspecialchars($p['cat']) ?></span></td>
                            <td class="fw-bold text-primary">₹<?= number_format($p['price'],2) ?></td>
                            <td><span class="badge <?= $p['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>"><?= $p['stock'] ?></span></td>
                            <td>
                                <span class="badge <?= $p['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $p['is_active'] ? 'Active' : 'Hidden' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="?toggle=<?= $p['id'] ?>" class="btn btn-sm <?= $p['is_active'] ? 'btn-outline-warning' : 'btn-outline-success' ?>" title="<?= $p['is_active'] ? 'Hide' : 'Show' ?>">
                                        <i class="fas fa-<?= $p['is_active'] ? 'eye-slash' : 'eye' ?>"></i>
                                    </a>
                                    <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger"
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
