<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/api.php';

require_admin();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = trim($_POST['role']     ?? '');

    if (!$username) {
        $error = 'Username is required';
    } elseif (!$password) {
        $error = 'Password is required';
    } elseif (!$role) {
        $error = 'Please select a role';
    } else {
        $result = register_user([
            'username' => $username,
            'password' => $password,
            'role'     => $role,
        ]);

        if (isset($result['user'])) {
            header('Location: /funeral-system/users.php');
            exit;
        } else {
            $error = $result['message'] ?? 'Failed to create user';
        }
    }
}

include 'templates/add-user.html';
?>