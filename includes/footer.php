<?php // includes/footer.php ?>
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-4">
                <h6 class="fw-bold"><i class="fas fa-store me-2"></i>ShopHub</h6>
                <p class="text-muted small">Your trusted multi-vendor marketplace.</p>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold small">Links</h6>
                <ul class="list-unstyled text-muted small">
                    <li><a href="/marketplace/index.php" class="text-muted text-decoration-none">Home</a></li>
                    <li><a href="/marketplace/products.php" class="text-muted text-decoration-none">Products</a></li>
                   <li><a href="/marketplace/about.php" class="text-muted text-decoration-none">About</a></li>               
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold small">Sellers</h6>
                <ul class="list-unstyled text-muted small">
                    <li><a href="/marketplace/auth/register.php?role=seller" class="text-muted text-decoration-none">Become a Seller</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold small">Contact</h6>
                <p class="text-muted small mb-0"><i class="fas fa-envelope me-1"></i>support@shophub.com</p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center text-muted small mb-0">&copy; <?= date('Y') ?> ShopHub. All rights reserved.</p>
    </div>
</footer>
