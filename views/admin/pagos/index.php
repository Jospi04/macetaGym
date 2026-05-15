<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagos — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title">Pagos</p>
      <p class="topbar-sub">Registro y control de pagos de membresias</p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=pagos&action=create" class="btn-admin btn-red">+ Registrar pago</a>
    </div>
  </div>

  <div class="content">
    <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <!-- Mini stats del mes -->
    <div class="mini-stats">
      <div class="mini-stat">
        <p class="mini-stat-label">Pagos este mes</p>
        <p class="mini-stat-val"><?= (int)$resumen['total_pagos'] ?></p>
      </div>
      <div class="mini-stat">
        <p class="mini-stat-label">Total cobrado</p>
        <p class="mini-stat-val green">S/ <?= number_format((float)$resumen['total_cobrado'], 2) ?></p>
      </div>
      <div class="mini-stat">
        <p class="mini-stat-label">Pendiente de cobro</p>
        <p class="mini-stat-val yellow">S/ <?= number_format((float)$resumen['total_pendiente'], 2) ?></p>
      </div>
    </div>

    <div class="panel">
      <div class="panel-header">
        <p class="panel-title">Historial de pagos</p>
        <form class="search-bar" method="GET" action="index.php">
          <input type="hidden" name="page" value="pagos">
          <input type="text" name="q" placeholder="Buscar cliente o plan..."
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          <button type="submit">Buscar</button>
          <?php if (!empty($_GET['q'])): ?>
            <a href="index.php?page=pagos" class="btn-edit">Limpiar</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-wrap">
        <?php if (empty($pagos)): ?>
          <div class="empty-state">No hay pagos registrados.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Cliente</th>
                <th>Plan</th>
                <th>Monto</th>
                <th>Fecha de pago</th>
                <th>Metodo</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pagos as $pg): ?>
                <tr>
                  <td style="color:var(--text);font-weight:600;"><?= htmlspecialchars($pg['cliente_nombre']) ?></td>
                  <td><?= htmlspecialchars($pg['plan_nombre']) ?></td>
                  <td>
                    <span class="monto-cell">
                      <span>S/ </span><?= number_format((float)$pg['monto'], 2) ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($pg['fecha_pago']) ?></td>
                  <td>
                    <span class="metodo-tag metodo-<?= htmlspecialchars($pg['metodo_pago']) ?>">
                      <?= ucfirst($pg['metodo_pago']) ?>
                    </span>
                  </td>
                  <td>
                    <?php
                      $badgeClass = match($pg['estado']) {
                        'pagado'   => 'badge-success',
                        'pendiente'=> 'badge-pending',
                        'anulado'  => 'badge-danger',
                        default    => 'badge-pending',
                      };
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($pg['estado']) ?></span>
                  </td>
                  <td>
                    <div class="td-actions">
                      <a href="index.php?page=pagos&action=edit&id=<?= $pg['id'] ?>" class="btn-edit">Editar</a>
                      <a href="index.php?page=pagos&action=delete&id=<?= $pg['id'] ?>"
                         class="btn-del"
                         onclick="confirmAction(event, this.href, 'Eliminar este pago?')">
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
