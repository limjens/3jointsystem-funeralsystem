<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/api.php';

require_admin();

$user_id = $_GET['id'] ?? '';

if (!$user_id) {
    header('Location: /funeral-system/users.php');
    exit;
}

// Get user from list
$users = get_all_users();
$user  = array_filter($users, fn($u) => $u['id'] == $user_id);
$user  = array_values($user)[0] ?? null;

if (!$user) {
    header('Location: /funeral-system/users.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = trim($_POST['role']     ?? '');

    if (!$username) {
        $error = 'Username is required';
    } elseif (!$role) {
        $error = 'Please select a role';
    } else {
        $data = ['username' => $username, 'role' => $role];

        // Only update password if filled in
        if ($password) {
            $data['password'] = $password;
        }

        $result = update_user($user_id, $data);

        if (!isset($result['message']) || $result['message'] === 'User updated') {
            header('Location: /funeral-system/users.php');
            exit;
        } else {
            $error = $result['message'] ?? 'Failed to update user';
        }
    }
}

include 'templates/edit-user.html';
?>