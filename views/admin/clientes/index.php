<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clientes — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">

  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    .search-bar { display:flex; gap:10px; align-items:center; }
    .search-bar input {
      background: var(--bg); border: 1px solid var(--border);
      border-radius: var(--radius); padding: 8px 14px;
      font-family: inherit; font-size: 13px; color: var(--text);
      outline: none; width: 240px;
      transition: border-color var(--transition);
    }
    .search-bar input:focus { border-color: var(--border-h); }
    .search-bar button {
      background: var(--accent); color: #fff; border: none;
      padding: 8px 16px; border-radius: var(--radius);
      font-family: inherit; font-size: 13px; font-weight: 600;
      cursor: pointer; transition: background var(--transition);
    }
    .search-bar button:hover { background: var(--accent-hover); }
    .td-name { color: var(--text) !important; font-weight: 600 !important; }
    .td-actions { display:flex; gap:8px; }
    .btn-edit {
      font-size:12px; padding:5px 12px; border-radius:6px;
      background: rgba(255,255,255,0.05); border: 1px solid var(--border);
      color: var(--text-muted); cursor:pointer; transition: all 0.2s;
      text-decoration: none; font-weight:500;
    }
    .btn-edit:hover { border-color:var(--border-h); color:var(--text); }
    .btn-del {
      font-size:12px; padding:5px 12px; border-radius:6px;
      background: rgba(232,52,42,0.08); border: 1px solid rgba(232,52,42,0.2);
      color: #e8342a; cursor:pointer; transition: all 0.2s;
      text-decoration: none; font-weight:500;
    }
    .btn-del:hover { background: rgba(232,52,42,0.15); }
    .flash { padding:12px 16px; border-radius:var(--radius); font-size:13px;
             font-weight:500; margin-bottom:20px; border:1px solid; }
    .flash-success { background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.2); color:#34d399; }
    .flash-error   { background:rgba(232,52,42,0.08);  border-color:rgba(232,52,42,0.2);  color:#e8342a; }
  </style>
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
                         onclick="return confirm('Eliminar a <?= htmlspecialchars(addslashes($c['nombre'] . ' ' . $c['apellido'])) ?>?')">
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
