<?php
$host = 'sql201.infinityfree.com'; 
$dbname = 'if0_43571609_daantseva_db'; 
$username = 'if0_43571609'; 
$password = 'JQ7unt1UD1BChG'; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(["status" => "error", "message" => "Database connection failed: " . $e->getMessage()]));
}
?>