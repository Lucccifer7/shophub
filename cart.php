<?php
// cart.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';

if (!isLoggedIn()) { header("Location: auth/login.php"); exit(); }

$uid = $_SESSION['user_id'];

// Remove item
if (!empty($_GET['remove'])) {
    $pid = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE user_id=$uid AND product_id=$pid");
    header("Location: cart.php"); exit();
}

// Update quantity via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $pid => $qty) {
        $pid = (int)$pid; $qty = max(1, (int)$qty);
        mysqli_query($conn, "UPDATE cart SET quantity=$qty WHERE user_id=$uid AND product_id=$pid");
    }
    header("Location: cart.php"); exit();
}

$cart_items = mysqli_query($conn,
    "SELECT c.*, p.name, p.price, p.image, p.stock, u.name AS seller_name
     FROM cart c
     JOIN products p ON c.product_id = p.id
     JOIN users u ON p.seller_id = u.id
     WHERE c.user_id = $uid");

$total = 0;
$items = [];
while ($item = mysqli_fetch_assoc($cart_items)) {
    $item['subtotal'] = $item['price'] * $item['quantity'];
    $total += $item['subtotal'];
    $items[] = $item;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/navbar.php'; ?>

<div class="container py-5">
    <h3 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2 text-primary"></i>My Cart</h3>

    <?php if (empty($items)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-5x text-muted mb-3"></i>
            <h4 class="text-muted">Your cart is empty</h4>
            <a href="products.php" class="btn btn-primary mt-3">Continue Shopping</a>
        </div>
    <?php else: ?>
    <div class="row g-4">
        <div class="col-md-8">
            <form method="POST">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <?php foreach ($items as $item): ?>
                        <div class="d-flex align-items-center p-3 border-bottom gap-3">
                            <img src="assets/uploads/<?= htmlspecialchars($item['image']) ?>"
                                 style="width:80px;height:80px;object-fit:cover;border-radius:10px" alt="">
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                <small class="text-muted">By <?= htmlspecialchars($item['seller_name']) ?></small><br>
                                <span class="text-primary fw-bold">₹<?= number_format($item['price'], 2) ?></span>
                            </div>
                            <div class="input-group" style="width:110px">
                                <button class="btn btn-outline-secondary btn-sm" type="button"
                                        onclick="changeQty(this, -1, <?= $item['stock'] ?>)">-</button>
                                <input type="number" name="qty[<?= $item['product_id'] ?>]"
                                       class="form-control form-control-sm text-center"
                                       value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>">
                                <button class="btn btn-outline-secondary btn-sm" type="button"
                                        onclick="changeQty(this, 1, <?= $item['stock'] ?>)">+</button>
                            </div>
                            <span class="fw-bold" style="min-width:80px;text-align:right">₹<?= number_format($item['subtotal'], 2) ?></span>
                            <a href="?remove=<?= $item['product_id'] ?>" class="btn btn-sm btn-outline-danger ms-2"
                               onclick="return confirm('Remove from cart?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button type="submit" name="update_cart" class="btn btn-outline-primary mt-3">
                    <i class="fas fa-sync me-1"></i>Update Cart
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top:90px">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal (<?= count($items) ?> items)</span>
                        <span>₹<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Delivery</span>
                        <span class="text-success"><?= $total >= 500 ? 'Free' : '₹50' ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                        <span>Total</span>
                        <span class="text-primary">₹<?= number_format($total + ($total < 500 ? 50 : 0), 2) ?></span>
                    </div>
                    <div class="d-grid">
                        <a href="checkout.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </a>
                    </div>
                    <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
function changeQty(btn, delta, max) {
    const input = btn.parentElement.querySelector('input');
    const newVal = Math.max(1, Math.min(max, parseInt(input.value) + delta));
    input.value = newVal;
}
</script>
</body>
</html>
