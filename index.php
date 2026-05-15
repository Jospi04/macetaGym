<?php
// =============================================
//  ROUTER PRINCIPAL — Front Controller
// =============================================

session_start();
define('BASE_PATH', __DIR__);

$page = $_GET['page'] ?? 'home';

// Conexión siempre disponible
require_once BASE_PATH . '/config/database.php';

switch ($page) {

    case 'home':
        require_once BASE_PATH . '/controller/PublicController.php';
        $planes      = getPlanes($pdo);
        $entrenadores = getEntrenadores($pdo);
        require_once BASE_PATH . '/views/public/home.php';
        break;

    case 'inscribir':
        require_once BASE_PATH . '/controller/PublicController.php';
        $error   = null;
        $success = false;
        $planes  = getPlanes($pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                guardarInscripcion($pdo, $_POST);
                header('Location: index.php?page=inscribir&msg=ok');
                exit;
            } catch (Exception $e) {
                $error = 'Ocurrió un error al registrar la solicitud. Intenta nuevamente.';
            }
        }
        require_once BASE_PATH . '/views/public/inscripcion.php';
        break;

    case 'login':
        require_once BASE_PATH . '/controller/AuthController.php';
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (loginUser($pdo, $_POST['email'] ?? '', $_POST['password'] ?? '')) {
                header('Location: index.php?page=dashboard');
                exit;
            }
            $error = 'Correo o contraseña incorrectos.';
        }
        require_once BASE_PATH . '/views/auth/login.php';
        break;

    case 'logout':
        require_once BASE_PATH . '/controller/AuthController.php';
        logout();
        break;

    case 'dashboard':
        require_once BASE_PATH . '/controller/AuthController.php';
        requireLogin();
        $stats                   = getDashboardStats($pdo);
        $inscripciones_recientes = getInscripcionesPendientes($pdo);
        require_once BASE_PATH . '/views/admin/dashboard.php';
        break;

    case 'clientes':
        require_once BASE_PATH . '/controller/AuthController.php';
        requireLogin();
        require_once BASE_PATH . '/controller/ClienteController.php';
        $action = $_GET['action'] ?? 'index';
        handleClienteAction($pdo, $action);
        break;


    case 'entrenadores':
        require_once BASE_PATH . '/controller/AuthController.php';
        requireLogin();
        require_once BASE_PATH . '/controller/EntrenadorController.php';
        $action = $_GET['action'] ?? 'index';
        handleEntrenadorAction($pdo, $action);
        break;

    case 'planes':
        require_once BASE_PATH . '/controller/AuthController.php';
        requireLogin();
        require_once BASE_PATH . '/controller/PlanController.php';
        $action = $_GET['action'] ?? 'index';
        handlePlanAction($pdo, $action);
        break;


    case 'membresias':
        require_once BASE_PATH . '/controller/AuthController.php';
        requireLogin();
        require_once BASE_PATH . '/controller/MembresiaController.php';
        $action = $_GET['action'] ?? 'index';
        handleMembresiaAction($pdo, $action);
        break;


    case 'pagos':
        require_once BASE_PATH . '/controller/AuthController.php';
        requireLogin();
        require_once BASE_PATH . '/controller/PagoController.php';
        $action = $_GET['action'] ?? 'index';
        handlePagoAction($pdo, $action);
        break;


    case 'asistencias':
        require_once BASE_PATH . '/controller/AuthController.php';
        requireLogin();
        require_once BASE_PATH . '/controller/AsistenciaController.php';
        $action = $_GET['action'] ?? 'index';
        handleAsistenciaAction($pdo, $action);
        break;


    case 'inscripciones':
        require_once BASE_PATH . '/controller/AuthController.php';
        requireLogin();
        require_once BASE_PATH . '/model/Cliente.php';
        $action = $_GET['action'] ?? 'index';

        // ── Cambiar estado (pendiente / rechazado / atendido) ────────
        if ($action === 'estado' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $id      = (int)($_POST['id'] ?? 0);
            $estado  = $_POST['estado'] ?? 'pendiente';
            $allowed = ['pendiente', 'atendido', 'rechazado'];
            if ($id && in_array($estado, $allowed)) {
                $pdo->prepare("UPDATE inscripciones_publicas SET estado=:e WHERE id=:id")
                    ->execute([':e' => $estado, ':id' => $id]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Estado actualizado.'];
            }
            header('Location: index.php?page=inscripciones'); exit;
        }

        // ── Eliminar ─────────────────────────────────────────────────
        if ($action === 'delete') {
            $id = (int)($_GET['id'] ?? 0);
            if ($id) {
                $pdo->prepare("DELETE FROM inscripciones_publicas WHERE id = :id")->execute([':id' => $id]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Solicitud eliminada.'];
            }
            header('Location: index.php?page=inscripciones'); exit;
        }

        // ── Convertir a cliente ───────────────────────────────────────
        // Crea cliente + membresía a partir de la inscripción y redirige al formulario de pago
        if ($action === 'convertir') {
            $id  = (int)($_GET['id'] ?? 0);
            $ins = $pdo->prepare("
                SELECT i.*, p.precio, p.duracion_dias
                FROM inscripciones_publicas i
                JOIN planes p ON i.plan_id = p.id
                WHERE i.id = :id
            ");
            $ins->execute([':id' => $id]);
            $ins = $ins->fetch();

            if (!$ins) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Solicitud no encontrada.'];
                header('Location: index.php?page=inscripciones'); exit;
            }

            try {
                // 1. Crear cliente (si ya existe por email, reutilizarlo)
                $existente = $pdo->prepare("SELECT id FROM clientes WHERE email = :email");
                $existente->execute([':email' => $ins['email']]);
                $clienteId = (int)$existente->fetchColumn();

                if (!$clienteId) {
                    // Separar nombre en nombre/apellido
                    $partes   = explode(' ', trim($ins['nombre']), 2);
                    $nombre   = $partes[0];
                    $apellido = $partes[1] ?? '';
                    createCliente($pdo, [
                        'nombre'   => $nombre,
                        'apellido' => $apellido,
                        'email'    => $ins['email'],
                        'telefono' => $ins['telefono'],
                        'estado'   => 'activo',
                    ]);
                    $clienteId = (int)$pdo->lastInsertId();
                }

                // 2. Crear membresía
                $fechaFin = date('Y-m-d', strtotime($ins['fecha_inicio'] . ' + ' . $ins['duracion_dias'] . ' days'));
                $pdo->prepare("
                    INSERT INTO membresias (cliente_id, plan_id, fecha_inicio, fecha_fin, monto, estado)
                    VALUES (:cid, :pid, :fi, :ff, :monto, 'activa')
                ")->execute([
                    ':cid'   => $clienteId,
                    ':pid'   => $ins['plan_id'],
                    ':fi'    => $ins['fecha_inicio'],
                    ':ff'    => $fechaFin,
                    ':monto' => $ins['precio'],
                ]);
                $membresiaId = (int)$pdo->lastInsertId();

                // 3. Marcar inscripción como atendida
                $pdo->prepare("UPDATE inscripciones_publicas SET estado='atendido' WHERE id=:id")
                    ->execute([':id' => $id]);

                // 4. Redirigir al formulario de pago con la membresía pre-seleccionada
                $_SESSION['flash'] = ['type' => 'success', 'msg' => "Cliente y membresia creados. Registra el pago."];
                header("Location: index.php?page=pagos&action=create&membresia_id={$membresiaId}"); exit;

            } catch (Exception $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al convertir la solicitud: ' . $e->getMessage()];
                header('Location: index.php?page=inscripciones'); exit;
            }
        }

        require_once BASE_PATH . '/views/admin/inscripciones/index.php';
        break;

    default:
        http_response_code(404);
        echo '<h1 style="font-family:sans-serif;color:#fff;background:#0b0b13;padding:40px;margin:0;">404 — Página no encontrada</h1>';
}
