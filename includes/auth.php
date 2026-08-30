<?php
/**
 * Simple auth guard helpers - include AFTER config/db.php
 */

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: /skillsharing/auth/login.php");
        exit;
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        header("Location: /skillsharing/dashboard.php");
        exit;
    }
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}
