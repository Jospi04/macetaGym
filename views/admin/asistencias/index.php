<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Asistencias — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    .filters-bar { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
    .filters-bar input[type="date"],
    .filters-bar input[type="text"] {
      background:var(--bg); border:1px solid var(--border); border-radius:var(--radius);
      padding:8px 12px; font-family:inherit; font-size:13px; color:var(--text);
      outline:none; transition:border-color var(--transition);
    }
    .filters-bar input[type="date"]:focus,
    .filters-bar input[type="text"]:focus { border-color:var(--border-h); }
    .filters-bar input[type="text"] { width:200px; }
    .filters-bar button {
      background:var(--accent); color:#fff; border:none; padding:8px 16px;
      border-radius:var(--radius); font-family:inherit; font-size:13px; font-weight:600; cursor:pointer;
    }
    /* Mini stats */
    .mini-stats { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-bottom:24px; }
    .mini-stat { background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius-lg); padding:16px 18px; }
    .mini-stat-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-dim); margin-bottom:8px; }
    .mini-stat-val { font-size:22px; font-weight:800; letter-spacing:-0.8px; color:var(--text); }
    .mini-stat-val.green  { color:#34d399; }
    .mini-stat-val.accent { color:var(--accent); }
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
    .hora-cell { font-size:13px; font-weight:600; color:var(--text); }
    .en-gym-tag {
      font-size:10px; font-weight:600; letter-spacing:0.5px; text-transform:uppercase;
      padding:2px 8px; border-radius:100px; background:rgba(52,211,153,0.10);
      border:1px solid rgba(52,211,153,0.2); color:#34d399;
    }
    .btn-salida {
      font-size:11px; padding:4px 10px; border-radius:6px; background:rgba(245,158,11,0.08);
      border:1px solid rgba(245,158,11,0.2); color:#f59e0b; cursor:pointer;
      text-decoration:none; font-weight:600; white-space:nowrap;
    }
    .client-cell p   { font-size:13px; font-weight:600; color:var(--text); }
    .client-cell span { font-size:11px; color:var(--text-muted); }
  </style>
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title">Asistencias</p>
      <p class="topbar-sub">Control de ingreso y salida de clientes</p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=asistencias&action=create" class="btn-admin btn-red">+ Registrar ingreso</a>
    </div>
  </div>

  <div class="content">
    <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <!-- Stats del dia -->
    <div class="mini-stats">
      <div class="mini-stat">
        <p class="mini-stat-label">Ingresos hoy</p>
        <p class="mini-stat-val"><?= $statsHoy['total_hoy'] ?></p>
      </div>
      <div class="mini-stat">
        <p class="mini-stat-label">En el gym ahora</p>
        <p class="mini-stat-val green"><?= $statsHoy['en_gym'] ?></p>
      </div>
      <div class="mini-stat">
        <p class="mini-stat-label">Total este mes</p>
        <p class="mini-stat-val accent"><?= $statsHoy['total_mes'] ?></p>
      </div>
    </div>

    <div class="panel">
      <div class="panel-header">
        <p class="panel-title">
          Registro de asistencias
          <?php if (!empty($fecha) && $fecha !== date('Y-m-d')): ?>
            — <?= htmlspecialchars($fecha) ?>
          <?php else: ?>
            — Hoy
          <?php endif; ?>
        </p>
        <form class="filters-bar" method="GET" action="index.php">
          <input type="hidden" name="page" value="asistencias">
          <input type="date" name="fecha"
                 value="<?= htmlspecialchars($fecha ?? date('Y-m-d')) ?>">
          <input type="text" name="q" placeholder="Buscar cliente o DNI..."
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          <button type="submit">Filtrar</button>
          <?php if (!empty($_GET['q']) || (isset($_GET['fecha']) && $_GET['fecha'] !== date('Y-m-d'))): ?>
            <a href="index.php?page=asistencias" class="btn-edit">Hoy</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-wrap">
        <?php if (empty($asistencias)): ?>
          <div class="empty-state">No hay asistencias registradas para este dia.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($asistencias as $i => $a): ?>
                <tr>
                  <td style="color:var(--text-dim);"><?= $i + 1 ?></td>
                  <td>
                    <div class="client-cell">
                      <p><?= htmlspecialchars($a['cliente_nombre']) ?></p>
                      <span><?= htmlspecialchars($a['cliente_dni'] ?? '') ?></span>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($a['fecha']) ?></td>
                  <td>
                    <span class="hora-cell"><?= htmlspecialchars($a['hora_entrada'] ?? '—') ?></span>
                  </td>
                  <td>
                    <?php if (empty($a['hora_salida'])): ?>
                      <span class="en-gym-tag">En gym</span>
                    <?php else: ?>
                      <span class="hora-cell"><?= htmlspecialchars($a['hora_salida']) ?></span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="td-actions">
                      <a href="index.php?page=asistencias&action=edit&id=<?= $a['id'] ?>" class="btn-edit">Editar</a>
                      <a href="index.php?page=asistencias&action=delete&id=<?= $a['id'] ?>"
                         class="btn-del"
                         onclick="return confirm('Eliminar esta asistencia?')">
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
