<?php
// config/db.php — Database Connection

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // change to your MySQL username
define('DB_PASS', '');           // change to your MySQL password
define('DB_NAME', 'marketplace');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("<h3 style='color:red;font-family:sans-serif'>Database connection failed: " . mysqli_connect_error() . "<br>Please check your DB credentials in config/db.php</h3>");
}

mysqli_set_charset($conn, "utf8");

// Start session once here
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
