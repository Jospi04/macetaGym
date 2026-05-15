<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Planes — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title">Planes</p>
      <p class="topbar-sub">Gestion de planes de membresia</p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=planes&action=create" class="btn-admin btn-red">+ Nuevo plan</a>
    </div>
  </div>

  <div class="content">
    <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-header">
        <p class="panel-title">Listado de planes</p>
        <form class="search-bar" method="GET" action="index.php">
          <input type="hidden" name="page" value="planes">
          <input type="text" name="q" placeholder="Buscar plan..."
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          <button type="submit">Buscar</button>
          <?php if (!empty($_GET['q'])): ?>
            <a href="index.php?page=planes" class="btn-edit">Limpiar</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-wrap">
        <?php if (empty($planes)): ?>
          <div class="empty-state">No hay planes registrados.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Duracion</th>
                <th>Entrenador</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($planes as $p): ?>
                <tr>
                  <td style="color:var(--text);font-weight:600;">
                    <?= htmlspecialchars($p['nombre']) ?>
                    <?php if ($p['clases_grupales']): ?>
                      <span class="tag-grupales" style="margin-left:6px;">Grupal</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <span class="price-cell">S/ <?= number_format($p['precio'], 2) ?></span>
                  </td>
                  <td><?= (int)$p['duracion_dias'] ?> dias</td>
                  <td><?= htmlspecialchars($p['entrenador_nombre'] ?? '—') ?></td>
                  <td>
                    <span class="badge <?= $p['estado'] === 'activo' ? 'badge-success' : 'badge-danger' ?>">
                      <?= ucfirst($p['estado']) ?>
                    </span>
                  </td>
                  <td>
                    <div class="td-actions">
                      <a href="index.php?page=planes&action=edit&id=<?= $p['id'] ?>" class="btn-edit">Editar</a>
                      <a href="index.php?page=planes&action=delete&id=<?= $p['id'] ?>"
                         class="btn-del"
                         onclick="confirmAction(event, this.href, 'Eliminar plan <?= htmlspecialchars(addslashes($p['nombre'])) ?>?')">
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
