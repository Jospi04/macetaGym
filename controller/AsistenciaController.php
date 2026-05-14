<?php
// =============================================
//  CONTROLADOR: Asistencias
// =============================================

require_once BASE_PATH . '/model/Asistencia.php';
require_once BASE_PATH . '/model/Cliente.php';

function handleAsistenciaAction(PDO $pdo, string $action): void
{
    switch ($action) {
        case 'index':
            $fecha       = $_GET['fecha'] ?? date('Y-m-d');
            $search      = trim($_GET['q'] ?? '');
            $asistencias = getAllAsistencias($pdo, $fecha, $search);
            $statsHoy    = getStatsHoy($pdo);
            $flash       = $_SESSION['flash'] ?? null;
            unset($_SESSION['flash']);
            require_once BASE_PATH . '/views/admin/asistencias/index.php';
            break;

        case 'create':
            $asistencia = null;
            $clientes   = getAllClientes($pdo);
            require_once BASE_PATH . '/views/admin/asistencias/form.php';
            break;

        case 'store':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=asistencias'); exit; }
            try {
                createAsistencia($pdo, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Asistencia registrada correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al registrar la asistencia.'];
            }
            header('Location: index.php?page=asistencias'); exit;

        case 'edit':
            $id         = (int)($_GET['id'] ?? 0);
            $asistencia = getAsistenciaById($pdo, $id);
            $clientes   = getAllClientes($pdo);
            if (!$asistencia) { header('Location: index.php?page=asistencias'); exit; }
            require_once BASE_PATH . '/views/admin/asistencias/form.php';
            break;

        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=asistencias'); exit; }
            $id = (int)($_POST['id'] ?? 0);
            try {
                updateAsistencia($pdo, $id, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Asistencia actualizada correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al actualizar.'];
            }
            header('Location: index.php?page=asistencias'); exit;

        case 'delete':
            $id = (int)($_GET['id'] ?? 0);
            deleteAsistencia($pdo, $id);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Asistencia eliminada.'];
            header('Location: index.php?page=asistencias'); exit;

        default:
            header('Location: index.php?page=asistencias'); exit;
    }
}
