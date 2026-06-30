<?php
// customer/orders.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotLoggedIn();

$uid    = $_SESSION['user_id'];
$orders = mysqli_query($conn,
    "SELECT * FROM orders WHERE customer_id=$uid ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/navbar.php'; ?>

<div class="container py-5">
    <h3 class="fw-bold mb-4"><i class="fas fa-box me-2 text-primary"></i>My Orders</h3>

    <?php if (mysqli_num_rows($orders) === 0): ?>
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">You haven't placed any orders yet</h5>
            <a href="../products.php" class="btn btn-primary mt-2">Start Shopping</a>
        </div>
    <?php else: ?>
        <?php while ($order = mysqli_fetch_assoc($orders)):
            $items = mysqli_query($conn,
                "SELECT oi.*, p.name, p.image FROM order_items oi
                 JOIN products p ON oi.product_id=p.id WHERE oi.order_id={$order['id']} LIMIT 3");
        ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 px-4 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <strong>Order #<?= $order['id'] ?></strong>
                    <span class="text-muted small ms-3"><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></span>
                </div>
                <span class="badge badge-<?= $order['status'] ?> fs-6"><?= ucfirst($order['status']) ?></span>
            </div>
            <div class="card-body px-4">
                <div class="d-flex gap-3 flex-wrap mb-3">
                    <?php while ($item = mysqli_fetch_assoc($items)): ?>
                    <div class="d-flex align-items-center gap-2">
                        <img src="../assets/uploads/<?= htmlspecialchars($item['image']) ?>"
                             style="width:50px;height:50px;object-fit:cover;border-radius:8px" alt="">
                        <div>
                            <div class="small fw-semibold"><?= htmlspecialchars($item['name']) ?></div>
                            <div class="small text-muted">Qty: <?= $item['quantity'] ?></div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars(substr($order['shipping_address'],0,50)) ?>...</span>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-primary">₹<?= number_format($order['total_amount'],2) ?></div>
                        <div class="text-muted small"><?= $order['payment_method'] ?></div>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
