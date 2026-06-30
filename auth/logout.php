<?php
// auth/logout.php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/session.php';
session_destroy();
header("Location: /marketplace/index.php");
exit();
?>
