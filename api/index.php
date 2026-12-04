<?php
// 1. Allow CORS
header("Access-Control-Allow-Origin: https://everestdental.vercel.app"); // Replace with your actual domain
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// 2. Handle preflight OPTIONS request BEFORE any logic
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 3. Get the requested endpoint (robust routing)
$request_uri = $_SERVER['REQUEST_URI'];
$endpoint = str_replace('/api/', '', $request_uri); 
$endpoint = explode('?', $endpoint)[0]; 
$endpoint = trim($endpoint, '/'); 

// 4. Route to the correct file
switch ($endpoint) {
    case 'auth':
        require_once 'auth.php';
        break;
    case 'book':
        require_once 'book.php';
        break;
    case 'index.php':
    case '':
        // Default fallback if someone visits the API root
        echo json_encode(["message" => "API is running. Use /auth or /book."]);
        break;
    default:
        http_response_code(404);
        echo json_encode(["message" => "Endpoint not found", "requested" => $endpoint]);
        break;
}
?>