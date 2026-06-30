<?php
// seller/add_product.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotSeller();

$sid = $_SESSION['user_id'];
$cats = mysqli_query($conn, "SELECT * FROM categories");
$error = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = mysqli_real_escape_string($conn, trim($_POST['name']));
    $desc   = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price  = (float)$_POST['price'];
    $stock  = (int)$_POST['stock'];
    $cat_id = (int)$_POST['category_id'];
    $image  = 'no-image.png';

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (in_array($ext, $allowed)) {
            $image = uniqid('prod_') . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/$image");
        } else {
            $error = "Only JPG, PNG, WEBP allowed.";
        }
    }

    if (!$error) {
        mysqli_query($conn,
            "INSERT INTO products (seller_id, category_id, name, description, price, stock, image)
             VALUES ($sid, $cat_id, '$name', '$desc', $price, $stock, '$image')");
        $success = "Product added successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product — Seller</title>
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
        <a class="nav-link active" href="add_product.php"><i class="fas fa-plus-circle me-2"></i>Add Product</a>
        <a class="nav-link" href="orders.php"><i class="fas fa-shopping-bag me-2"></i>My Orders</a>
        <a class="nav-link" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </nav>
</div>
<div class="seller-main">
    <div class="topbar"><h5 class="mb-0 fw-bold">Add New Product</h5></div>
    <div class="p-4">
        <div class="card border-0 shadow-sm rounded-4" style="max-width:700px">
            <div class="card-body p-4">
                <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                <?php if ($success): ?><div class="alert alert-success"><?= $success ?> <a href="products.php">View Products</a></div><?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Product Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Describe your product..."></textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Price (₹) *</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" placeholder="0.00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stock Quantity *</label>
                            <input type="number" name="stock" class="form-control" min="0" placeholder="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select...</option>
                                <?php while ($c = mysqli_fetch_assoc($cats)): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Product Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*"
                               onchange="previewImage(this)">
                        <img id="preview" src="#" class="mt-2 rounded" style="max-height:180px;display:none">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-plus me-2"></i>Add Product
                        </button>
                        <a href="products.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>
