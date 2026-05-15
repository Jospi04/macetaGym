<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Solicitudes de Inscripcion — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php
  require_once BASE_PATH . '/views/admin/partials/sidebar.php';
  $flash = $_SESSION['flash'] ?? null;
  unset($_SESSION['flash']);

  $stmt = $pdo->query("
    SELECT i.*, p.nombre AS plan_nombre, p.precio AS plan_precio, p.duracion_dias
    FROM inscripciones_publicas i
    LEFT JOIN planes p ON i.plan_id = p.id
    ORDER BY i.created_at DESC
  ");
  $inscripciones = $stmt->fetchAll();

  $pendientes = count(array_filter($inscripciones, fn($r) => $r['estado'] === 'pendiente'));
  $atendidas  = count(array_filter($inscripciones, fn($r) => $r['estado'] === 'atendido'));
  $rechazadas = count(array_filter($inscripciones, fn($r) => $r['estado'] === 'rechazado'));
?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title">Solicitudes de inscripcion</p>
      <p class="topbar-sub">Gestiona las solicitudes recibidas del formulario publico</p>
    </div>
  </div>

  <div class="content">
    <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <div class="mini-stats">
      <div class="mini-stat">
        <p class="mini-stat-label">Pendientes</p>
        <p class="mini-stat-val yellow"><?= $pendientes ?></p>
      </div>
      <div class="mini-stat">
        <p class="mini-stat-label">Atendidas</p>
        <p class="mini-stat-val green"><?= $atendidas ?></p>
      </div>
      <div class="mini-stat">
        <p class="mini-stat-label">Rechazadas</p>
        <p class="mini-stat-val red"><?= $rechazadas ?></p>
      </div>
    </div>

    <div class="panel">
      <div class="panel-header">
        <p class="panel-title">Todas las solicitudes</p>
      </div>
      <div class="table-wrap">
        <?php if (empty($inscripciones)): ?>
          <div class="empty-state">No hay solicitudes registradas.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Solicitante</th>
                <th>Plan solicitado</th>
                <th>Fecha inicio</th>
                <th>Observaciones</th>
                <th>Estado</th>
                <th>Recibida</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($inscripciones as $ins): ?>
                <tr>
                  <td>
                    <div class="contact-cell">
                      <p><?= htmlspecialchars($ins['nombre']) ?></p>
                      <div class="contact-links">
                        <?php if ($ins['email']): ?>
                          <a href="mailto:<?= htmlspecialchars($ins['email']) ?>"
                             class="contact-link link-email">
                            <?= htmlspecialchars($ins['email']) ?>
                          </a>
                        <?php endif; ?>
                        <?php if ($ins['telefono']): ?>
                          <a href="tel:<?= htmlspecialchars($ins['telefono']) ?>"
                             class="contact-link link-phone">
                            <?= htmlspecialchars($ins['telefono']) ?>
                          </a>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>
                  <td>
                    <?= htmlspecialchars($ins['plan_nombre'] ?? '—') ?>
                    <?php if ($ins['plan_precio']): ?>
                      <br><span style="font-size:11px;color:var(--text-dim);">S/ <?= number_format($ins['plan_precio'],2) ?></span>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($ins['fecha_inicio'] ?? '—') ?></td>
                  <td>
                    <span class="obs-cell" title="<?= htmlspecialchars($ins['observaciones'] ?? '') ?>">
                      <?= $ins['observaciones'] ? htmlspecialchars($ins['observaciones']) : '—' ?>
                    </span>
                  </td>
                  <td>
                    <!-- Solo pendiente/rechazado en el dropdown -->
                    <form method="POST" action="index.php?page=inscripciones&action=estado" style="margin:0;">
                      <input type="hidden" name="id" value="<?= $ins['id'] ?>">
                      <select name="estado" class="status-select" onchange="this.form.submit()">
                        <option value="pendiente" <?= $ins['estado']==='pendiente' ? 'selected':'' ?>>Pendiente</option>
                        <option value="rechazado" <?= $ins['estado']==='rechazado' ? 'selected':'' ?>>Rechazado</option>
                        <option value="atendido"  <?= $ins['estado']==='atendido'  ? 'selected':'' ?>>Atendido</option>
                      </select>
                    </form>
                  </td>
                  <td style="font-size:12px;color:var(--text-dim);">
                    <?= substr($ins['created_at'] ?? '', 0, 10) ?>
                  </td>
                  <td>
                    <div class="td-actions">
                      <?php if ($ins['estado'] === 'pendiente'): ?>
                        <!-- Convertir a cliente crea cliente + membresía y lleva al pago -->
                        <a href="index.php?page=inscripciones&action=convertir&id=<?= $ins['id'] ?>"
                           class="btn-convertir">
                          Convertir a cliente
                        </a>
                      <?php endif; ?>
                      <a href="index.php?page=inscripciones&action=delete&id=<?= $ins['id'] ?>" class="btn-del"
                         onclick="confirmAction(event, this.href, 'Estas a punto de eliminar la solicitud de <?= htmlspecialchars(addslashes($ins['nombre'])) ?>. Esta accion no se puede deshacer.')">
                        Eliminar
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>
