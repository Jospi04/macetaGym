<?php
// =============================================
//  MODELO: Membresia
// =============================================

function getAllMembresias(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = "%{$search}%";
        $stmt = $pdo->prepare("
            SELECT m.*,
                   CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre,
                   c.dni AS cliente_dni,
                   p.nombre AS plan_nombre,
                   p.precio  AS plan_precio
            FROM membresias m
            JOIN clientes   c ON m.cliente_id = c.id
            JOIN planes     p ON m.plan_id    = p.id
            WHERE c.nombre LIKE :s OR c.apellido LIKE :s2 OR c.dni LIKE :s3 OR p.nombre LIKE :s4
            ORDER BY m.fecha_inicio DESC
        ");
        $stmt->execute([':s' => $like, ':s2' => $like, ':s3' => $like, ':s4' => $like]);
    } else {
        $stmt = $pdo->query("
            SELECT m.*,
                   CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre,
                   c.dni AS cliente_dni,
                   p.nombre AS plan_nombre,
                   p.precio  AS plan_precio
            FROM membresias m
            JOIN clientes   c ON m.cliente_id = c.id
            JOIN planes     p ON m.plan_id    = p.id
            ORDER BY m.fecha_inicio DESC
        ");
    }
    return $stmt->fetchAll();
}

function getMembresiaById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("
        SELECT m.*,
               CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre,
               p.nombre AS plan_nombre, p.duracion_dias
        FROM membresias m
        JOIN clientes c ON m.cliente_id = c.id
        JOIN planes   p ON m.plan_id    = p.id
        WHERE m.id = :id
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

function createMembresia(PDO $pdo, array $d): bool
{
    // Obtener precio y duracion del plan
    $planStmt = $pdo->prepare("SELECT duracion_dias, precio FROM planes WHERE id = :id");
    $planStmt->execute([':id' => (int)$d['plan_id']]);
    $plan = $planStmt->fetch();
    $monto    = (float)($d['monto'] ?? $plan['precio'] ?? 0);
    $fechaFin = date('Y-m-d', strtotime($d['fecha_inicio'] . ' + ' . ($plan['duracion_dias'] ?? 30) . ' days'));

    $stmt = $pdo->prepare("
        INSERT INTO membresias (cliente_id, plan_id, fecha_inicio, fecha_fin, monto, estado)
        VALUES (:cliente_id, :plan_id, :fecha_inicio, :fecha_fin, :monto, :estado)
    ");
    return $stmt->execute([
        ':cliente_id'   => (int)$d['cliente_id'],
        ':plan_id'      => (int)$d['plan_id'],
        ':fecha_inicio' => $d['fecha_inicio'],
        ':fecha_fin'    => $fechaFin,
        ':monto'        => $monto,
        ':estado'       => $d['estado'] ?? 'activa',
    ]);
}

function updateMembresia(PDO $pdo, int $id, array $d): bool
{
    $planStmt = $pdo->prepare("SELECT duracion_dias, precio FROM planes WHERE id = :id");
    $planStmt->execute([':id' => (int)$d['plan_id']]);
    $plan = $planStmt->fetch();
    $monto    = (float)($d['monto'] ?? $plan['precio'] ?? 0);
    $fechaFin = date('Y-m-d', strtotime($d['fecha_inicio'] . ' + ' . ($plan['duracion_dias'] ?? 30) . ' days'));

    $stmt = $pdo->prepare("
        UPDATE membresias
        SET cliente_id=:cliente_id, plan_id=:plan_id,
            fecha_inicio=:fecha_inicio, fecha_fin=:fecha_fin,
            monto=:monto, estado=:estado
        WHERE id=:id
    ");
    return $stmt->execute([
        ':cliente_id'   => (int)$d['cliente_id'],
        ':plan_id'      => (int)$d['plan_id'],
        ':fecha_inicio' => $d['fecha_inicio'],
        ':fecha_fin'    => $fechaFin,
        ':monto'        => $monto,
        ':estado'       => $d['estado'] ?? 'activa',
        ':id'           => $id,
    ]);
}

function deleteMembresia(PDO $pdo, int $id): array
{
    // Verificar pagos asociados
    $check = $pdo->prepare("SELECT COUNT(*) FROM pagos WHERE membresia_id = :id");
    $check->execute([':id' => $id]);
    if ($check->fetchColumn() > 0) {
        return ['ok' => false, 'msg' => 'No se puede eliminar: la membresia tiene pagos registrados.'];
    }
    $pdo->prepare("DELETE FROM membresias WHERE id = :id")->execute([':id' => $id]);
    return ['ok' => true, 'msg' => 'Membresia eliminada correctamente.'];
}

/**
 * Sincroniza el estado de membresías vencidas automáticamente.
 */
function sincronizarEstadoMembresias(PDO $pdo): void
{
    $pdo->exec("UPDATE membresias SET estado='vencida' WHERE fecha_fin < CURDATE() AND estado='activa'");
}
