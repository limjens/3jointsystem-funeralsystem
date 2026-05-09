<?php
session_start();
require_once 'includes/auth.php';
require_once 'includes/api.php';

require_auth();

if (!in_array(get_role(), ['admin', 'staff'])) {
    header('Location: /funeral-system/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $person_id      = trim($_POST['person_id']      ?? '');
    $name           = trim($_POST['name']           ?? '');
    $birthdate      = trim($_POST['birthdate']      ?? '');
    $address        = trim($_POST['address']        ?? '');
    $contact        = trim($_POST['contact']        ?? '');
    $date_of_death  = trim($_POST['date_of_death']  ?? '');
    $cause_of_death = trim($_POST['cause_of_death'] ?? '');
    $funeral_date   = trim($_POST['funeral_date']   ?? '');
    $next_of_kin    = trim($_POST['next_of_kin']    ?? '');
    $status         = trim($_POST['status']         ?? 'pending');

    if (!$person_id && !$name) {
        $error = 'Please select an existing person or enter a new name';
    } else {
        // No existing person selected? create a new one
        if (!$person_id) {
            $person = create_person([
                'name'      => $name,
                'birthdate' => $birthdate,
                'address'   => $address,
                'contact'   => $contact,
            ]);

            if (empty($person['id'])) {
                $error = 'Failed to create person record';
            } else {
                $person_id = $person['id'];
            }
        }

        // Create burial record
        if (!$error) {
            $burial = create_burial([
                'person_id'      => $person_id,
                'date_of_death'  => $date_of_death,
                'cause_of_death' => $cause_of_death,
                'funeral_date'   => $funeral_date,
                'next_of_kin'    => $next_of_kin,
                'status'         => $status,
            ]);

            if (empty($burial['id'])) {
                $error = $burial['message'] ?? 'Failed to create burial record';
            } else {
                header('Location: /funeral-system/index.php');
                exit;
            }
        }
    }
}

include 'templates/add.html';
?>