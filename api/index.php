<?php
// Allow CORS
header("Access-Control-Allow-Origin: *"); // Allow all for now to test
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$request_uri = $_SERVER['REQUEST_URI'];
$endpoint = str_replace('/api/', '', $request_uri); 
$endpoint = explode('?', $request_uri)[0]; 
$endpoint = trim($endpoint, '/'); 

switch ($endpoint) {
    case 'appointments':
        require_once 'appointments.php';
        break;
    case 'book': // Add this case for your new file
        require_once 'book.php';
        break;
    default:
        http_response_code(404);
        echo json_encode(["message" => "Endpoint not found", "requested" => $endpoint]);
        break;
}
?>