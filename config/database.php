<?php
$host = 'db';
$port = 3306;
$base = 'espace_membre';
$user = 'dev';
$password = 'superpower';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$base;charset=utf8mb4",
        $user,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Connexion à la base de données impossible.');
}