<?php
// product.php — Single Product Detail Page
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';

if (empty($_GET['id'])) { header("Location: products.php"); exit(); }

$id = (int)$_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT p.*, c.name AS category_name, u.name AS seller_name
     FROM products p
     JOIN categories c ON p.category_id = c.id
     JOIN users u ON p.seller_id = u.id
     WHERE p.id = $id AND p.is_active = 1"));

if (!$product) { header("Location: products.php"); exit(); }

// Reviews
$reviews = mysqli_query($conn,
    "SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id
     WHERE r.product_id = $id ORDER BY r.created_at DESC");
$avg_rating = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT AVG(rating) AS avg FROM reviews WHERE product_id = $id"))['avg'];

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $rating  = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($conn, trim($_POST['comment']));
    $uid     = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO reviews (user_id, product_id, rating, comment)
                         VALUES ($uid, $id, $rating, '$comment')
                         ON DUPLICATE KEY UPDATE rating=$rating, comment='$comment'");
    header("Location: product.php?id=$id"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?> — ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/navbar.php'; ?>

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">Products</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="assets/uploads/<?= htmlspecialchars($product['image']) ?>"
                     class="img-fluid" style="max-height:420px;object-fit:cover;width:100%"
                     alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-7">
            <span class="badge bg-primary mb-2"><?= htmlspecialchars($product['category_name']) ?></span>
            <h2 class="fw-bold"><?= htmlspecialchars($product['name']) ?></h2>
            <p class="text-muted">Sold by: <strong><?= htmlspecialchars($product['seller_name']) ?></strong></p>

            <!-- Rating -->
            <div class="d-flex align-items-center gap-2 mb-3">
                <?php
                $avg = round($avg_rating ?? 0);
                for ($i = 1; $i <= 5; $i++) {
                    echo $i <= $avg
                        ? '<i class="fas fa-star text-warning"></i>'
                        : '<i class="far fa-star text-warning"></i>';
                }
                ?>
                <span class="text-muted">(<?= mysqli_num_rows($reviews) ?> reviews)</span>
            </div>

            <h3 class="text-primary fw-bold mb-3">₹<?= number_format($product['price'], 2) ?></h3>
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

            <!-- Stock -->
            <?php if ($product['stock'] > 0): ?>
                <p class="text-success"><i class="fas fa-check-circle me-1"></i>In Stock (<?= $product['stock'] ?> available)</p>
                <div class="d-flex align-items-center gap-3 mt-4">
                    <div class="input-group" style="width:130px">
                        <button class="btn btn-outline-secondary" onclick="changeQty(-1)">-</button>
                        <input type="number" id="qty" class="form-control text-center" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
                    </div>
                    <button class="btn btn-primary btn-lg px-4" onclick="addToCart(<?= $product['id'] ?>, document.getElementById('qty').value)">
                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                    </button>
                </div>
            <?php else: ?>
                <p class="text-danger fw-semibold"><i class="fas fa-times-circle me-1"></i>Out of Stock</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-md-8">
            <h4 class="fw-bold mb-4"><i class="fas fa-star me-2 text-warning"></i>Customer Reviews</h4>

            <?php if (isLoggedIn() && isCustomer()): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-3">Write a Review</h6>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="d-flex gap-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>" required>
                                <label class="form-check-label" for="star<?= $i ?>"><?= $i ?> <i class="fas fa-star text-warning"></i></label>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
            <?php endif; ?>

            <?php mysqli_data_seek($reviews, 0); ?>
            <?php if (mysqli_num_rows($reviews) === 0): ?>
                <p class="text-muted">No reviews yet. Be the first to review!</p>
            <?php endif; ?>
            <?php while ($r = mysqli_fetch_assoc($reviews)): ?>
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
                <div class="d-flex justify-content-between">
                    <strong><?= htmlspecialchars($r['name']) ?></strong>
                    <small class="text-muted"><?= date('d M Y', strtotime($r['created_at'])) ?></small>
                </div>
                <div class="my-1">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa<?= $i <= $r['rating'] ? 's' : 'r' ?> fa-star text-warning" style="font-size:13px"></i>
                    <?php endfor; ?>
                </div>
                <p class="mb-0 text-muted"><?= htmlspecialchars($r['comment']) ?></p>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'].'/marketplace/includes/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
function changeQty(n) {
    const q = document.getElementById('qty');
    const val = Math.max(1, Math.min(<?= $product['stock'] ?>, parseInt(q.value) + n));
    q.value = val;
}
</script>
</body>
</html>
