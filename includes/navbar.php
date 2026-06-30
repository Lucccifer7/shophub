<?php
// includes/navbar.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';

$cart_count = 0;
if (isLoggedIn()) {
    $uid = $_SESSION['user_id'];
    $res = mysqli_query($conn, "SELECT SUM(quantity) AS cnt FROM cart WHERE user_id = $uid");
    $cart_count = (int)(mysqli_fetch_assoc($res)['cnt'] ?? 0);
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="/marketplace/index.php">
            <i class="fas fa-store me-2"></i>ShopHub
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <form class="d-flex mx-auto w-50" action="/marketplace/search.php" method="GET">
                <input class="form-control me-2" type="search" name="q" placeholder="Search products...">
                <button class="btn btn-light" type="submit"><i class="fas fa-search"></i></button>
            </form>
            <div class="d-flex align-items-center gap-3 ms-3">
                <a href="/marketplace/about.php" class="text-white text-decoration-none" style="font-size:14px;font-weight:500">
    <i class="fas fa-info-circle me-1"></i>About
</a>
                <?php if (isLoggedIn()): ?>
                    <a href="/marketplace/cart.php" class="text-white position-relative text-decoration-none">
                        <i class="fas fa-shopping-cart fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $cart_count ?>
                        </span>
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['user_name']) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if (isAdmin()): ?>
                                <li><a class="dropdown-item" href="/marketplace/admin/dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Admin Panel</a></li>
                            <?php elseif (isSeller()): ?>
                                <li><a class="dropdown-item" href="/marketplace/seller/dashboard.php"><i class="fas fa-store me-2"></i>Seller Dashboard</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="/marketplace/customer/orders.php"><i class="fas fa-box me-2"></i>My Orders</a></li>
                                <li><a class="dropdown-item" href="/marketplace/customer/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="/marketplace/auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="/marketplace/auth/login.php" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="/marketplace/auth/register.php" class="btn btn-light btn-sm">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
