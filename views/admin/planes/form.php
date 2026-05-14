<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $plan ? 'Editar' : 'Nuevo' ?> Plan — MacetasGym Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <link rel="icon" href="assets/img/icon.jpg">

  <style>
    .form-admin { max-width: 700px; }
    .form-admin .form-group { margin-bottom: 18px; }
    .form-admin label {
      display:block; font-size:12px; font-weight:600; text-transform:uppercase;
      letter-spacing:0.6px; color:var(--text-dim); margin-bottom:7px;
    }
    .form-admin input,
    .form-admin select,
    .form-admin textarea {
      width:100%; background:var(--bg); border:1px solid var(--border);
      border-radius:var(--radius); padding:10px 14px; font-family:inherit;
      font-size:13px; color:var(--text); outline:none;
      transition:border-color var(--transition), box-shadow var(--transition);
    }
    .form-admin input:focus,
    .form-admin select:focus,
    .form-admin textarea:focus {
      border-color:var(--border-h); box-shadow:0 0 0 3px rgba(232,52,42,0.08);
    }
    .form-admin textarea { resize:vertical; min-height:80px; }
    .form-admin select {
      appearance:none;
      background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%235a5550' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
      background-repeat:no-repeat; background-position:right 12px center; padding-right:36px;
    }
    .form-row-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .form-row-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; }
    .form-actions { display:flex; gap:12px; margin-top:28px; padding-top:24px; border-top:1px solid var(--border); }
    .checkbox-group { display:flex; align-items:center; gap:10px; padding:10px 14px; background:var(--bg); border:1px solid var(--border); border-radius:var(--radius); cursor:pointer; }
    .checkbox-group input[type="checkbox"] { width:16px; height:16px; accent-color:var(--accent); cursor:pointer; }
    .checkbox-group span { font-size:13px; color:var(--text-muted); }
    .hint { font-size:11px; color:var(--text-dim); margin-top:4px; }
  </style>
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title"><?= $plan ? 'Editar plan' : 'Nuevo plan' ?></p>
      <p class="topbar-sub"><?= $plan ? htmlspecialchars($plan['nombre']) : 'Completa los datos del plan' ?></p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=planes" class="btn-admin btn-ghost">&larr; Volver</a>
    </div>
  </div>

  <div class="content">
    <div class="panel">
      <div class="panel-header">
        <p class="panel-title"><?= $plan ? 'Datos del plan' : 'Crear nuevo plan' ?></p>
      </div>
      <div style="padding:28px;">
        <?php
          $action = $plan ? 'update' : 'store';
          $v      = $plan ?? $_POST;
        ?>
        <form method="POST" action="index.php?page=planes&action=<?= $action ?>" class="form-admin">
          <?php if ($plan): ?>
            <input type="hidden" name="id" value="<?= (int)$plan['id'] ?>">
          <?php endif; ?>

          <div class="form-group">
            <label for="nombre">Nombre del plan *</label>
            <input type="text" id="nombre" name="nombre"
                   value="<?= htmlspecialchars($v['nombre'] ?? '') ?>" required>
          </div>

          <div class="form-group">
            <label for="descripcion">Descripcion</label>
            <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($v['descripcion'] ?? '') ?></textarea>
          </div>

          <div class="form-row-3">
            <div class="form-group">
              <label for="precio">Precio (S/) *</label>
              <input type="number" id="precio" name="precio" step="0.01" min="0"
                     value="<?= htmlspecialchars($v['precio'] ?? '') ?>" required>
            </div>
            <div class="form-group">
              <label for="duracion_dias">Duracion (dias) *</label>
              <input type="number" id="duracion_dias" name="duracion_dias" min="1"
                     value="<?= htmlspecialchars($v['duracion_dias'] ?? '30') ?>" required>
            </div>
            <div class="form-group">
              <label for="estado">Estado</label>
              <select id="estado" name="estado">
                <option value="activo"   <?= ($v['estado'] ?? 'activo') === 'activo'   ? 'selected' : '' ?>>Activo</option>
                <option value="inactivo" <?= ($v['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label for="beneficios">Beneficios</label>
            <input type="text" id="beneficios" name="beneficios"
                   placeholder="Acceso completo, Vestuarios, WiFi"
                   value="<?= htmlspecialchars($v['beneficios'] ?? '') ?>">
            <p class="hint">Separados por coma. Ejemplo: Acceso completo, Vestuarios, WiFi</p>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="entrenador_id">Entrenador asignado</label>
              <select id="entrenador_id" name="entrenador_id">
                <option value="">Sin entrenador asignado</option>
                <?php foreach ($entrenadores as $e): ?>
                  <option value="<?= $e['id'] ?>"
                    <?= isset($v['entrenador_id']) && $v['entrenador_id'] == $e['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($e['nombre']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Opciones</label>
              <label class="checkbox-group">
                <input type="checkbox" name="clases_grupales" value="1"
                  <?= !empty($v['clases_grupales']) ? 'checked' : '' ?>>
                <span>Incluye clases grupales</span>
              </label>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-admin btn-red">
              <?= $plan ? 'Guardar cambios' : 'Crear plan' ?>
            </button>
            <a href="index.php?page=planes" class="btn-admin btn-ghost">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
