<?php
// seller/orders.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotSeller();

$sid    = $_SESSION['user_id'];
$orders = mysqli_query($conn,
    "SELECT DISTINCT o.*, u.name AS customer_name
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     JOIN users u ON o.customer_id = u.id
     WHERE p.seller_id = $sid
     ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders — Seller</title>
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
        <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i>My Products</a>
        <a class="nav-link" href="add_product.php"><i class="fas fa-plus-circle me-2"></i>Add Product</a>
        <a class="nav-link active" href="orders.php"><i class="fas fa-shopping-bag me-2"></i>My Orders</a>
        <a class="nav-link" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </nav>
</div>
<div class="seller-main">
    <div class="topbar"><h5 class="mb-0 fw-bold">Orders for My Products</h5></div>
    <div class="p-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>#Order</th><th>Customer</th><th>Items</th><th>Amount</th><th>Payment</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($orders) === 0): ?>
                            <tr><td colspan="7" class="text-center py-4 text-muted">No orders received yet.</td></tr>
                        <?php endif; ?>
                        <?php while ($o = mysqli_fetch_assoc($orders)):
                            // Get items for this seller in this order
                            $items = mysqli_query($conn,
                                "SELECT oi.quantity, p.name FROM order_items oi
                                 JOIN products p ON oi.product_id=p.id
                                 WHERE oi.order_id={$o['id']} AND p.seller_id=$sid");
                        ?>
                        <tr>
                            <td><strong>#<?= $o['id'] ?></strong></td>
                            <td><?= htmlspecialchars($o['customer_name']) ?></td>
                            <td>
                                <?php while ($item = mysqli_fetch_assoc($items)): ?>
                                    <div class="small"><?= htmlspecialchars($item['name']) ?> <span class="text-muted">×<?= $item['quantity'] ?></span></div>
                                <?php endwhile; ?>
                            </td>
                            <td class="fw-bold text-primary">₹<?= number_format($o['total_amount'],2) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $o['payment_method'] ?></span></td>
                            <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                            <td><span class="badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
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
