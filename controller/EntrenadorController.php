<?php
// =============================================
//  CONTROLADOR: Entrenadores
// =============================================

require_once BASE_PATH . '/model/Entrenador.php';

function handleEntrenadorAction(PDO $pdo, string $action): void
{
    switch ($action) {
        case 'index':
            $search      = trim($_GET['q'] ?? '');
            $entrenadores = getAllEntrenadores($pdo, $search);
            $flash        = $_SESSION['flash'] ?? null;
            unset($_SESSION['flash']);
            require_once BASE_PATH . '/views/admin/entrenadores/index.php';
            break;

        case 'create':
            $entrenador = null;
            require_once BASE_PATH . '/views/admin/entrenadores/form.php';
            break;

        case 'store':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=entrenadores'); exit; }
            try {
                createEntrenador($pdo, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Entrenador registrado correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al registrar. Verifica que el email no este duplicado.'];
            }
            header('Location: index.php?page=entrenadores'); exit;

        case 'edit':
            $id         = (int)($_GET['id'] ?? 0);
            $entrenador = getEntrenadorById($pdo, $id);
            if (!$entrenador) { header('Location: index.php?page=entrenadores'); exit; }
            require_once BASE_PATH . '/views/admin/entrenadores/form.php';
            break;

        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=entrenadores'); exit; }
            $id = (int)($_POST['id'] ?? 0);
            try {
                updateEntrenador($pdo, $id, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Entrenador actualizado correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al actualizar. Verifica que el email no este duplicado.'];
            }
            header('Location: index.php?page=entrenadores'); exit;

        case 'delete':
            $id     = (int)($_GET['id'] ?? 0);
            $result = deleteEntrenador($pdo, $id);
            $_SESSION['flash'] = ['type' => $result['ok'] ? 'success' : 'error', 'msg' => $result['msg']];
            header('Location: index.php?page=entrenadores'); exit;

        default:
            header('Location: index.php?page=entrenadores'); exit;
    }
}
