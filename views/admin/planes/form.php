<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $plan ? 'Editar' : 'Nuevo' ?> Plan — MacetasGym Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <link rel="icon" href="assets/img/icon.jpg">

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
