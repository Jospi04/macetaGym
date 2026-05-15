<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Asistencias — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

<div class="main">
  <div class="topbar">
    <div>
      <p class="topbar-title">Asistencias</p>
      <p class="topbar-sub">Control de ingreso y salida de clientes</p>
    </div>
    <div class="topbar-right">
      <a href="index.php?page=asistencias&action=create" class="btn-admin btn-red">+ Registrar ingreso</a>
    </div>
  </div>

  <div class="content">
    <?php if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php endif; ?>

    <!-- Stats del dia -->
    <div class="mini-stats">
      <div class="mini-stat">
        <p class="mini-stat-label">Ingresos hoy</p>
        <p class="mini-stat-val"><?= $statsHoy['total_hoy'] ?></p>
      </div>
      <div class="mini-stat">
        <p class="mini-stat-label">En el gym ahora</p>
        <p class="mini-stat-val green"><?= $statsHoy['en_gym'] ?></p>
      </div>
      <div class="mini-stat">
        <p class="mini-stat-label">Total este mes</p>
        <p class="mini-stat-val accent"><?= $statsHoy['total_mes'] ?></p>
      </div>
    </div>

    <div class="panel">
      <div class="panel-header">
        <p class="panel-title">
          Registro de asistencias
          <?php if (!empty($fecha) && $fecha !== date('Y-m-d')): ?>
            — <?= htmlspecialchars($fecha) ?>
          <?php else: ?>
            — Hoy
          <?php endif; ?>
        </p>
        <form class="filters-bar" method="GET" action="index.php">
          <input type="hidden" name="page" value="asistencias">
          <input type="date" name="fecha"
                 value="<?= htmlspecialchars($fecha ?? date('Y-m-d')) ?>">
          <input type="text" name="q" placeholder="Buscar cliente o DNI..."
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          <button type="submit">Filtrar</button>
          <?php if (!empty($_GET['q']) || (isset($_GET['fecha']) && $_GET['fecha'] !== date('Y-m-d'))): ?>
            <a href="index.php?page=asistencias" class="btn-edit">Hoy</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-wrap">
        <?php if (empty($asistencias)): ?>
          <div class="empty-state">No hay asistencias registradas para este dia.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($asistencias as $i => $a): ?>
                <tr>
                  <td style="color:var(--text-dim);"><?= $i + 1 ?></td>
                  <td>
                    <div class="client-cell">
                      <p><?= htmlspecialchars($a['cliente_nombre']) ?></p>
                      <span><?= htmlspecialchars($a['cliente_dni'] ?? '') ?></span>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($a['fecha']) ?></td>
                  <td>
                    <span class="hora-cell"><?= htmlspecialchars($a['hora_entrada'] ?? '—') ?></span>
                  </td>
                  <td>
                    <?php if (empty($a['hora_salida'])): ?>
                      <span class="en-gym-tag">En gym</span>
                    <?php else: ?>
                      <span class="hora-cell"><?= htmlspecialchars($a['hora_salida']) ?></span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="td-actions">
                      <a href="index.php?page=asistencias&action=edit&id=<?= $a['id'] ?>" class="btn-edit">Editar</a>
                      <a href="index.php?page=asistencias&action=delete&id=<?= $a['id'] ?>"
                         class="btn-del"
                         onclick="confirmAction(event, this.href, 'Eliminar esta asistencia?')">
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
