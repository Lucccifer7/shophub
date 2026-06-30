<?php
// config/session.php — Session Helper Functions

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isSeller() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'seller';
}

function isCustomer() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: /marketplace/auth/login.php");
        exit();
    }
}

function redirectIfNotAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        header("Location: /marketplace/index.php");
        exit();
    }
}

function redirectIfNotSeller() {
    if (!isLoggedIn() || !isSeller()) {
        header("Location: /marketplace/index.php");
        exit();
    }
}
?>
