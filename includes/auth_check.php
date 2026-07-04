<?php
// includes/auth_check.php
// US-14: As a user, I want event pages restricted to logged-in users
//
// Include this at the very top of every protected page (dashboard.php,
// events/*.php) -- BEFORE any HTML or output, since it may send a redirect.
// Usage: require_once __DIR__ . '/../includes/auth_check.php'; (adjust '../' to match depth)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/Event_Tracker');
}

if (empty($_SESSION['user_id'])) {
    // Remember where they were headed so we can send them back after login
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';

    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}