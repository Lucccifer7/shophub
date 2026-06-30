<?php
// customer/order_success.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotLoggedIn();

$oid   = (int)($_GET['id'] ?? 0);
$uid   = $_SESSION['user_id'];
$order = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM orders WHERE id=$oid AND customer_id=$uid"));
if (!$order) { header("Location: ../index.php"); exit(); }

$items = mysqli_query($conn,
    "SELECT oi.*, p.name, p.image FROM order_items oi
     JOIN products p ON oi.product_id=p.id WHERE oi.order_id=$oid");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Placed — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/navbar.php'; ?>

<div class="container py-5">
    <div class="text-center mb-5">
        <div class="mb-3" style="font-size:80px">🎉</div>
        <h2 class="fw-bold text-success">Order Placed Successfully!</h2>
        <p class="text-muted">Thank you for your order. Your order #<?= $oid ?> has been placed.</p>
        <span class="badge bg-warning text-dark fs-6">Status: Pending</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">Order Details</h5>
                <?php while ($item = mysqli_fetch_assoc($items)): ?>
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                    <img src="../assets/uploads/<?= htmlspecialchars($item['image']) ?>"
                         style="width:60px;height:60px;object-fit:cover;border-radius:8px" alt="">
                    <div class="flex-grow-1">
                        <div class="fw-semibold"><?= htmlspecialchars($item['name']) ?></div>
                        <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                    </div>
                    <span class="fw-bold text-primary">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                </div>
                <?php endwhile; ?>
                <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
                    <span>Total Paid</span>
                    <span class="text-primary">₹<?= number_format($order['total_amount'], 2) ?></span>
                </div>
                <div class="mt-2 text-muted small">
                    <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($order['shipping_address']) ?>
                </div>
            </div>

            <div class="d-flex gap-3 justify-content-center">
                <a href="orders.php" class="btn btn-outline-primary">
                    <i class="fas fa-box me-2"></i>My Orders
                </a>
                <a href="../products.php" class="btn btn-primary">
                    <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
