<?php
session_start(); // Start the session

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Unauthorized. Please login."]);
        exit();
    }
}

function requireDoctor() {
    requireLogin();
    if ($_SESSION['role'] !== 'doctor') {
        http_response_code(403);
        echo json_encode(["status" => "error", "message" => "Forbidden. Doctor access only."]);
        exit();
    }
}
?>