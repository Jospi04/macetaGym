<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $membresia ? 'Editar' : 'Nueva' ?> Membresia — MacetasGym Admin</title>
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
    .info-box {
      background:var(--accent-dim); border:1px solid rgba(232,52,42,0.2);
      border-radius:var(--radius); padding:12px 16px; font-size:13px;
      color:var(--text-muted); margin-bottom:24px;
    }
    .info-box strong { color:var(--accent); }
    .hint { font-size:11px; color:var(--text-dim); margin-top:4px; }
  </style>
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title"><?= $membresia ? 'Editar membresia' : 'Nueva membresia' ?></p>
      <p class="topbar-sub"><?= $membresia ? htmlspecialchars($membresia['cliente_nombre'] . ' — ' . $membresia['plan_nombre']) : 'Asigna un plan a un cliente' ?></p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=membresias" class="btn-admin btn-ghost">&larr; Volver</a>
    </div>
  </div>

  <div class="content">
    <div class="panel">
      <div class="panel-header">
        <p class="panel-title"><?= $membresia ? 'Datos de la membresia' : 'Registrar membresia' ?></p>
      </div>
      <div style="padding:28px;">

        <div class="info-box">
          La <strong>fecha de vencimiento</strong> se calcula automaticamente segun la duracion del plan seleccionado.
        </div>

        <?php
          $action = $membresia ? 'update' : 'store';
          $v      = $membresia ?? $_POST;
        ?>
        <form method="POST" action="index.php?page=membresias&action=<?= $action ?>" class="form-admin">
          <?php if ($membresia): ?>
            <input type="hidden" name="id" value="<?= (int)$membresia['id'] ?>">
          <?php endif; ?>

          <div class="form-row-2">
            <div class="form-group">
              <label for="cliente_id">Cliente *</label>
              <select id="cliente_id" name="cliente_id" required>
                <option value="">Seleccionar cliente</option>
                <?php foreach ($clientes as $c): ?>
                  <option value="<?= $c['id'] ?>"
                    <?= isset($v['cliente_id']) && $v['cliente_id'] == $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nombre'] . ' ' . $c['apellido']) ?>
                    <?php if ($c['dni']): ?> — <?= htmlspecialchars($c['dni']) ?><?php endif; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label for="plan_id">Plan *</label>
              <select id="plan_id" name="plan_id" required>
                <option value="">Seleccionar plan</option>
                <?php foreach ($planes as $p): ?>
                  <option value="<?= $p['id'] ?>"
                    data-dias="<?= (int)$p['duracion_dias'] ?>"
                    <?= isset($v['plan_id']) && $v['plan_id'] == $p['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nombre']) ?> — S/ <?= number_format($p['precio'], 2) ?>
                    (<?= $p['duracion_dias'] ?> dias)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="fecha_inicio">Fecha de inicio *</label>
              <input type="date" id="fecha_inicio" name="fecha_inicio"
                     value="<?= htmlspecialchars($v['fecha_inicio'] ?? date('Y-m-d')) ?>"
                     min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
              <label for="fecha_fin_preview">Fecha de vencimiento</label>
              <input type="text" id="fecha_fin_preview" readonly
                     style="color:var(--accent);font-weight:600;cursor:default;"
                     placeholder="Se calcula al seleccionar plan y fecha">
              <p class="hint">Calculada automaticamente desde la duracion del plan.</p>
            </div>
          </div>

          <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
              <option value="activa"    <?= ($v['estado'] ?? 'activa') === 'activa'    ? 'selected' : '' ?>>Activa</option>
              <option value="vencida"   <?= ($v['estado'] ?? '') === 'vencida'   ? 'selected' : '' ?>>Vencida</option>
              <option value="cancelada" <?= ($v['estado'] ?? '') === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
            </select>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-admin btn-red">
              <?= $membresia ? 'Guardar cambios' : 'Registrar membresia' ?>
            </button>
            <a href="index.php?page=membresias" class="btn-admin btn-ghost">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  // Calcula y muestra la fecha de vencimiento en tiempo real
  function calcularFechaFin() {
    const planSel  = document.getElementById('plan_id');
    const fechaInp = document.getElementById('fecha_inicio');
    const preview  = document.getElementById('fecha_fin_preview');

    const option   = planSel.options[planSel.selectedIndex];
    const dias     = parseInt(option?.dataset?.dias || 0);
    const fechaIni = fechaInp.value;

    if (dias && fechaIni) {
      const fin = new Date(fechaIni);
      fin.setDate(fin.getDate() + dias);
      preview.value = fin.toISOString().split('T')[0];
    } else {
      preview.value = '';
    }
  }

  document.getElementById('plan_id').addEventListener('change', calcularFechaFin);
  document.getElementById('fecha_inicio').addEventListener('change', calcularFechaFin);
  calcularFechaFin(); // ejecutar al cargar si hay valores previos
</script>

</body>
</html>
