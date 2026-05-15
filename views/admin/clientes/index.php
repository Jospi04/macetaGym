<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clientes — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">

  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title">Clientes</p>
      <p class="topbar-sub">Gestion de clientes registrados</p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=clientes&action=create" class="btn-admin btn-red">+ Nuevo cliente</a>
    </div>
  </div>

  <div class="content">

    <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-header">
        <p class="panel-title">Listado de clientes</p>
        <form class="search-bar" method="GET" action="index.php">
          <input type="hidden" name="page" value="clientes">
          <input type="hidden" name="action" value="index">
          <input type="text" name="q" placeholder="Buscar por nombre, DNI o email..."
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          <button type="submit">Buscar</button>
          <?php if (!empty($_GET['q'])): ?>
            <a href="index.php?page=clientes" class="btn-edit">Limpiar</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-wrap">
        <?php if (empty($clientes)): ?>
          <div class="empty-state">
            <?= !empty($_GET['q']) ? 'No se encontraron resultados para "' . htmlspecialchars($_GET['q']) . '".' : 'No hay clientes registrados aun.' ?>
          </div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Nombre completo</th>
                <th>DNI</th>
                <th>Telefono</th>
                <th>Email</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($clientes as $c): ?>
                <tr>
                  <td><?= (int)$c['id'] ?></td>
                  <td class="td-name"><?= htmlspecialchars($c['nombre'] . ' ' . $c['apellido']) ?></td>
                  <td><?= htmlspecialchars($c['dni'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($c['telefono'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($c['email'] ?? '—') ?></td>
                  <td>
                    <span class="badge <?= $c['estado'] === 'activo' ? 'badge-success' : 'badge-danger' ?>">
                      <?= ucfirst($c['estado']) ?>
                    </span>
                  </td>
                  <td>
                    <div class="td-actions">
                      <a href="index.php?page=clientes&action=edit&id=<?= $c['id'] ?>" class="btn-edit">Editar</a>
                      <a href="index.php?page=clientes&action=delete&id=<?= $c['id'] ?>"
                         class="btn-del"
                         onclick="confirmAction(event, this.href, 'Eliminar a <?= htmlspecialchars(addslashes($c['nombre'] . ' ' . $c['apellido'])) ?>?')">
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
