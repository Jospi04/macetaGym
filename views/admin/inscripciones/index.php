<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Solicitudes de Inscripcion — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    /* Mini stats */
    .mini-stats { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-bottom:24px; }
    .mini-stat { background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius-lg); padding:16px 18px; }
    .mini-stat-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-dim); margin-bottom:8px; }
    .mini-stat-val { font-size:22px; font-weight:800; letter-spacing:-0.8px; color:var(--text); }
    .mini-stat-val.yellow { color:#f59e0b; }
    .mini-stat-val.green  { color:#34d399; }
    .mini-stat-val.red    { color:var(--accent); }
    /* Tabla */
    .contact-cell p    { font-size:13px; font-weight:600; color:var(--text); }
    .contact-cell span { font-size:11px; color:var(--text-muted); }
    .contact-links { display:flex; gap:8px; margin-top:4px; }
    .contact-link {
      font-size:11px; font-weight:500; padding:2px 8px; border-radius:6px;
      text-decoration:none; transition:opacity 0.2s;
    }
    .contact-link:hover { opacity:0.75; }
    .link-email  { background:rgba(79,110,247,0.10); border:1px solid rgba(79,110,247,0.2); color:#7b9ef7; }
    .link-phone  { background:rgba(52,211,153,0.10); border:1px solid rgba(52,211,153,0.2); color:#34d399; }
    .status-select {
      background:var(--bg); border:1px solid var(--border); border-radius:6px;
      padding:4px 8px; font-family:inherit; font-size:12px; color:var(--text);
      outline:none; cursor:pointer; appearance:none;
    }
    .status-select:focus { border-color:var(--border-h); }
    .flash { padding:12px 16px; border-radius:var(--radius); font-size:13px; font-weight:500; margin-bottom:20px; border:1px solid; }
    .flash-success { background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.2); color:#34d399; }
    .flash-error   { background:rgba(232,52,42,0.08);  border-color:rgba(232,52,42,0.2);  color:#e8342a; }
    .btn-del {
      font-size:12px; padding:5px 12px; border-radius:6px; background:rgba(232,52,42,0.08);
      border:1px solid rgba(232,52,42,0.2); color:#e8342a; cursor:pointer;
      transition:all 0.2s; text-decoration:none; font-weight:500;
    }
    .btn-del:hover { background:rgba(232,52,42,0.15); }
    .obs-cell { font-size:12px; color:var(--text-muted); max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

    /* Modal de confirmacion custom */
    .confirm-overlay {
      position:fixed; inset:0; background:rgba(0,0,0,0.7); backdrop-filter:blur(4px);
      z-index:300; display:flex; align-items:center; justify-content:center;
      opacity:0; visibility:hidden; transition:opacity 0.2s, visibility 0.2s;
    }
    .confirm-overlay.active { opacity:1; visibility:visible; }
    .confirm-box {
      background:#1a1512; border:1px solid var(--border-h); border-radius:14px;
      padding:28px 32px; max-width:380px; width:100%; transform:translateY(12px);
      transition:transform 0.2s;
    }
    .confirm-overlay.active .confirm-box { transform:translateY(0); }
    .confirm-title { font-size:15px; font-weight:700; color:var(--text); margin-bottom:8px; }
    .confirm-msg   { font-size:13px; color:var(--text-muted); margin-bottom:24px; line-height:1.6; }
    .confirm-actions { display:flex; gap:10px; justify-content:flex-end; }
    .confirm-cancel {
      padding:8px 16px; border-radius:8px; font-size:13px; font-weight:500;
      background:transparent; border:1px solid var(--border); color:var(--text-muted);
      cursor:pointer; font-family:inherit;
    }
    .confirm-ok {
      padding:8px 16px; border-radius:8px; font-size:13px; font-weight:600;
      background:var(--accent); border:none; color:#fff; cursor:pointer; font-family:inherit;
    }
    .confirm-ok:hover { background:var(--accent-hover); }
  </style>
</head>
<body>

<?php
  require_once BASE_PATH . '/views/admin/partials/sidebar.php';

  // Cargar datos
  $flash  = $_SESSION['flash'] ?? null;
  unset($_SESSION['flash']);

  $stmt = $pdo->query("
    SELECT i.*, p.nombre AS plan_nombre
    FROM inscripciones_publicas i
    LEFT JOIN planes p ON i.plan_id = p.id
    ORDER BY i.created_at DESC
  ");
  $inscripciones = $stmt->fetchAll();

  // Stats
  $pendientes = count(array_filter($inscripciones, fn($r) => $r['estado'] === 'pendiente'));
  $aprobadas  = count(array_filter($inscripciones, fn($r) => $r['estado'] === 'aprobado'));
  $rechazadas = count(array_filter($inscripciones, fn($r) => $r['estado'] === 'rechazado'));
?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title">Solicitudes de inscripcion</p>
      <p class="topbar-sub">Gestiona las solicitudes recibidas desde el formulario publico</p>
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
        <p class="mini-stat-label">Aprobadas</p>
        <p class="mini-stat-val green"><?= $aprobadas ?></p>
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
                             class="contact-link link-email" target="_blank">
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
                  <td><?= htmlspecialchars($ins['plan_nombre'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($ins['fecha_inicio'] ?? '—') ?></td>
                  <td>
                    <span class="obs-cell" title="<?= htmlspecialchars($ins['observaciones'] ?? '') ?>">
                      <?= htmlspecialchars($ins['observaciones'] ?? '—') ?>
                    </span>
                  </td>
                  <td>
                    <!-- Select de estado inline con auto-submit -->
                    <form method="POST" action="index.php?page=inscripciones&action=estado" style="margin:0;">
                      <input type="hidden" name="id" value="<?= $ins['id'] ?>">
                      <select name="estado" class="status-select" onchange="this.form.submit()">
                        <option value="pendiente"  <?= $ins['estado'] === 'pendiente'  ? 'selected' : '' ?>>Pendiente</option>
                        <option value="aprobado"   <?= $ins['estado'] === 'aprobado'   ? 'selected' : '' ?>>Aprobado</option>
                        <option value="rechazado"  <?= $ins['estado'] === 'rechazado'  ? 'selected' : '' ?>>Rechazado</option>
                      </select>
                    </form>
                  </td>
                  <td style="font-size:12px;color:var(--text-dim);">
                    <?= substr($ins['created_at'] ?? '', 0, 10) ?>
                  </td>
                  <td>
                    <a href="#" class="btn-del"
                       onclick="confirmDelete('index.php?page=inscripciones&action=delete&id=<?= $ins['id'] ?>',
                                '<?= htmlspecialchars(addslashes($ins['nombre'])) ?>')">
                      Eliminar
                    </a>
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

<!-- Modal de confirmacion -->
<div class="confirm-overlay" id="confirmOverlay">
  <div class="confirm-box">
    <p class="confirm-title">Confirmar eliminacion</p>
    <p class="confirm-msg" id="confirmMsg"></p>
    <div class="confirm-actions">
      <button class="confirm-cancel" onclick="closeConfirm()">Cancelar</button>
      <a class="confirm-ok" id="confirmBtn">Eliminar</a>
    </div>
  </div>
</div>

<script>
  function confirmDelete(url, nombre) {
    document.getElementById('confirmMsg').textContent =
      'Estas a punto de eliminar la solicitud de "' + nombre + '". Esta accion no se puede deshacer.';
    document.getElementById('confirmBtn').href = url;
    document.getElementById('confirmOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeConfirm() {
    document.getElementById('confirmOverlay').classList.remove('active');
    document.body.style.overflow = '';
  }
  document.getElementById('confirmOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeConfirm();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeConfirm(); });
</script>

</body>
</html>
