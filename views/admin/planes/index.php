<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Planes — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    .search-bar { display:flex; gap:10px; align-items:center; }
    .search-bar input {
      background:var(--bg); border:1px solid var(--border); border-radius:var(--radius);
      padding:8px 14px; font-family:inherit; font-size:13px; color:var(--text);
      outline:none; width:220px; transition:border-color var(--transition);
    }
    .search-bar input:focus { border-color:var(--border-h); }
    .search-bar button {
      background:var(--accent); color:#fff; border:none; padding:8px 16px;
      border-radius:var(--radius); font-family:inherit; font-size:13px; font-weight:600; cursor:pointer;
    }
    .price-cell { font-size:16px; font-weight:700; color:var(--text); }
    .price-cell span { font-size:12px; color:var(--text-muted); font-weight:400; }
    .td-actions { display:flex; gap:8px; }
    .btn-edit {
      font-size:12px; padding:5px 12px; border-radius:6px; background:rgba(255,255,255,0.05);
      border:1px solid var(--border); color:var(--text-muted); cursor:pointer;
      transition:all 0.2s; text-decoration:none; font-weight:500;
    }
    .btn-edit:hover { border-color:var(--border-h); color:var(--text); }
    .btn-del {
      font-size:12px; padding:5px 12px; border-radius:6px; background:rgba(232,52,42,0.08);
      border:1px solid rgba(232,52,42,0.2); color:#e8342a; cursor:pointer;
      transition:all 0.2s; text-decoration:none; font-weight:500;
    }
    .btn-del:hover { background:rgba(232,52,42,0.15); }
    .flash { padding:12px 16px; border-radius:var(--radius); font-size:13px; font-weight:500; margin-bottom:20px; border:1px solid; }
    .flash-success { background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.2); color:#34d399; }
    .flash-error   { background:rgba(232,52,42,0.08);  border-color:rgba(232,52,42,0.2);  color:#e8342a; }
    .tag-grupales {
      font-size:10px; font-weight:600; letter-spacing:0.5px; text-transform:uppercase;
      padding:2px 7px; border-radius:100px; background:rgba(79,110,247,0.1);
      border:1px solid rgba(79,110,247,0.2); color:#7b9ef7;
    }
  </style>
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
                         onclick="return confirm('Eliminar plan <?= htmlspecialchars(addslashes($p['nombre'])) ?>?')">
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
