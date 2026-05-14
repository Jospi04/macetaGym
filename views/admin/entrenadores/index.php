<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entrenadores — MacetasGym Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <link rel="icon" href="assets/img/icon.jpg">

  <style>
    .search-bar { display:flex; gap:10px; align-items:center; }
    .search-bar input {
      background:var(--bg); border:1px solid var(--border); border-radius:var(--radius);
      padding:8px 14px; font-family:inherit; font-size:13px; color:var(--text);
      outline:none; width:240px; transition:border-color var(--transition);
    }
    .search-bar input:focus { border-color:var(--border-h); }
    .search-bar button {
      background:var(--accent); color:#fff; border:none; padding:8px 16px;
      border-radius:var(--radius); font-family:inherit; font-size:13px;
      font-weight:600; cursor:pointer;
    }
    .trainer-cell { display:flex; align-items:center; gap:12px; }
    .trainer-mini-avatar {
      width:38px; height:38px; border-radius:50%; overflow:hidden;
      background:var(--accent-dim); border:1px solid var(--border-h);
      display:flex; align-items:center; justify-content:center;
      font-size:14px; font-weight:700; color:var(--accent); flex-shrink:0;
    }
    .trainer-mini-avatar img { width:100%; height:100%; object-fit:cover; object-position:top; }
    .trainer-mini-name { font-weight:600; color:var(--text); font-size:13px; }
    .trainer-mini-spec { font-size:11px; color:var(--text-muted); margin-top:1px; }
    .td-actions { display:flex; gap:8px; }
    .btn-edit {
      font-size:12px; padding:5px 12px; border-radius:6px;
      background:rgba(255,255,255,0.05); border:1px solid var(--border);
      color:var(--text-muted); cursor:pointer; transition:all 0.2s; text-decoration:none; font-weight:500;
    }
    .btn-edit:hover { border-color:var(--border-h); color:var(--text); }
    .btn-del {
      font-size:12px; padding:5px 12px; border-radius:6px;
      background:rgba(232,52,42,0.08); border:1px solid rgba(232,52,42,0.2);
      color:#e8342a; cursor:pointer; transition:all 0.2s; text-decoration:none; font-weight:500;
    }
    .btn-del:hover { background:rgba(232,52,42,0.15); }
    .flash { padding:12px 16px; border-radius:var(--radius); font-size:13px; font-weight:500; margin-bottom:20px; border:1px solid; }
    .flash-success { background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.2); color:#34d399; }
    .flash-error   { background:rgba(232,52,42,0.08);  border-color:rgba(232,52,42,0.2);  color:#e8342a; }
  </style>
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
                         onclick="return confirm('Eliminar a <?= htmlspecialchars(addslashes($e['nombre'])) ?>?')">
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
