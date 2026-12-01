<?php
// 1. Allow CORS and JSON (Fixed Vercel URL)
header("Access-Control-Allow-Origin: https://everestdental.vercel.app"); 
header("Access-Control-Allow-Credentials: true"); 
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// 2. Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 3. Get the requested URL path
$request_uri = $_SERVER['REQUEST_URI'];

// 4. Smart Routing: Works for BOTH live and local environments
// Live URL:  .../api/auth?action=login
// Local URL: .../daanthseva/api/auth?action=login
$endpoint = str_replace('/api/', '', $request_uri); 
$endpoint = explode('?', $endpoint)[0]; // Remove query strings
$endpoint = trim($endpoint, '/'); // Remove trailing slashes

// 5. Basic Router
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