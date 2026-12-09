<?php
// 1. Set CORS Headers globally for Vercel
header("Access-Control-Allow-Origin: *"); // Allow all for now
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// 2. Handle Preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}


// 3. Database Connection (TiDB Cloud)
$host = 'gateway01.ap-southeast-1.prod.aws.tidbcloud.com'; // Replace with your TiDB Host
$port = '4000';                                           // Replace with your TiDB Port
$dbname = 'daantseva_db';                                 // Replace with your DB name
$username = '2CPku6SX5xn3z2h.root';                         // Replace with your TiDB User
$password = 'S6AY3eQsWEtLK44h';                         // Replace with your TiDB Password

// TiDB Connection String
$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // TiDB REQUIRES SSL. These lines enable it.
    PDO::MYSQL_ATTR_SSL_CA       => true,
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // If connection fails, log it and return JSON error
    error_log("TiDB Connection Error: " . $e->getMessage());
    http_response_code(500);
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}
?>