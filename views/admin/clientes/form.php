<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $cliente ? 'Editar' : 'Nuevo' ?> Cliente — MacetasGym Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <link rel="icon" href="assets/img/icon.jpg">

  <style>
    .form-admin { max-width: 700px; }
    .form-admin .form-group { margin-bottom: 18px; }
    .form-admin label {
      display: block; font-size: 12px; font-weight: 600;
      text-transform: uppercase; letter-spacing: 0.6px;
      color: var(--text-dim); margin-bottom: 7px;
    }
    .form-admin input,
    .form-admin select {
      width: 100%; background: var(--bg);
      border: 1px solid var(--border); border-radius: var(--radius);
      padding: 10px 14px; font-family: inherit; font-size: 13px;
      color: var(--text); outline: none;
      transition: border-color var(--transition), box-shadow var(--transition);
    }
    .form-admin input:focus,
    .form-admin select:focus {
      border-color: var(--border-h);
      box-shadow: 0 0 0 3px rgba(232,52,42,0.08);
    }
    .form-admin select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%235a5550' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
      background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px;
    }
    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-actions { display: flex; gap: 12px; margin-top: 28px; padding-top: 24px; border-top: 1px solid var(--border); }
    .flash { padding:12px 16px; border-radius:var(--radius); font-size:13px;
             font-weight:500; margin-bottom:20px; border:1px solid; }
    .flash-error { background:rgba(232,52,42,0.08); border-color:rgba(232,52,42,0.2); color:#e8342a; }
  </style>
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title"><?= $cliente ? 'Editar cliente' : 'Nuevo cliente' ?></p>
      <p class="topbar-sub"><?= $cliente ? htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']) : 'Completa los datos del nuevo cliente' ?></p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=clientes" class="btn-admin btn-ghost">&larr; Volver</a>
    </div>
  </div>

  <div class="content">
    <?php if (!empty($error)): ?>
      <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-header">
        <p class="panel-title"><?= $cliente ? 'Datos del cliente' : 'Registrar nuevo cliente' ?></p>
      </div>
      <div style="padding: 28px;">

        <?php
          $action = $cliente ? 'update' : 'store';
          $v = $cliente ?? $_POST;  // prefill con datos existentes o POST fallido
        ?>
        <form method="POST"
              action="index.php?page=clientes&action=<?= $action ?>"
              class="form-admin">

          <?php if ($cliente): ?>
            <input type="hidden" name="id" value="<?= (int)$cliente['id'] ?>">
          <?php endif; ?>

          <div class="form-row-2">
            <div class="form-group">
              <label for="nombre">Nombre *</label>
              <input type="text" id="nombre" name="nombre"
                     value="<?= htmlspecialchars($v['nombre'] ?? '') ?>" required>
            </div>
            <div class="form-group">
              <label for="apellido">Apellido *</label>
              <input type="text" id="apellido" name="apellido"
                     value="<?= htmlspecialchars($v['apellido'] ?? '') ?>" required>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="dni">DNI</label>
              <input type="text" id="dni" name="dni" maxlength="20"
                     value="<?= htmlspecialchars($v['dni'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label for="telefono">Telefono</label>
              <input type="tel" id="telefono" name="telefono"
                     value="<?= htmlspecialchars($v['telefono'] ?? '') ?>">
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" name="email"
                     value="<?= htmlspecialchars($v['email'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label for="fecha_nac">Fecha de nacimiento</label>
              <input type="date" id="fecha_nac" name="fecha_nac"
                     value="<?= htmlspecialchars($v['fecha_nac'] ?? '') ?>">
            </div>
          </div>

          <div class="form-group">
            <label for="direccion">Direccion</label>
            <input type="text" id="direccion" name="direccion"
                   value="<?= htmlspecialchars($v['direccion'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
              <option value="activo"   <?= ($v['estado'] ?? 'activo') === 'activo'   ? 'selected' : '' ?>>Activo</option>
              <option value="inactivo" <?= ($v['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
            </select>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-admin btn-red">
              <?= $cliente ? 'Guardar cambios' : 'Registrar cliente' ?>
            </button>
            <a href="index.php?page=clientes" class="btn-admin btn-ghost">Cancelar</a>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
