<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $asistencia ? 'Editar' : 'Registrar' ?> Asistencia — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title"><?= $asistencia ? 'Editar asistencia' : 'Registrar ingreso' ?></p>
      <p class="topbar-sub"><?= $asistencia ? htmlspecialchars($asistencia['cliente_nombre']) : 'Nuevo registro de asistencia' ?></p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=asistencias" class="btn-admin btn-ghost">&larr; Volver</a>
    </div>
  </div>

  <div class="content">
    <div class="panel">
      <div class="panel-header">
        <p class="panel-title"><?= $asistencia ? 'Datos de la asistencia' : 'Registrar asistencia' ?></p>
      </div>
      <div style="padding:28px;">
        <?php
          $action = $asistencia ? 'update' : 'store';
          $v      = $asistencia ?? $_POST;
        ?>
        <form method="POST" action="index.php?page=asistencias&action=<?= $action ?>" class="form-admin">
          <?php if ($asistencia): ?>
            <input type="hidden" name="id" value="<?= (int)$asistencia['id'] ?>">
          <?php endif; ?>

          <div class="form-group">
            <label for="cliente_id">Cliente *</label>
            <select id="cliente_id" name="cliente_id" required>
              <option value="">Seleccionar cliente</option>
              <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>"
                  <?= isset($v['cliente_id']) && $v['cliente_id'] == $c['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($c['nombre'] . ' ' . $c['apellido']) ?>
                  <?php if ($c['dni']): ?>(<?= htmlspecialchars($c['dni']) ?>)<?php endif; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="fecha">Fecha *</label>
            <input type="date" id="fecha" name="fecha"
                   value="<?= htmlspecialchars($v['fecha'] ?? date('Y-m-d')) ?>" required>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="hora_entrada">Hora de entrada</label>
              <input type="time" id="hora_entrada" name="hora_entrada"
                     value="<?= htmlspecialchars($v['hora_entrada'] ?? date('H:i')) ?>">
              <button type="button" class="now-btn" onclick="setNow('hora_entrada')">Ahora</button>
            </div>
            <div class="form-group">
              <label for="hora_salida">Hora de salida</label>
              <input type="time" id="hora_salida" name="hora_salida"
                     value="<?= htmlspecialchars($v['hora_salida'] ?? '') ?>">
              <button type="button" class="now-btn" onclick="setNow('hora_salida')">Ahora</button>
              <p class="hint">Dejar vacio si el cliente no ha salido.</p>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-admin btn-red">
              <?= $asistencia ? 'Guardar cambios' : 'Registrar asistencia' ?>
            </button>
            <a href="index.php?page=asistencias" class="btn-admin btn-ghost">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function setNow(fieldId) {
    const now = new Date();
    const h   = String(now.getHours()).padStart(2, '0');
    const m   = String(now.getMinutes()).padStart(2, '0');
    document.getElementById(fieldId).value = h + ':' + m;
  }
</script>

</body>
</html>
