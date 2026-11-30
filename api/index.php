<?php
// Allow CORS and JSON
header("Access-Control-Allow-Origin: https://everestdental.vercel.app/"); // For local dev
header("Access-Control-Allow-Credentials: true"); // Important for cookies/sessions
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$request_uri = $_SERVER['REQUEST_URI'];
$base_path = '/daantseva/api/';
$endpoint = str_replace($base_path, '', $request_uri);
$endpoint = explode('?', $endpoint)[0]; 

// Basic Router
switch ($endpoint) {
    case 'auth':
        require_once 'auth.php';
        break;
    case 'appointments':
        require_once 'appointments.php';
        break;
    default:
        http_response_code(404);
        echo json_encode(["message" => "Endpoint not found"]);
        break;
}
?>