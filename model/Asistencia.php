<?php
// =============================================
//  MODELO: Asistencia
// =============================================

/**
 * Lista asistencias filtradas por fecha y/o búsqueda de cliente.
 */
function getAllAsistencias(PDO $pdo, string $fecha = '', string $search = ''): array
{
    $sql = "
        SELECT a.*,
               CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre,
               c.dni AS cliente_dni
        FROM asistencias a
        JOIN clientes c ON a.cliente_id = c.id
        WHERE 1=1
    ";
    $params = [];

    if ($fecha !== '') {
        $sql .= " AND a.fecha = :fecha";
        $params[':fecha'] = $fecha;
    }
    if ($search !== '') {
        $like = "%{$search}%";
        $sql .= " AND (c.nombre LIKE :s OR c.apellido LIKE :s2 OR c.dni LIKE :s3)";
        $params[':s'] = $like; $params[':s2'] = $like; $params[':s3'] = $like;
    }

    $sql .= " ORDER BY a.fecha DESC, a.hora_entrada DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getAsistenciaById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("
        SELECT a.*, CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre
        FROM asistencias a
        JOIN clientes c ON a.cliente_id = c.id
        WHERE a.id = :id
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

function createAsistencia(PDO $pdo, array $d): bool
{
    $stmt = $pdo->prepare("
        INSERT INTO asistencias (cliente_id, fecha, hora_entrada, hora_salida)
        VALUES (:cliente_id, :fecha, :hora_entrada, :hora_salida)
    ");
    return $stmt->execute([
        ':cliente_id'   => (int)$d['cliente_id'],
        ':fecha'        => $d['fecha'] ?: date('Y-m-d'),
        ':hora_entrada' => $d['hora_entrada'] ?: null,
        ':hora_salida'  => !empty($d['hora_salida']) ? $d['hora_salida'] : null,
    ]);
}

function updateAsistencia(PDO $pdo, int $id, array $d): bool
{
    $stmt = $pdo->prepare("
        UPDATE asistencias
        SET cliente_id=:cliente_id, fecha=:fecha,
            hora_entrada=:hora_entrada, hora_salida=:hora_salida
        WHERE id=:id
    ");
    return $stmt->execute([
        ':cliente_id'   => (int)$d['cliente_id'],
        ':fecha'        => $d['fecha'] ?: date('Y-m-d'),
        ':hora_entrada' => $d['hora_entrada'] ?: null,
        ':hora_salida'  => !empty($d['hora_salida']) ? $d['hora_salida'] : null,
        ':id'           => $id,
    ]);
}

function deleteAsistencia(PDO $pdo, int $id): void
{
    $pdo->prepare("DELETE FROM asistencias WHERE id = :id")->execute([':id' => $id]);
}

/**
 * Stats del día actual para el topbar.
 */
function getStatsHoy(PDO $pdo): array
{
    $hoy = date('Y-m-d');
    return [
        'total_hoy'  => (int)$pdo->prepare("SELECT COUNT(*) FROM asistencias WHERE fecha = ?")
                            ->execute([$hoy]) ? $pdo->query("SELECT COUNT(*) FROM asistencias WHERE fecha = '$hoy'")->fetchColumn() : 0,
        'en_gym'     => (int)$pdo->query("SELECT COUNT(*) FROM asistencias WHERE fecha = '$hoy' AND hora_salida IS NULL")->fetchColumn(),
        'total_mes'  => (int)$pdo->query("SELECT COUNT(*) FROM asistencias WHERE MONTH(fecha)=MONTH(NOW()) AND YEAR(fecha)=YEAR(NOW())")->fetchColumn(),
    ];
}
