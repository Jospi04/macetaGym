<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pago ? 'Editar' : 'Nuevo' ?> Pago — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    .form-admin { max-width: 700px; }
    .form-admin .form-group { margin-bottom: 18px; }
    .form-admin label {
      display:block; font-size:12px; font-weight:600; text-transform:uppercase;
      letter-spacing:0.6px; color:var(--text-dim); margin-bottom:7px;
    }
    .form-admin input,
    .form-admin select {
      width:100%; background:var(--bg); border:1px solid var(--border);
      border-radius:var(--radius); padding:10px 14px; font-family:inherit;
      font-size:13px; color:var(--text); outline:none;
      transition:border-color var(--transition), box-shadow var(--transition);
    }
    .form-admin input:focus,
    .form-admin select:focus {
      border-color:var(--border-h); box-shadow:0 0 0 3px rgba(232,52,42,0.08);
    }
    .form-admin select {
      appearance:none;
      background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%235a5550' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
      background-repeat:no-repeat; background-position:right 12px center; padding-right:36px;
    }
    .form-row-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .form-actions { display:flex; gap:12px; margin-top:28px; padding-top:24px; border-top:1px solid var(--border); }
    .hint { font-size:11px; color:var(--text-dim); margin-top:4px; }
    .membresia-info {
      background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius);
      padding:12px 14px; margin-top:8px; font-size:12px; color:var(--text-muted);
      display:none;
    }
    .membresia-info.visible { display:block; }
    .membresia-info strong { color:var(--text); }
  </style>
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title"><?= $pago ? 'Editar pago' : 'Registrar pago' ?></p>
      <p class="topbar-sub"><?= $pago ? htmlspecialchars($pago['cliente_nombre'] . ' — S/ ' . number_format($pago['monto'], 2)) : 'Registra el pago de una membresia' ?></p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=pagos" class="btn-admin btn-ghost">&larr; Volver</a>
    </div>
  </div>

  <div class="content">
    <div class="panel">
      <div class="panel-header">
        <p class="panel-title"><?= $pago ? 'Datos del pago' : 'Nuevo pago' ?></p>
      </div>
      <div style="padding:28px;">
        <?php
          $action = $pago ? 'update' : 'store';
          $v      = $pago ?? $_POST;

          // Preparar datos de membresías para JS
          $membresiaData = [];
          foreach ($membresias as $mb) {
              $membresiaData[$mb['id']] = [
                  'cliente' => $mb['cliente_nombre'],
                  'plan'    => $mb['plan_nombre'],
                  'precio'  => $mb['plan_precio'],
                  'inicio'  => $mb['fecha_inicio'],
                  'fin'     => $mb['fecha_fin'],
              ];
          }
        ?>

        <form method="POST" action="index.php?page=pagos&action=<?= $action ?>" class="form-admin">
          <?php if ($pago): ?>
            <input type="hidden" name="id" value="<?= (int)$pago['id'] ?>">
          <?php endif; ?>

          <div class="form-group">
            <label for="membresia_id">Membresia *</label>
            <select id="membresia_id" name="membresia_id" required onchange="onMembresiaChange(this)">
              <option value="">Seleccionar membresia</option>
              <?php foreach ($membresias as $mb): ?>
                <option value="<?= $mb['id'] ?>"
                  data-precio="<?= $mb['plan_precio'] ?>"
                  <?= isset($v['membresia_id']) && $v['membresia_id'] == $mb['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($mb['cliente_nombre']) ?> —
                  <?= htmlspecialchars($mb['plan_nombre']) ?>
                  (vence: <?= $mb['fecha_fin'] ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <div class="membresia-info" id="membresiaInfo"></div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="monto">Monto (S/) *</label>
              <input type="number" id="monto" name="monto" step="0.01" min="0"
                     value="<?= htmlspecialchars($v['monto'] ?? '') ?>" required>
              <p class="hint">Se carga automaticamente con el precio del plan.</p>
            </div>
            <div class="form-group">
              <label for="fecha_pago">Fecha de pago *</label>
              <input type="date" id="fecha_pago" name="fecha_pago"
                     value="<?= htmlspecialchars($v['fecha_pago'] ?? date('Y-m-d')) ?>" required>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="metodo_pago">Metodo de pago</label>
              <select id="metodo_pago" name="metodo_pago">
                <?php foreach (['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia', 'yape' => 'Yape'] as $val => $label): ?>
                  <option value="<?= $val ?>" <?= ($v['metodo_pago'] ?? 'efectivo') === $val ? 'selected' : '' ?>>
                    <?= $label ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label for="estado">Estado</label>
              <select id="estado" name="estado">
                <option value="pagado"    <?= ($v['estado'] ?? 'pagado') === 'pagado'    ? 'selected' : '' ?>>Pagado</option>
                <option value="pendiente" <?= ($v['estado'] ?? '') === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                <option value="anulado"   <?= ($v['estado'] ?? '') === 'anulado'   ? 'selected' : '' ?>>Anulado</option>
              </select>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-admin btn-red">
              <?= $pago ? 'Guardar cambios' : 'Registrar pago' ?>
            </button>
            <a href="index.php?page=pagos" class="btn-admin btn-ghost">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  const membresiaData = <?= json_encode($membresiaData) ?>;

  function onMembresiaChange(sel) {
    const id     = sel.value;
    const info   = document.getElementById('membresiaInfo');
    const monto  = document.getElementById('monto');

    if (!id || !membresiaData[id]) {
      info.classList.remove('visible');
      return;
    }

    const d = membresiaData[id];
    info.classList.add('visible');
    info.innerHTML = `
      <strong>${d.cliente}</strong> — ${d.plan}<br>
      Vigencia: ${d.inicio} al ${d.fin}
    `;
    monto.value = parseFloat(d.precio).toFixed(2);
  }

  // Al cargar en modo edición
  const sel = document.getElementById('membresia_id');
  if (sel.value) onMembresiaChange(sel);
</script>

</body>
</html>
