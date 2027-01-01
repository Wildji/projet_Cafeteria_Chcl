<?php

$dbHost = 'localhost';
$db_name = 'cafeteria_chcl';
$dbUser = 'root';
$port = 3308;
$password = '';

$dsn = "mysql:host=$host;port=$port;dbname=$db_name;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

try {
    $connexion = new PDO(
        $dsn,
        $user,
        $password,
        $options
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Une erreur est survenue lors de la connexion à la base de données.");
}
