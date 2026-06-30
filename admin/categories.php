<?php
// admin/categories.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotAdmin();

$error = $success = "";

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
    $icon = mysqli_real_escape_string($conn, trim($_POST['icon']));
    if (empty($name)) {
        $error = "Category name is required.";
    } else {
        mysqli_query($conn, "INSERT INTO categories (name, slug, icon) VALUES ('$name','$slug','$icon')");
        $success = "Category added!";
    }
}

// Delete category
if (!empty($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id=$did");
    header("Location: categories.php?deleted=1"); exit();
}

$categories = mysqli_query($conn,
    "SELECT c.*, COUNT(p.id) AS product_count
     FROM categories c LEFT JOIN products p ON c.id=p.category_id
     GROUP BY c.id ORDER BY c.name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories — Admin</title>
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
        <a class="nav-link" href="users.php"><i class="fas fa-users me-2"></i>Users</a>
        <a class="nav-link" href="sellers.php"><i class="fas fa-store me-2"></i>Sellers</a>
        <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i>Products</a>
        <a class="nav-link" href="orders.php"><i class="fas fa-shopping-bag me-2"></i>Orders</a>
        <a class="nav-link active" href="categories.php"><i class="fas fa-tags me-2"></i>Categories</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </nav>
</div>
<div class="admin-main">
    <div class="topbar"><h5 class="mb-0 fw-bold">Manage Categories</h5></div>
    <div class="p-4">
        <?php if (!empty($_GET['deleted'])): ?><div class="alert alert-success alert-dismissible">Category deleted! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <div class="row g-4">
            <!-- Add Category Form -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-plus me-2 text-primary"></i>Add New Category</h6>
                    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Electronics" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Font Awesome Icon</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-icons"></i></span>
                                <input type="text" name="icon" class="form-control" placeholder="e.g. laptop, shirt, home" value="box">
                            </div>
                            <small class="text-muted">Use any <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a> icon name</small>
                        </div>
                        <button type="submit" name="add" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Add Category
                        </button>
                    </form>
                </div>
            </div>

            <!-- Categories List -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr><th>Icon</th><th>Name</th><th>Slug</th><th>Products</th><th>Action</th></tr>
                                </thead>
                                <tbody>
                                <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                <tr>
                                    <td><i class="fas fa-<?= htmlspecialchars($cat['icon']) ?> fa-lg text-primary"></i></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($cat['name']) ?></td>
                                    <td><code><?= htmlspecialchars($cat['slug']) ?></code></td>
                                    <td><span class="badge bg-primary"><?= $cat['product_count'] ?></span></td>
                                    <td>
                                        <?php if ($cat['product_count'] == 0): ?>
                                        <a href="?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Delete this category?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                        <?php else: ?>
                                        <span class="text-muted small">Has products</span>
                                        <?php endif; ?>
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
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
