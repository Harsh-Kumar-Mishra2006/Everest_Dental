<?php
// 1. Get the origin
$origin = $_SERVER['HTTP_ORIGIN'] ?? '*';

// 2. InfinityFree sometimes strips headers if they look like this. 
// We explicitly set the origin.
header("Access-Control-Allow-Origin: $origin");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// 3. Handle Preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 4. Fix Session Cookies
ini_set('session.cookie_samesite', 'None');
ini_set('session.cookie_secure', 'On');
session_start();

// 5. Database Connection
$host = 'sql201.infinityfree.com'; 
$dbname = 'if0_43571609_daantseva_db'; 
$username = 'if0_43571609'; 
$password = 'JQ7unt1UD1BChG'; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}
?>