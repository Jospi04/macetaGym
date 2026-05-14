<?php
// =============================================
//  CONTROLADOR: Clientes
// =============================================

require_once BASE_PATH . '/model/Cliente.php';

function handleClienteAction(PDO $pdo, string $action): void
{
    switch ($action) {

        // ── LISTAR ──────────────────────────────
        case 'index':
            $search   = trim($_GET['q'] ?? '');
            $clientes = getAllClientes($pdo, $search);
            $flash    = $_SESSION['flash'] ?? null;
            unset($_SESSION['flash']);
            require_once BASE_PATH . '/views/admin/clientes/index.php';
            break;

        // ── CREAR FORM ──────────────────────────
        case 'create':
            $cliente = null; // nuevo
            $error   = null;
            require_once BASE_PATH . '/views/admin/clientes/form.php';
            break;

        // ── GUARDAR NUEVO ───────────────────────
        case 'store':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?page=clientes'); exit;
            }
            try {
                createCliente($pdo, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Cliente creado correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al crear el cliente. Verifica que el DNI o email no esten duplicados.'];
            }
            header('Location: index.php?page=clientes'); exit;

        // ── EDITAR FORM ─────────────────────────
        case 'edit':
            $id      = (int)($_GET['id'] ?? 0);
            $cliente = getClienteById($pdo, $id);
            $error   = null;
            if (!$cliente) {
                header('Location: index.php?page=clientes'); exit;
            }
            require_once BASE_PATH . '/views/admin/clientes/form.php';
            break;

        // ── ACTUALIZAR ──────────────────────────
        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: index.php?page=clientes'); exit;
            }
            $id = (int)($_POST['id'] ?? 0);
            try {
                updateCliente($pdo, $id, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Cliente actualizado correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al actualizar. Verifica que el DNI o email no esten duplicados.'];
            }
            header('Location: index.php?page=clientes'); exit;

        // ── ELIMINAR ────────────────────────────
        case 'delete':
            $id     = (int)($_GET['id'] ?? 0);
            $result = deleteCliente($pdo, $id);
            $_SESSION['flash'] = [
                'type' => $result['ok'] ? 'success' : 'error',
                'msg'  => $result['msg'],
            ];
            header('Location: index.php?page=clientes'); exit;

        default:
            header('Location: index.php?page=clientes'); exit;
    }
}
