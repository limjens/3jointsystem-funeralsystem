<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/api.php';

require_admin();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    delete_user($_POST['delete_id']);
    header('Location: /funeral-system/users.php');
    exit;
}

$users = get_all_users();

include 'templates/users.html';
?>