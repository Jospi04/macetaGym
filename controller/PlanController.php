<?php
// =============================================
//  CONTROLADOR: Planes
// =============================================

require_once BASE_PATH . '/model/Plan.php';
require_once BASE_PATH . '/model/Entrenador.php';

function handlePlanAction(PDO $pdo, string $action): void
{
    switch ($action) {
        case 'index':
            $search = trim($_GET['q'] ?? '');
            $planes  = getAllPlanes($pdo, $search);
            $flash   = $_SESSION['flash'] ?? null;
            unset($_SESSION['flash']);
            require_once BASE_PATH . '/views/admin/planes/index.php';
            break;

        case 'create':
            $plan        = null;
            $entrenadores = getAllEntrenadores($pdo);
            require_once BASE_PATH . '/views/admin/planes/form.php';
            break;

        case 'store':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=planes'); exit; }
            try {
                createPlan($pdo, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Plan creado correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al crear el plan.'];
            }
            header('Location: index.php?page=planes'); exit;

        case 'edit':
            $id          = (int)($_GET['id'] ?? 0);
            $plan        = getPlanById($pdo, $id);
            $entrenadores = getAllEntrenadores($pdo);
            if (!$plan) { header('Location: index.php?page=planes'); exit; }
            require_once BASE_PATH . '/views/admin/planes/form.php';
            break;

        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=planes'); exit; }
            $id = (int)($_POST['id'] ?? 0);
            try {
                updatePlan($pdo, $id, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Plan actualizado correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al actualizar el plan.'];
            }
            header('Location: index.php?page=planes'); exit;

        case 'delete':
            $id     = (int)($_GET['id'] ?? 0);
            $result = deletePlan($pdo, $id);
            $_SESSION['flash'] = ['type' => $result['ok'] ? 'success' : 'error', 'msg' => $result['msg']];
            header('Location: index.php?page=planes'); exit;

        default:
            header('Location: index.php?page=planes'); exit;
    }
}
