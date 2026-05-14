<?php
// =============================================
//  MODELO: Entrenador
// =============================================

function getAllEntrenadores(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = "%{$search}%";
        $stmt = $pdo->prepare("SELECT * FROM entrenadores WHERE nombre LIKE :s OR especialidad LIKE :s2 ORDER BY nombre ASC");
        $stmt->execute([':s' => $like, ':s2' => $like]);
    } else {
        $stmt = $pdo->query("SELECT * FROM entrenadores ORDER BY nombre ASC");
    }
    return $stmt->fetchAll();
}

function getEntrenadorById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM entrenadores WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

function createEntrenador(PDO $pdo, array $d): bool
{
    $stmt = $pdo->prepare("
        INSERT INTO entrenadores (nombre, especialidad, descripcion, telefono, email, foto, estado)
        VALUES (:nombre, :especialidad, :descripcion, :telefono, :email, :foto, :estado)
    ");
    return $stmt->execute([
        ':nombre'       => trim($d['nombre'] ?? ''),
        ':especialidad' => trim($d['especialidad'] ?? '') ?: null,
        ':descripcion'  => trim($d['descripcion'] ?? '') ?: null,
        ':telefono'     => trim($d['telefono'] ?? '') ?: null,
        ':email'        => trim($d['email'] ?? '') ?: null,
        ':foto'         => trim($d['foto'] ?? '') ?: null,
        ':estado'       => $d['estado'] ?? 'activo',
    ]);
}

function updateEntrenador(PDO $pdo, int $id, array $d): bool
{
    $stmt = $pdo->prepare("
        UPDATE entrenadores
        SET nombre=:nombre, especialidad=:especialidad, descripcion=:descripcion,
            telefono=:telefono, email=:email, foto=:foto, estado=:estado
        WHERE id=:id
    ");
    return $stmt->execute([
        ':nombre'       => trim($d['nombre'] ?? ''),
        ':especialidad' => trim($d['especialidad'] ?? '') ?: null,
        ':descripcion'  => trim($d['descripcion'] ?? '') ?: null,
        ':telefono'     => trim($d['telefono'] ?? '') ?: null,
        ':email'        => trim($d['email'] ?? '') ?: null,
        ':foto'         => trim($d['foto'] ?? '') ?: null,
        ':estado'       => $d['estado'] ?? 'activo',
        ':id'           => $id,
    ]);
}

function deleteEntrenador(PDO $pdo, int $id): array
{
    $check = $pdo->prepare("SELECT COUNT(*) FROM planes WHERE entrenador_id = :id");
    $check->execute([':id' => $id]);
    if ($check->fetchColumn() > 0) {
        return ['ok' => false, 'msg' => 'No se puede eliminar: el entrenador tiene planes asignados.'];
    }
    $pdo->prepare("DELETE FROM entrenadores WHERE id = :id")->execute([':id' => $id]);
    return ['ok' => true, 'msg' => 'Entrenador eliminado correctamente.'];
}
