<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/api.php';

require_auth();

if (!in_array(get_role(), ['admin', 'staff'])) {
    header('Location: /funeral-system/index.php');
    exit;
}

$person_id = $_GET['id'] ?? '';

if (!$person_id) {
    header('Location: /funeral-system/index.php');
    exit;
}

$person = get_person($person_id);
$burial = get_burial($person_id);

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name           = trim($_POST['name']           ?? '');
    $birthdate      = trim($_POST['birthdate']      ?? '');
    $address        = trim($_POST['address']        ?? '');
    $contact        = trim($_POST['contact']        ?? '');
    $date_of_death  = trim($_POST['date_of_death']  ?? '');
    $cause_of_death = trim($_POST['cause_of_death'] ?? '');
    $funeral_date   = trim($_POST['funeral_date']   ?? '');
    $next_of_kin    = trim($_POST['next_of_kin']    ?? '');
    $status         = trim($_POST['status']         ?? 'pending');

    if (!$name) {
        $error = 'Full name is required';
    } else {
        // Update person and burial
        $updated_person = update_person($person_id, [
            'name'      => $name,
            'birthdate' => $birthdate,
            'address'   => $address,
            'contact'   => $contact,
        ]);

        $updated_burial = update_burial($person_id, [
            'date_of_death'  => $date_of_death,
            'cause_of_death' => $cause_of_death,
            'funeral_date'   => $funeral_date,
            'next_of_kin'    => $next_of_kin,
            'status'         => $status,
        ]);

        if (isset($updated_person['message']) && $updated_person['message'] !== 'ok') {
            $error = 'Failed to update person record';
        } else {
            header('Location: /funeral-system/view.php?id=' . $person_id);
            exit;
        }
    }

    // Refresh data after update
    $person = get_person($person_id);
    $burial = get_burial($person_id);
}

include 'templates/edit.html';
?>