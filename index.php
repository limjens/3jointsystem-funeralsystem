<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/api.php';

require_auth();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $person_id = $_POST['delete_id'];
    delete_burial($person_id);
    delete_person($person_id);
    header('Location: /funeral-system/index.php');
    exit;
}

// Get all burials
$burials = get_all_burials();

// Get person details for each burial
$records = [];
if (is_array($burials)) {
    foreach ($burials as $burial) {
        $person    = get_person($burial['person_id']);
        $records[] = array_merge($burial, [
            'name'    => $person['name']    ?? 'N/A',
            'address' => $person['address'] ?? 'N/A',
        ]);
    }
}

include 'templates/index.html';
?>