<?php
// =============================================
//  CONTROLADOR: Pagos
// =============================================

require_once BASE_PATH . '/model/Pago.php';

function handlePagoAction(PDO $pdo, string $action): void
{
    switch ($action) {
        case 'index':
            $search  = trim($_GET['q'] ?? '');
            $pagos   = getAllPagos($pdo, $search);
            $resumen = getResumenPagosMes($pdo);
            $flash   = $_SESSION['flash'] ?? null;
            unset($_SESSION['flash']);
            require_once BASE_PATH . '/views/admin/pagos/index.php';
            break;

        case 'create':
            $pago       = null;
            $membresias = getMembresiasSelectorPagos($pdo);
            require_once BASE_PATH . '/views/admin/pagos/form.php';
            break;

        case 'store':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=pagos'); exit; }
            try {
                createPago($pdo, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Pago registrado correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al registrar el pago.'];
            }
            header('Location: index.php?page=pagos'); exit;

        case 'edit':
            $id         = (int)($_GET['id'] ?? 0);
            $pago       = getPagoById($pdo, $id);
            $membresias = getMembresiasSelectorPagos($pdo);
            if (!$pago) { header('Location: index.php?page=pagos'); exit; }
            require_once BASE_PATH . '/views/admin/pagos/form.php';
            break;

        case 'update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php?page=pagos'); exit; }
            $id = (int)($_POST['id'] ?? 0);
            try {
                updatePago($pdo, $id, $_POST);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Pago actualizado correctamente.'];
            } catch (PDOException $e) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Error al actualizar el pago.'];
            }
            header('Location: index.php?page=pagos'); exit;

        case 'delete':
            $id     = (int)($_GET['id'] ?? 0);
            $result = deletePago($pdo, $id);
            $_SESSION['flash'] = ['type' => $result['ok'] ? 'success' : 'error', 'msg' => $result['msg']];
            header('Location: index.php?page=pagos'); exit;

        default:
            header('Location: index.php?page=pagos'); exit;
    }
}
