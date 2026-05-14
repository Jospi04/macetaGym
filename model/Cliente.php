<?php
// =============================================
//  MODELO: Cliente
// =============================================

/**
 * Lista clientes con búsqueda opcional por nombre, apellido, DNI o email.
 */
function getAllClientes(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = "%{$search}%";
        $stmt = $pdo->prepare("
            SELECT * FROM clientes
            WHERE nombre LIKE :s OR apellido LIKE :s2
               OR dni LIKE :s3 OR email LIKE :s4
            ORDER BY nombre ASC
        ");
        $stmt->execute([':s' => $like, ':s2' => $like, ':s3' => $like, ':s4' => $like]);
    } else {
        $stmt = $pdo->query("SELECT * FROM clientes ORDER BY nombre ASC");
    }
    return $stmt->fetchAll();
}

/**
 * Obtiene un cliente por ID.
 */
function getClienteById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

/**
 * Crea un nuevo cliente.
 */
function createCliente(PDO $pdo, array $d): bool
{
    $stmt = $pdo->prepare("
        INSERT INTO clientes (nombre, apellido, dni, telefono, email, fecha_nac, direccion, estado)
        VALUES (:nombre, :apellido, :dni, :telefono, :email, :fecha_nac, :direccion, :estado)
    ");
    return $stmt->execute([
        ':nombre'    => trim($d['nombre'] ?? ''),
        ':apellido'  => trim($d['apellido'] ?? ''),
        ':dni'       => trim($d['dni'] ?? '') ?: null,
        ':telefono'  => trim($d['telefono'] ?? '') ?: null,
        ':email'     => trim($d['email'] ?? '') ?: null,
        ':fecha_nac' => $d['fecha_nac'] ?: null,
        ':direccion' => trim($d['direccion'] ?? '') ?: null,
        ':estado'    => $d['estado'] ?? 'activo',
    ]);
}

/**
 * Actualiza un cliente existente.
 */
function updateCliente(PDO $pdo, int $id, array $d): bool
{
    $stmt = $pdo->prepare("
        UPDATE clientes
        SET nombre=:nombre, apellido=:apellido, dni=:dni,
            telefono=:telefono, email=:email,
            fecha_nac=:fecha_nac, direccion=:direccion, estado=:estado
        WHERE id=:id
    ");
    return $stmt->execute([
        ':nombre'    => trim($d['nombre'] ?? ''),
        ':apellido'  => trim($d['apellido'] ?? ''),
        ':dni'       => trim($d['dni'] ?? '') ?: null,
        ':telefono'  => trim($d['telefono'] ?? '') ?: null,
        ':email'     => trim($d['email'] ?? '') ?: null,
        ':fecha_nac' => $d['fecha_nac'] ?: null,
        ':direccion' => trim($d['direccion'] ?? '') ?: null,
        ':estado'    => $d['estado'] ?? 'activo',
        ':id'        => $id,
    ]);
}

/**
 * Elimina un cliente (solo si no tiene membresías activas).
 */
function deleteCliente(PDO $pdo, int $id): array
{
    // Verificar membresías asociadas
    $check = $pdo->prepare("SELECT COUNT(*) FROM membresias WHERE cliente_id = :id");
    $check->execute([':id' => $id]);
    if ($check->fetchColumn() > 0) {
        return ['ok' => false, 'msg' => 'No se puede eliminar: el cliente tiene membresias registradas.'];
    }

    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return ['ok' => true, 'msg' => 'Cliente eliminado correctamente.'];
}
