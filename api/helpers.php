<?php
// 1. Configure the session cookie for cross-domain (Vercel -> InfinityFree)
session_set_cookie_params([
    'lifetime' => 86400, // 24 hours
    'path' => '/',
    'domain' => 'harsh-kumar-mishra.infinityfreeapp.com', // Your live backend domain
    'secure' => true,     // Must be true because InfinityFree uses HTTPS
    'httponly' => true,   // Prevents JavaScript from accessing the cookie directly (security)
    'samesite' => 'None'  // CRUCIAL: Allows the cookie to be sent from a different domain (Vercel)
]);

// 2. Start the session
session_start();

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