<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Membresias — MacetasGym Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    .search-bar { display:flex; gap:10px; align-items:center; }
    .search-bar input {
      background:var(--bg); border:1px solid var(--border); border-radius:var(--radius);
      padding:8px 14px; font-family:inherit; font-size:13px; color:var(--text);
      outline:none; width:240px; transition:border-color var(--transition);
    }
    .search-bar input:focus { border-color:var(--border-h); }
    .search-bar button {
      background:var(--accent); color:#fff; border:none; padding:8px 16px;
      border-radius:var(--radius); font-family:inherit; font-size:13px; font-weight:600; cursor:pointer;
    }
    .td-actions { display:flex; gap:8px; }
    .btn-edit {
      font-size:12px; padding:5px 12px; border-radius:6px; background:rgba(255,255,255,0.05);
      border:1px solid var(--border); color:var(--text-muted); cursor:pointer;
      transition:all 0.2s; text-decoration:none; font-weight:500;
    }
    .btn-edit:hover { border-color:var(--border-h); color:var(--text); }
    .btn-del {
      font-size:12px; padding:5px 12px; border-radius:6px; background:rgba(232,52,42,0.08);
      border:1px solid rgba(232,52,42,0.2); color:#e8342a; cursor:pointer;
      transition:all 0.2s; text-decoration:none; font-weight:500;
    }
    .btn-del:hover { background:rgba(232,52,42,0.15); }
    .flash { padding:12px 16px; border-radius:var(--radius); font-size:13px; font-weight:500; margin-bottom:20px; border:1px solid; }
    .flash-success { background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.2); color:#34d399; }
    .flash-error   { background:rgba(232,52,42,0.08);  border-color:rgba(232,52,42,0.2);  color:#e8342a; }
    .badge-warning { color:#f59e0b; background:rgba(245,158,11,0.08); border-color:rgba(245,158,11,0.2); }
    .days-left { font-size:12px; }
    .days-left.ok    { color:#34d399; }
    .days-left.warn  { color:#f59e0b; }
    .days-left.over  { color:#e8342a; }
    .client-cell p   { font-size:13px; font-weight:600; color:var(--text); }
    .client-cell span { font-size:11px; color:var(--text-muted); }
  </style>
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
                         onclick="return confirm('Eliminar esta membresia?')">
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
