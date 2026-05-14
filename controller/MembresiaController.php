<?php
// =============================================
//  CONTROLADOR: Membresias
// =============================================

require_once BASE_PATH . '/model/Membresia.php';
require_once BASE_PATH . '/model/Cliente.php';
require_once BASE_PATH . '/model/Plan.php';

function handleMembresiaAction(PDO $pdo, string $action): void
{
    // Siempre sincronizar estados vencidos al entrar
    sincronizarEstadoMembresias($pdo);

    switch ($action) {
        case 'index':
            $search    = trim($_GET['q'] ?? '');
            $membresias = getAllMembresias($pdo, $search);
            $flash      = $_SESSION['flash'] ?? null;
            unset($_SESSION['flash']);
            require_once BASE_PATH . '/views/admin/membresias/index.php';
            break;

        case 'create':
            $membresia  = null;
            $clientes   = getAllClientes($pdo);
            $planes     = getAllPlanes($pdo);
            require_once BASE_PATH . '/views/admin/membresias/form.php';
            break;

        case 'store':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=membresias'); exit; }
            try {
                createMembresia($pdo, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Membresia registrada correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al registrar la membresia.'];
            }
            header('Location: index.php?page=membresias'); exit;

        case 'edit':
            $id        = (int)($_GET['id'] ?? 0);
            $membresia = getMembresiaById($pdo, $id);
            $clientes  = getAllClientes($pdo);
            $planes    = getAllPlanes($pdo);
            if (!$membresia) { header('Location: index.php?page=membresias'); exit; }
            require_once BASE_PATH . '/views/admin/membresias/form.php';
            break;

        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=membresias'); exit; }
            $id = (int)($_POST['id'] ?? 0);
            try {
                updateMembresia($pdo, $id, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Membresia actualizada correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al actualizar la membresia.'];
            }
            header('Location: index.php?page=membresias'); exit;

        case 'delete':
            $id     = (int)($_GET['id'] ?? 0);
            $result = deleteMembresia($pdo, $id);
            $_SESSION['flash'] = ['type' => $result['ok'] ? 'success' : 'error', 'msg' => $result['msg']];
            header('Location: index.php?page=membresias'); exit;

        default:
            header('Location: index.php?page=membresias'); exit;
    }
}
