<?php
// checkout.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
if (!isLoggedIn()) { header("Location: auth/login.php"); exit(); }

$uid = $_SESSION['user_id'];

// Fetch cart
$cart = mysqli_query($conn,
    "SELECT c.*, p.name, p.price, p.stock FROM cart c
     JOIN products p ON c.product_id=p.id WHERE c.user_id=$uid");
$items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($cart)) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $items[] = $row;
}

if (empty($items)) { header("Location: cart.php"); exit(); }

$delivery = $total >= 500 ? 0 : 50;
$grand_total = $total + $delivery;

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address  = mysqli_real_escape_string($conn, trim($_POST['address']));
    $payment  = mysqli_real_escape_string($conn, $_POST['payment']);

    if (empty($address)) {
        $error = "Please enter a delivery address.";
    } else {
        // Place order
        mysqli_query($conn,
            "INSERT INTO orders (customer_id, total_amount, status, shipping_address, payment_method)
             VALUES ($uid, $grand_total, 'pending', '$address', '$payment')");
        $order_id = mysqli_insert_id($conn);

        // Insert order items & reduce stock
        foreach ($items as $item) {
            $pid = $item['product_id'];
            $qty = $item['quantity'];
            $price = $item['price'];
            mysqli_query($conn,
                "INSERT INTO order_items (order_id, product_id, quantity, price)
                 VALUES ($order_id, $pid, $qty, $price)");
            mysqli_query($conn,
                "UPDATE products SET stock = stock - $qty WHERE id = $pid");
        }

        // Clear cart
        mysqli_query($conn, "DELETE FROM cart WHERE user_id=$uid");

        header("Location: /marketplace/customer/order_success.php?id=$order_id");
        exit();
    }
}

// Get user info
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/navbar.php'; ?>

<div class="container py-5">
    <h3 class="fw-bold mb-4"><i class="fas fa-credit-card me-2 text-primary"></i>Checkout</h3>

    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
    <div class="row g-4">
        <!-- Delivery Info -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Delivery Address</h5>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Phone</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Delivery Address *</label>
                    <textarea name="address" class="form-control" rows="3"
                              placeholder="House no, Street, City, State, PIN code" required><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Payment -->
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-wallet me-2 text-primary"></i>Payment Method</h5>
                <div class="d-flex flex-column gap-2">
                    <label class="d-flex align-items-center gap-3 p-3 border rounded-3 cursor-pointer">
                        <input type="radio" name="payment" value="COD" class="form-check-input" checked>
                        <div>
                            <strong>Cash on Delivery</strong>
                            <div class="text-muted small">Pay when your order arrives</div>
                        </div>
                    </label>
                    <label class="d-flex align-items-center gap-3 p-3 border rounded-3 cursor-pointer">
                        <input type="radio" name="payment" value="UPI" class="form-check-input">
                        <div>
                            <strong>UPI Payment</strong>
                            <div class="text-muted small">GPay, PhonePe, Paytm etc.</div>
                        </div>
                    </label>
                    <label class="d-flex align-items-center gap-3 p-3 border rounded-3 cursor-pointer">
                        <input type="radio" name="payment" value="Card" class="form-check-input">
                        <div>
                            <strong>Debit / Credit Card</strong>
                            <div class="text-muted small">Visa, Mastercard, RuPay</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Order Summary</h5>
                <?php foreach ($items as $item): ?>
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <div>
                        <div class="fw-semibold" style="font-size:14px"><?= htmlspecialchars($item['name']) ?></div>
                        <small class="text-muted">Qty: <?= $item['quantity'] ?> × ₹<?= number_format($item['price'],2) ?></small>
                    </div>
                    <span class="fw-bold">₹<?= number_format($item['subtotal'], 2) ?></span>
                </div>
                <?php endforeach; ?>
                <div class="d-flex justify-content-between mb-1 mt-2">
                    <span class="text-muted">Subtotal</span>
                    <span>₹<?= number_format($total, 2) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Delivery</span>
                    <span class="text-success"><?= $delivery == 0 ? 'Free' : '₹'.$delivery ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                    <span>Total</span>
                    <span class="text-primary">₹<?= number_format($grand_total, 2) ?></span>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check-circle me-2"></i>Place Order
                    </button>
                </div>
            </div>
        </div>
    </div>
    </form>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
