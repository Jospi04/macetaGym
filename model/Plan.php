<?php
// =============================================
//  MODELO: Plan
// =============================================

function getAllPlanes(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = "%{$search}%";
        $stmt = $pdo->prepare("
            SELECT p.*, e.nombre AS entrenador_nombre
            FROM planes p LEFT JOIN entrenadores e ON p.entrenador_id = e.id
            WHERE p.nombre LIKE :s OR p.descripcion LIKE :s2
            ORDER BY p.precio ASC
        ");
        $stmt->execute([':s' => $like, ':s2' => $like]);
    } else {
        $stmt = $pdo->query("
            SELECT p.*, e.nombre AS entrenador_nombre
            FROM planes p LEFT JOIN entrenadores e ON p.entrenador_id = e.id
            ORDER BY p.precio ASC
        ");
    }
    return $stmt->fetchAll();
}

function getPlanById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM planes WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

function createPlan(PDO $pdo, array $d): bool
{
    $stmt = $pdo->prepare("
        INSERT INTO planes (nombre, descripcion, precio, duracion_dias, beneficios, clases_grupales, entrenador_id, estado)
        VALUES (:nombre, :descripcion, :precio, :duracion_dias, :beneficios, :clases_grupales, :entrenador_id, :estado)
    ");
    return $stmt->execute([
        ':nombre'          => trim($d['nombre'] ?? ''),
        ':descripcion'     => trim($d['descripcion'] ?? '') ?: null,
        ':precio'          => (float)($d['precio'] ?? 0),
        ':duracion_dias'   => (int)($d['duracion_dias'] ?? 30),
        ':beneficios'      => trim($d['beneficios'] ?? '') ?: null,
        ':clases_grupales' => isset($d['clases_grupales']) ? 1 : 0,
        ':entrenador_id'   => !empty($d['entrenador_id']) ? (int)$d['entrenador_id'] : null,
        ':estado'          => $d['estado'] ?? 'activo',
    ]);
}

function updatePlan(PDO $pdo, int $id, array $d): bool
{
    $stmt = $pdo->prepare("
        UPDATE planes
        SET nombre=:nombre, descripcion=:descripcion, precio=:precio,
            duracion_dias=:duracion_dias, beneficios=:beneficios,
            clases_grupales=:clases_grupales, entrenador_id=:entrenador_id, estado=:estado
        WHERE id=:id
    ");
    return $stmt->execute([
        ':nombre'          => trim($d['nombre'] ?? ''),
        ':descripcion'     => trim($d['descripcion'] ?? '') ?: null,
        ':precio'          => (float)($d['precio'] ?? 0),
        ':duracion_dias'   => (int)($d['duracion_dias'] ?? 30),
        ':beneficios'      => trim($d['beneficios'] ?? '') ?: null,
        ':clases_grupales' => isset($d['clases_grupales']) ? 1 : 0,
        ':entrenador_id'   => !empty($d['entrenador_id']) ? (int)$d['entrenador_id'] : null,
        ':estado'          => $d['estado'] ?? 'activo',
        ':id'              => $id,
    ]);
}

function deletePlan(PDO $pdo, int $id): array
{
    $check = $pdo->prepare("SELECT COUNT(*) FROM membresias WHERE plan_id = :id");
    $check->execute([':id' => $id]);
    if ($check->fetchColumn() > 0) {
        return ['ok' => false, 'msg' => 'No se puede eliminar: el plan tiene membresias asociadas.'];
    }
    $pdo->prepare("DELETE FROM planes WHERE id = :id")->execute([':id' => $id]);
    return ['ok' => true, 'msg' => 'Plan eliminado correctamente.'];
}
