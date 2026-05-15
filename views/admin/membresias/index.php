<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Membresias — MacetasGym Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title">Membresias</p>
      <p class="topbar-sub">Control de membresias activas y vencidas</p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=membresias&action=create" class="btn-admin btn-red">+ Nueva membresia</a>
    </div>
  </div>

  <div class="content">
    <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-header">
        <p class="panel-title">Listado de membresias</p>
        <form class="search-bar" method="GET" action="index.php">
          <input type="hidden" name="page" value="membresias">
          <input type="text" name="q" placeholder="Buscar cliente, DNI o plan..."
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          <button type="submit">Buscar</button>
          <?php if (!empty($_GET['q'])): ?>
            <a href="index.php?page=membresias" class="btn-edit">Limpiar</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-wrap">
        <?php if (empty($membresias)): ?>
          <div class="empty-state">No hay membresias registradas.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Cliente</th>
                <th>Plan</th>
                <th>Inicio</th>
                <th>Vencimiento</th>
                <th>Dias restantes</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($membresias as $m):
                $diasRestantes = (int)((strtotime($m['fecha_fin']) - time()) / 86400);
              ?>
                <tr>
                  <td>
                    <div class="client-cell">
                      <p><?= htmlspecialchars($m['cliente_nombre']) ?></p>
                      <span><?= htmlspecialchars($m['cliente_dni'] ?? '') ?></span>
                    </div>
                  </td>
                  <td style="color:var(--text);font-weight:500;"><?= htmlspecialchars($m['plan_nombre']) ?></td>
                  <td><?= htmlspecialchars($m['fecha_inicio']) ?></td>
                  <td><?= htmlspecialchars($m['fecha_fin']) ?></td>
                  <td>
                    <?php if ($m['estado'] === 'activa'): ?>
                      <span class="days-left <?= $diasRestantes > 7 ? 'ok' : ($diasRestantes > 0 ? 'warn' : 'over') ?>">
                        <?= $diasRestantes > 0 ? "{$diasRestantes} dias" : 'Hoy vence' ?>
                      </span>
                    <?php else: ?>
                      <span style="color:var(--text-dim);font-size:12px;">—</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php
                      $badgeClass = match($m['estado']) {
                        'activa'    => 'badge-success',
                        'vencida'   => 'badge-danger',
                        'cancelada' => 'badge-warning',
                        default     => 'badge-pending',
                      };
                    ?>
                    <span class="badge <?= $badgeClass ?>">
                      <?= ucfirst($m['estado']) ?>
                    </span>
                  </td>
                  <td>
                    <div class="td-actions">
                      <a href="index.php?page=membresias&action=edit&id=<?= $m['id'] ?>" class="btn-edit">Editar</a>
                      <a href="index.php?page=membresias&action=delete&id=<?= $m['id'] ?>"
                         class="btn-del"
                         onclick="confirmAction(event, this.href, 'Eliminar esta membresia?')">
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
