<?php
// =============================================
//  CONTROLADOR DE AUTENTICACIÓN
// =============================================

require_once BASE_PATH . '/config/database.php';

/**
 * Intenta autenticar al usuario.
 * Retorna true y setea la sesión, o false si falla.
 */
function loginUser(PDO $pdo, string $email, string $password): bool
{
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => trim($email)]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['nombre'];
        $_SESSION['user_rol']  = $user['rol'];
        return true;
    }

    return false;
}

/**
 * Destruye la sesión y redirige al login.
 */
function logout(): void
{
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

/**
 * Middleware: si no está logueado, redirige al login.
 */
function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: index.php?page=login');
        exit;
    }
}

/**
 * Obtiene estadísticas para el dashboard.
 */
function getDashboardStats(PDO $pdo): array
{
    return [
        'clientes_activos'      => $pdo->query("SELECT COUNT(*) FROM clientes WHERE estado = 'activo'")->fetchColumn(),
        'membresias_vigentes'   => $pdo->query("SELECT COUNT(*) FROM membresias WHERE estado = 'activa'")->fetchColumn(),
        'pagos_mes'             => $pdo->query("SELECT COALESCE(SUM(monto),0) FROM pagos WHERE MONTH(fecha_pago)=MONTH(NOW()) AND YEAR(fecha_pago)=YEAR(NOW()) AND estado='pagado'")->fetchColumn(),
        'entrenadores_activos'  => $pdo->query("SELECT COUNT(*) FROM entrenadores WHERE estado = 'activo'")->fetchColumn(),
        'inscripciones_pendientes' => $pdo->query("SELECT COUNT(*) FROM inscripciones_publicas WHERE estado = 'pendiente'")->fetchColumn(),
    ];
}

/**
 * Últimas inscripciones públicas pendientes (máx. 5).
 */
function getInscripcionesPendientes(PDO $pdo): array
{
    $stmt = $pdo->query("
        SELECT i.*, p.nombre AS plan_nombre
        FROM inscripciones_publicas i
        LEFT JOIN planes p ON i.plan_id = p.id
        WHERE i.estado = 'pendiente'
        ORDER BY i.created_at DESC
        LIMIT 5
    ");
    return $stmt->fetchAll();
}
