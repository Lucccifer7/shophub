<?php
// customer/profile.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotLoggedIn();

$uid     = $_SESSION['user_id'];
$user    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));
$error   = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = mysqli_real_escape_string($conn, trim($_POST['name']));
    $phone   = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));

    if (!empty($_POST['new_password'])) {
        if (!password_verify($_POST['current_password'], $user['password'])) {
            $error = "Current password is incorrect.";
        } elseif (strlen($_POST['new_password']) < 6) {
            $error = "New password must be at least 6 characters.";
        } else {
            $hashed = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE id=$uid");
        }
    }

    if (!$error) {
        mysqli_query($conn, "UPDATE users SET name='$name', phone='$phone', address='$address' WHERE id=$uid");
        $_SESSION['user_name'] = $name;
        $success = "Profile updated successfully!";
        $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));
    }
}

// Order stats
$order_count    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE customer_id=$uid"))['c'];
$delivered_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE customer_id=$uid AND status='delivered'"))['c'];
$total_spent    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) AS s FROM orders WHERE customer_id=$uid AND status='delivered'"))['s'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/navbar.php'; ?>

<div class="container py-5">
    <h3 class="fw-bold mb-4"><i class="fas fa-user-circle me-2 text-primary"></i>My Profile</h3>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <div class="fs-3 fw-bold text-primary"><?= $order_count ?></div>
                <div class="text-muted small">Total Orders</div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <div class="fs-3 fw-bold text-success"><?= $delivered_count ?></div>
                <div class="text-muted small">Delivered</div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <div class="fs-4 fw-bold text-warning">₹<?= number_format($total_spent) ?></div>
                <div class="text-muted small">Total Spent</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-user me-2 text-primary"></i>Personal Info</h6>
                <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Default Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Your delivery address"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Changes</button>
                </form>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-lock me-2 text-warning"></i>Change Password</h6>
                <form method="POST">
                    <input type="hidden" name="name" value="<?= htmlspecialchars($user['name']) ?>">
                    <input type="hidden" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    <input type="hidden" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Current Password</label>
                        <input type="password" name="current_password" class="form-control" placeholder="Enter current password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters">
                    </div>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-key me-2"></i>Update Password</button>
                </form>
            </div>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-box me-2 text-success"></i>Quick Links</h6>
                <div class="d-grid gap-2">
                    <a href="orders.php" class="btn btn-outline-primary"><i class="fas fa-shopping-bag me-2"></i>My Orders</a>
                    <a href="../products.php" class="btn btn-outline-success"><i class="fas fa-store me-2"></i>Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
