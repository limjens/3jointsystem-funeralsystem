<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/api.php';

require_auth();

$person_id = $_GET['id'] ?? '';

if (!$person_id) {
    header('Location: /funeral-system/index.php');
    exit;
}

$person = get_person($person_id);
$burial = get_burial($person_id);

if (empty($burial) || isset($burial['message'])) {
    header('Location: /funeral-system/index.php');
    exit;
}

include 'templates/view.html';
?>