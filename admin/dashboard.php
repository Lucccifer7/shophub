<?php
// admin/dashboard.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotAdmin();

// Stats
$total_users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='customer'"))['c'];
$total_sellers  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='seller'"))['c'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM products"))['c'];
$total_orders   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders"))['c'];
$total_revenue  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) AS s FROM orders WHERE status='delivered'"))['s'] ?? 0;

// Recent orders
$recent_orders = mysqli_query($conn,
    "SELECT o.*, u.name AS customer_name FROM orders o
     JOIN users u ON o.customer_id = u.id
     ORDER BY o.created_at DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-sidebar { background:#1e293b; min-height:100vh; width:240px; position:fixed; top:0; left:0; z-index:100; }
        .admin-sidebar .nav-link { color:#94a3b8; padding:.6rem 1.2rem; border-radius:8px; margin:2px 8px; }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { background:#334155; color:#fff; }
        .admin-sidebar .nav-link i { width:20px; }
        .admin-main { margin-left:240px; min-height:100vh; background:#f1f5f9; }
        .topbar { background:#fff; padding:.8rem 1.5rem; border-bottom:1px solid #e2e8f0; }
    </style>
</head>
<body>

<!-- ── Sidebar ── -->
<div class="admin-sidebar d-flex flex-column py-3">
    <div class="text-white fw-bold fs-5 px-4 py-2 mb-3">
        <i class="fas fa-store me-2"></i>ShopHub
        <div class="text-muted" style="font-size:11px;font-weight:400">Admin Panel</div>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
        <a class="nav-link" href="users.php"><i class="fas fa-users me-2"></i>Users</a>
        <a class="nav-link" href="sellers.php"><i class="fas fa-store me-2"></i>Sellers</a>
        <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i>Products</a>
        <a class="nav-link" href="orders.php"><i class="fas fa-shopping-bag me-2"></i>Orders</a>
        <a class="nav-link" href="categories.php"><i class="fas fa-tags me-2"></i>Categories</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </nav>
</div>

<!-- ── Main Content ── -->
<div class="admin-main">
    <div class="topbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Dashboard</h5>
        <span class="text-muted small">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
    </div>

    <div class="p-4">
        <!-- Stat Cards -->
        <div class="row g-4 mb-4">
            <div class="col-6 col-md-3">
                <div class="card stat-card" style="background:linear-gradient(135deg,#6366f1,#4f46e5)">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="opacity-75 small">Total Customers</div>
                            <div class="fs-2 fw-bold"><?= $total_users ?></div>
                        </div>
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card" style="background:linear-gradient(135deg,#10b981,#059669)">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="opacity-75 small">Total Sellers</div>
                            <div class="fs-2 fw-bold"><?= $total_sellers ?></div>
                        </div>
                        <i class="fas fa-store fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="opacity-75 small">Total Products</div>
                            <div class="fs-2 fw-bold"><?= $total_products ?></div>
                        </div>
                        <i class="fas fa-box fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card" style="background:linear-gradient(135deg,#ef4444,#dc2626)">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="opacity-75 small">Revenue</div>
                            <div class="fs-4 fw-bold">₹<?= number_format($total_revenue) ?></div>
                        </div>
                        <i class="fas fa-rupee-sign fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between">
                <h6 class="fw-bold mb-0">Recent Orders</h6>
                <a href="orders.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body px-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th><th>Customer</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($o = mysqli_fetch_assoc($recent_orders)): ?>
                            <tr>
                                <td><strong>#<?= $o['id'] ?></strong></td>
                                <td><?= htmlspecialchars($o['customer_name']) ?></td>
                                <td>₹<?= number_format($o['total_amount'], 2) ?></td>
                                <td>
                                    <span class="badge badge-<?= $o['status'] ?>">
                                        <?= ucfirst($o['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                                <td>
                                    <a href="order_detail.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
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
