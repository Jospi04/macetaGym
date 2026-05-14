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
                header('Location: index.php?page=home&msg=inscripcion_ok');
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

    default:
        http_response_code(404);
        echo '<h1 style="font-family:sans-serif;color:#fff;background:#0b0b13;padding:40px;margin:0;">404 — Página no encontrada</h1>';
}
