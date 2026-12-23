<?php

$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Impossible de se connecter à la base de données.");
}


// $host = 'localhost';
// $port = 8080;
// $dbname = 'mediatheque';
// $user = 'root';
// $password = 'djaja123';

// $dsn = 'mysql:host=' . $host  . ';port:' . $port . ';dbname=' . $dbname ;
// try{
//     $pdo = new PDO($dsn , $user, $password);

// }
