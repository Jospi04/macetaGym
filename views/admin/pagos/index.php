<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagos — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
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
    /* Mini stats */
    .mini-stats { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-bottom:24px; }
    .mini-stat {
      background:var(--bg-card); border:1px solid var(--border);
      border-radius:var(--radius-lg); padding:16px 18px;
    }
    .mini-stat-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-dim); margin-bottom:8px; }
    .mini-stat-val { font-size:22px; font-weight:800; letter-spacing:-0.8px; color:var(--text); }
    .mini-stat-val.green { color:#34d399; }
    .mini-stat-val.yellow { color:#f59e0b; }
    /* Tabla */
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
    .monto-cell { font-size:15px; font-weight:700; color:var(--text); }
    .monto-cell span { font-size:11px; color:var(--text-muted); font-weight:400; }
    .metodo-tag {
      font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;
      padding:2px 8px; border-radius:100px;
    }
    .metodo-efectivo   { background:rgba(52,211,153,0.08); border:1px solid rgba(52,211,153,0.2); color:#34d399; }
    .metodo-tarjeta    { background:rgba(79,110,247,0.08); border:1px solid rgba(79,110,247,0.2); color:#7b9ef7; }
    .metodo-transferencia { background:rgba(245,158,11,0.08); border:1px solid rgba(245,158,11,0.2); color:#f59e0b; }
    .metodo-yape       { background:rgba(160,68,247,0.08); border:1px solid rgba(160,68,247,0.2); color:#c084fc; }
  </style>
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
                         onclick="return confirm('Eliminar este pago?')">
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
