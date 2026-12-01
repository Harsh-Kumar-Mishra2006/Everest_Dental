<?php
// Allow CORS
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Load the book logic if requested
if (isset($_GET['action']) && $_GET['action'] === 'book') {
    require_once 'book.php';
    exit;
}

echo json_encode(["message" => "API is running. Use ?action=book to book."]);
?>