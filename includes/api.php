<?php
// includes/api.php

define('API_URL', 'http://localhost:3000/api');

function api_request($method, $endpoint, $data = null) {
    $token = $_SESSION['token'] ?? '';

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL            => API_URL . $endpoint,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token
        ]
    ]);

    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

// ─── Persons ────────────────────────────────────
function get_person($id) {
    return api_request('GET', '/persons/' . $id);
}

function create_person($data) {
    return api_request('POST', '/persons', $data);
}

function update_person($id, $data) {
    return api_request('PUT', '/persons/' . $id, $data);
}

function delete_person($id) {
    return api_request('DELETE', '/persons/' . $id);
}

function search_persons($name) {
    return api_request('GET', '/persons/search?name=' . urlencode($name));
}

// ─── Burials ────────────────────────────────────
function get_all_burials() {
    return api_request('GET', '/burials');
}

function get_burial($person_id) {
    return api_request('GET', '/burials/' . $person_id);
}

function create_burial($data) {
    return api_request('POST', '/burials', $data);
}

function update_burial($person_id, $data) {
    return api_request('PUT', '/burials/' . $person_id, $data);
}

function delete_burial($person_id) {
    return api_request('DELETE', '/burials/' . $person_id);
}

// ─── Users ──────────────────────────────────────
function login_user($username, $password) {
    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL            => API_URL . '/users/login',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode([
            'username' => $username,
            'password' => $password
        ]),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json']
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'ok'   => $httpCode === 200,
        'data' => json_decode($response, true)
    ];
}                              // ← closes login_user here

function get_all_users() {
    return api_request('GET', '/users');
}

function register_user($data) {
    return api_request('POST', '/users/register', $data);
}

function update_user($id, $data) {
    return api_request('PUT', '/users/' . $id, $data);
}

function delete_user($id) {
    return api_request('DELETE', '/users/' . $id);
}