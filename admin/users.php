<?php
// admin/users.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotAdmin();

// Toggle active status
if (!empty($_GET['toggle'])) {
    $uid = (int)$_GET['toggle'];
    mysqli_query($conn, "UPDATE users SET is_active = 1 - is_active WHERE id = $uid AND role != 'admin'");
    header("Location: users.php"); exit();
}

$users = mysqli_query($conn, "SELECT * FROM users WHERE role = 'customer' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users — Admin</title>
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
        <a class="nav-link active" href="users.php"><i class="fas fa-users me-2"></i>Users</a>
        <a class="nav-link" href="sellers.php"><i class="fas fa-store me-2"></i>Sellers</a>
        <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i>Products</a>
        <a class="nav-link" href="orders.php"><i class="fas fa-shopping-bag me-2"></i>Orders</a>
        <a class="nav-link" href="categories.php"><i class="fas fa-tags me-2"></i>Categories</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </nav>
</div>
<div class="admin-main">
    <div class="topbar"><h5 class="mb-0 fw-bold">Manage Customers</h5></div>
    <div class="p-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($u = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><i class="fas fa-user-circle me-2 text-primary"></i><?= htmlspecialchars($u['name']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
                                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                                <td>
                                    <span class="badge <?= $u['is_active'] ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $u['is_active'] ? 'Active' : 'Blocked' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?toggle=<?= $u['id'] ?>"
                                       class="btn btn-sm <?= $u['is_active'] ? 'btn-outline-danger' : 'btn-outline-success' ?>"
                                       onclick="return confirm('<?= $u['is_active'] ? 'Block' : 'Unblock' ?> this user?')">
                                        <i class="fas fa-<?= $u['is_active'] ? 'ban' : 'check' ?>"></i>
                                        <?= $u['is_active'] ? 'Block' : 'Unblock' ?>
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
