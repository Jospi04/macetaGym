<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entrenadores — MacetasGym Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <link rel="icon" href="assets/img/icon.jpg">

</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title">Entrenadores</p>
      <p class="topbar-sub">Gestion del equipo de entrenamiento</p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=entrenadores&action=create" class="btn-admin btn-red">+ Nuevo entrenador</a>
    </div>
  </div>

  <div class="content">
    <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-header">
        <p class="panel-title">Listado de entrenadores</p>
        <form class="search-bar" method="GET" action="index.php">
          <input type="hidden" name="page" value="entrenadores">
          <input type="text" name="q" placeholder="Buscar por nombre o especialidad..."
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          <button type="submit">Buscar</button>
          <?php if (!empty($_GET['q'])): ?>
            <a href="index.php?page=entrenadores" class="btn-edit">Limpiar</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-wrap">
        <?php if (empty($entrenadores)): ?>
          <div class="empty-state">No hay entrenadores registrados.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Entrenador</th>
                <th>Telefono</th>
                <th>Email</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($entrenadores as $e): ?>
                <tr>
                  <td>
                    <div class="trainer-cell">
                      <div class="trainer-mini-avatar">
                        <?php if (!empty($e['foto'])): ?>
                          <img src="assets/img/<?= htmlspecialchars($e['foto']) ?>"
                               alt="<?= htmlspecialchars($e['nombre']) ?>"
                               onerror="this.parentElement.textContent='<?= strtoupper(substr($e['nombre'],0,1)) ?>'">
                        <?php else: ?>
                          <?= strtoupper(substr($e['nombre'], 0, 1)) ?>
                        <?php endif; ?>
                      </div>
                      <div>
                        <p class="trainer-mini-name"><?= htmlspecialchars($e['nombre']) ?></p>
                        <p class="trainer-mini-spec"><?= htmlspecialchars($e['especialidad'] ?? '—') ?></p>
                      </div>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($e['telefono'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($e['email'] ?? '—') ?></td>
                  <td>
                    <span class="badge <?= $e['estado'] === 'activo' ? 'badge-success' : 'badge-danger' ?>">
                      <?= ucfirst($e['estado']) ?>
                    </span>
                  </td>
                  <td>
                    <div class="td-actions">
                      <a href="index.php?page=entrenadores&action=edit&id=<?= $e['id'] ?>" class="btn-edit">Editar</a>
                      <a href="index.php?page=entrenadores&action=delete&id=<?= $e['id'] ?>"
                         class="btn-del"
                         onclick="confirmAction(event, this.href, 'Eliminar a <?= htmlspecialchars(addslashes($e['nombre'])) ?>?')">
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
