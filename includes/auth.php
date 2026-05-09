<?php
// includes/auth.php
// Protects pages from unauthenticated access

function require_auth() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['token'])) {
        header('Location: /funeral-system/login.php');
        exit;
    }
}

function require_admin() {
    require_auth();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: /funeral-system/index.php');
        exit;
    }
}

function get_role() {
    return $_SESSION['role'] ?? '';
}

function get_username() {
    return $_SESSION['username'] ?? '';
}