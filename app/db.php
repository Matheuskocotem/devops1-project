<?php
$host = getenv('DB_HOST') ?: 'db';
$user = getenv('DB_USER') ?: 'taskflow';
$pass = getenv('DB_PASS') ?: 'taskflow123';
$name = getenv('DB_NAME') ?: 'taskflow';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$name;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    http_response_code(503);
    die('<p style="font-family:sans-serif;color:red">Erro ao conectar ao banco de dados.</p>');
}
