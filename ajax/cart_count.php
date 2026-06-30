<?php
// ajax/cart_count.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';

header('Content-Type: application/json');

$count = 0;
if (isLoggedIn()) {
    $uid    = $_SESSION['user_id'];
    $result = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity) AS cnt FROM cart WHERE user_id=$uid"));
    $count  = (int)($result['cnt'] ?? 0);
}

echo json_encode(['count' => $count]);
?>
