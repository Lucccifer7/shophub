<?php
// seller/delete_product.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
redirectIfNotSeller();

$sid = $_SESSION['user_id'];
$id  = (int)($_GET['id'] ?? 0);

// Only delete if it belongs to this seller
mysqli_query($conn, "DELETE FROM products WHERE id=$id AND seller_id=$sid");
header("Location: products.php?deleted=1");
exit();
?>
