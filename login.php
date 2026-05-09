<?php
session_start();
require_once 'includes/api.php';

// Already logged in? go to dashboard
if (!empty($_SESSION['token'])) {
    header('Location: /funeral-system/index.php');
    exit;
}

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$username || !$password) {
        $error = 'Please enter username and password';
    } else {
        $result = login_user($username, $password);

        if ($result['ok']) {
            $_SESSION['token']    = $result['data']['token'];
            $_SESSION['role']     = $result['data']['role'];
            $_SESSION['username'] = $username;
            header('Location: /funeral-system/index.php');
            exit;
        } else {
            $error = $result['data']['message'] ?? 'Invalid username or password';
        }
    }
}

include 'templates/login.html';
?>