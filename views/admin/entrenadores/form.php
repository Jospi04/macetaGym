<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $entrenador ? 'Editar' : 'Nuevo' ?> Entrenador — MacetasGym Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <link rel="icon" href="assets/img/icon.jpg">

</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title"><?= $entrenador ? 'Editar entrenador' : 'Nuevo entrenador' ?></p>
      <p class="topbar-sub"><?= $entrenador ? htmlspecialchars($entrenador['nombre']) : 'Completa los datos del entrenador' ?></p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=entrenadores" class="btn-admin btn-ghost">&larr; Volver</a>
    </div>
  </div>

  <div class="content">
    <div class="panel">
      <div class="panel-header">
        <p class="panel-title"><?= $entrenador ? 'Datos del entrenador' : 'Registrar nuevo entrenador' ?></p>
      </div>
      <div style="padding:28px;">
        <?php
          $action = $entrenador ? 'update' : 'store';
          $v      = $entrenador ?? $_POST;
          $fotoActual = $v['foto'] ?? '';
        ?>

        <?php if ($fotoActual): ?>
          <div class="foto-preview">
            <img src="assets/img/<?= htmlspecialchars($fotoActual) ?>"
                 alt="foto"
                 onerror="this.parentElement.textContent='<?= strtoupper(substr($v['nombre'] ?? 'E', 0, 1)) ?>'">
          </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=entrenadores&action=<?= $action ?>" class="form-admin">
          <?php if ($entrenador): ?>
            <input type="hidden" name="id" value="<?= (int)$entrenador['id'] ?>">
          <?php endif; ?>

          <div class="form-row-2">
            <div class="form-group">
              <label for="nombre">Nombre completo *</label>
              <input type="text" id="nombre" name="nombre"
                     value="<?= htmlspecialchars($v['nombre'] ?? '') ?>" required>
            </div>
            <div class="form-group">
              <label for="especialidad">Especialidad</label>
              <input type="text" id="especialidad" name="especialidad"
                     value="<?= htmlspecialchars($v['especialidad'] ?? '') ?>">
            </div>
          </div>

          <div class="form-group">
            <label for="descripcion">Descripcion</label>
            <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($v['descripcion'] ?? '') ?></textarea>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="telefono">Telefono</label>
              <input type="tel" id="telefono" name="telefono"
                     value="<?= htmlspecialchars($v['telefono'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email"
                     value="<?= htmlspecialchars($v['email'] ?? '') ?>">
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="foto">Nombre de archivo de foto</label>
              <input type="text" id="foto" name="foto" placeholder="entrenador1.jpg"
                     value="<?= htmlspecialchars($v['foto'] ?? '') ?>">
              <p class="hint">Nombre del archivo en assets/img/ (ej: entrenador1.jpg)</p>
            </div>
            <div class="form-group">
              <label for="estado">Estado</label>
              <select id="estado" name="estado">
                <option value="activo"   <?= ($v['estado'] ?? 'activo') === 'activo'   ? 'selected' : '' ?>>Activo</option>
                <option value="inactivo" <?= ($v['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
              </select>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-admin btn-red">
              <?= $entrenador ? 'Guardar cambios' : 'Registrar entrenador' ?>
            </button>
            <a href="index.php?page=entrenadores" class="btn-admin btn-ghost">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
