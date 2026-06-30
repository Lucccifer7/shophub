<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/marketplace/config/db.php';

$name     = "Admin";
$email    = "admin@shophub.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role     = "admin";

mysqli_query($conn, "DELETE FROM users WHERE email='$email'");
mysqli_query($conn, "INSERT INTO users (name, email, password, role)
                     VALUES ('$name', '$email', '$password', '$role')");

echo "<h2 style='font-family:sans-serif;color:green'>✅ Admin created!</h2>
      <p style='font-family:sans-serif'>
        Email: <b>admin@shophub.com</b><br>
        Password: <b>admin123</b><br><br>
        <a href='/marketplace/auth/login.php'>👉 Click here to Login</a>
      </p>";
?>