<?php
// =============================================
//  CONTROLADOR PÚBLICO
// =============================================

require_once BASE_PATH . '/config/database.php';

/**
 * Retorna todos los planes activos con nombre del entrenador
 */
function getPlanes(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT p.*, e.nombre AS entrenador_nombre
        FROM planes p
        LEFT JOIN entrenadores e ON p.entrenador_id = e.id
        WHERE p.estado = 'activo'
        ORDER BY p.precio ASC
    ");
    return $stmt->fetchAll();
}

/**
 * Retorna entrenadores activos
 */
function getEntrenadores(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT * FROM entrenadores WHERE estado = 'activo'
    ");
    return $stmt->fetchAll();
}

/**
 * Guarda una inscripción pública
 */
function guardarInscripcion(PDO $pdo, array $data): bool
{
    $stmt = $pdo->prepare("
        INSERT INTO inscripciones_publicas
            (nombre, email, telefono, plan_id, fecha_inicio, observaciones)
        VALUES
            (:nombre, :email, :telefono, :plan_id, :fecha_inicio, :observaciones)
    ");

    return $stmt->execute([
        ':nombre'        => trim($data['nombre'] ?? ''),
        ':email'         => trim($data['email'] ?? ''),
        ':telefono'      => trim($data['telefono'] ?? ''),
        ':plan_id'       => (int)($data['plan_id'] ?? 0),
        ':fecha_inicio'  => $data['fecha_inicio'] ?? date('Y-m-d'),
        ':observaciones' => trim($data['observaciones'] ?? ''),
    ]);
}
