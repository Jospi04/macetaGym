<?php
// =============================================
//  CONEXIÓN A BASE DE DATOS — PDO
// =============================================

$host   = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? 'db';
$dbname = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?? 'sistema_gym';
$user   = $_ENV['DB_USER'] ?? getenv('DB_USER') ?? 'gym_user';
$pass   = $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?? 'gym_pass';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die(json_encode(['error' => 'Error de conexión: ' . $e->getMessage()]));
}
