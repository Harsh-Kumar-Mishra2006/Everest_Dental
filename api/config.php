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
$host = 'gateway01.us-west-2.prod.aws.tidbcloud.com'; // From your screenshot
$port = '4000';
$dbname = 'daantseva_db';
$username = '2CPku6SX5xn3z2h.root'; // Notice we might need the cluster ID here
$password = 'S6AY3eQsWEtLK44h'; // Make sure this is correct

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
    error_log("TiDB Connection Error: " . $e->getMessage());
    http_response_code(500);
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}