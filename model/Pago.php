<?php
// =============================================
//  MODELO: Pago
// =============================================

function getAllPagos(PDO $pdo, string $search = ''): array
{
    $sql = "
        SELECT pg.*,
               CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre,
               p.nombre AS plan_nombre,
               p.precio AS plan_precio
        FROM pagos pg
        JOIN membresias m ON pg.membresia_id = m.id
        JOIN clientes   c ON m.cliente_id    = c.id
        JOIN planes     p ON m.plan_id       = p.id
    ";

    if ($search !== '') {
        $like = "%{$search}%";
        $stmt = $pdo->prepare($sql . "
            WHERE c.nombre LIKE :s OR c.apellido LIKE :s2 OR p.nombre LIKE :s3
            ORDER BY pg.fecha_pago DESC
        ");
        $stmt->execute([':s' => $like, ':s2' => $like, ':s3' => $like]);
    } else {
        $stmt = $pdo->query($sql . "ORDER BY pg.fecha_pago DESC");
    }
    return $stmt->fetchAll();
}

function getPagoById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("
        SELECT pg.*,
               CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre,
               p.nombre AS plan_nombre, p.precio AS plan_precio
        FROM pagos pg
        JOIN membresias m ON pg.membresia_id = m.id
        JOIN clientes   c ON m.cliente_id    = c.id
        JOIN planes     p ON m.plan_id       = p.id
        WHERE pg.id = :id
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

/**
 * Lista membresías activas para el select del formulario.
 */
function getMembresiasSelectorPagos(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT m.id, m.fecha_inicio, m.fecha_fin,
               CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre,
               p.nombre AS plan_nombre, p.precio AS plan_precio
        FROM membresias m
        JOIN clientes c ON m.cliente_id = c.id
        JOIN planes   p ON m.plan_id   = p.id
        ORDER BY c.nombre ASC
    ");
    return $stmt->fetchAll();
}

function createPago(PDO $pdo, array $d): bool
{
    // cliente_id viene de la membresía
    $mem = $pdo->prepare("SELECT cliente_id FROM membresias WHERE id = :id");
    $mem->execute([':id' => (int)$d['membresia_id']]);
    $clienteId = (int)($mem->fetchColumn() ?: 0);

    $stmt = $pdo->prepare("
        INSERT INTO pagos (membresia_id, cliente_id, monto, fecha_pago, metodo_pago, estado)
        VALUES (:membresia_id, :cliente_id, :monto, :fecha_pago, :metodo_pago, :estado)
    ");
    return $stmt->execute([
        ':membresia_id' => (int)$d['membresia_id'],
        ':cliente_id'   => $clienteId,
        ':monto'        => (float)$d['monto'],
        ':fecha_pago'   => $d['fecha_pago'] ?: date('Y-m-d'),
        ':metodo_pago'  => $d['metodo_pago'] ?? 'efectivo',
        ':estado'       => $d['estado'] ?? 'pagado',
    ]);
}

function updatePago(PDO $pdo, int $id, array $d): bool
{
    $mem = $pdo->prepare("SELECT cliente_id FROM membresias WHERE id = :id");
    $mem->execute([':id' => (int)$d['membresia_id']]);
    $clienteId = (int)($mem->fetchColumn() ?: 0);

    $stmt = $pdo->prepare("
        UPDATE pagos
        SET membresia_id=:membresia_id, cliente_id=:cliente_id, monto=:monto,
            fecha_pago=:fecha_pago, metodo_pago=:metodo_pago, estado=:estado
        WHERE id=:id
    ");
    return $stmt->execute([
        ':membresia_id' => (int)$d['membresia_id'],
        ':cliente_id'   => $clienteId,
        ':monto'        => (float)$d['monto'],
        ':fecha_pago'   => $d['fecha_pago'] ?: date('Y-m-d'),
        ':metodo_pago'  => $d['metodo_pago'] ?? 'efectivo',
        ':estado'       => $d['estado'] ?? 'pagado',
        ':id'           => $id,
    ]);
}

function deletePago(PDO $pdo, int $id): array
{
    $pdo->prepare("DELETE FROM pagos WHERE id = :id")->execute([':id' => $id]);
    return ['ok' => true, 'msg' => 'Pago eliminado correctamente.'];
}

/**
 * Resumen de pagos del mes actual.
 */
function getResumenPagosMes(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT
            COUNT(*) AS total_pagos,
            COALESCE(SUM(CASE WHEN estado='pagado'   THEN monto ELSE 0 END), 0) AS total_cobrado,
            COALESCE(SUM(CASE WHEN estado='pendiente' THEN monto ELSE 0 END), 0) AS total_pendiente
        FROM pagos
        WHERE MONTH(fecha_pago) = MONTH(NOW()) AND YEAR(fecha_pago) = YEAR(NOW())
    ");
    return $stmt->fetch();
}
