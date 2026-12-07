<?php
// Get the requested endpoint
$request_uri = $_SERVER['REQUEST_URI'];
$endpoint = str_replace('/api/', '', $request_uri); 
$endpoint = explode('?', $endpoint)[0]; 
$endpoint = trim($endpoint, '/'); 

// Route to the correct file
switch ($endpoint) {
    case 'auth':
        require_once 'auth.php';
        break;
    case 'book':
        require_once 'book.php';
        break;
    case 'appointments':     // NEW ROUTE
        require_once 'appointments.php';
        break;
    case 'index.php':
    case '':
        echo json_encode(["message" => "API is running."]);
        break;
    default:
        http_response_code(404);
        echo json_encode(["message" => "Endpoint not found", "requested" => $endpoint]);
        break;
}
?>