<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — MacetasGym Admin</title>
  <link rel="icon" href="assets/img/icon.jpg">

  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<?php require_once BASE_PATH . '/views/admin/partials/sidebar.php'; ?>

  <!-- CONTENIDO -->
  <div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
      <div>
        <p class="topbar-title">Dashboard</p>
        <p class="topbar-sub">Resumen general del sistema</p>
      </div>
      <div class="topbar-right">
        <span class="topbar-badge"><?= date('d M Y') ?></span>
      </div>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="content">

      <!-- STAT CARDS -->
      <div class="stats-grid">
        <div class="stat-card">
          <p class="stat-label">Clientes activos</p>
          <p class="stat-value"><?= (int)$stats['clientes_activos'] ?></p>
          <p class="stat-hint">Total registrados</p>
        </div>
        <div class="stat-card">
          <p class="stat-label">Membresias vigentes</p>
          <p class="stat-value"><?= (int)$stats['membresias_vigentes'] ?></p>
          <p class="stat-hint">Estado activo</p>
        </div>
        <div class="stat-card">
          <p class="stat-label">Pagos del mes</p>
          <p class="stat-value money"><?= number_format((float)$stats['pagos_mes'], 2) ?></p>
          <p class="stat-hint"><?= date('F Y') ?></p>
        </div>
        <div class="stat-card">
          <p class="stat-label">Entrenadores</p>
          <p class="stat-value"><?= (int)$stats['entrenadores_activos'] ?></p>
          <p class="stat-hint">Activos</p>
        </div>
        <div class="stat-card">
          <p class="stat-label">Solicitudes</p>
          <p class="stat-value"><?= (int)$stats['inscripciones_pendientes'] ?></p>
          <p class="stat-hint">Pendientes de atencion</p>
        </div>
      </div>

      <!-- TABLA: Inscripciones recientes -->
      <div class="panel">
        <div class="panel-header">
          <p class="panel-title">Solicitudes de inscripcion pendientes</p>
          <a href="index.php?page=inscripciones" class="panel-action">Ver todas &rarr;</a>
        </div>
        <div class="table-wrap">
          <?php if (empty($inscripciones_recientes)): ?>
            <div class="empty-state">No hay solicitudes pendientes.</div>
          <?php else: ?>
            <table>
              <thead>
                <tr>
                  <th>Nombre</th>
                  <th>Email</th>
                  <th>Plan</th>
                  <th>Fecha inicio</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($inscripciones_recientes as $ins): ?>
                  <tr>
                    <td style="color:var(--text);font-weight:500;"><?= htmlspecialchars($ins['nombre']) ?></td>
                    <td><?= htmlspecialchars($ins['email']) ?></td>
                    <td><?= htmlspecialchars($ins['plan_nombre'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($ins['fecha_inicio']) ?></td>
                    <td><span class="badge badge-pending">Pendiente</span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      </div>

    </div><!-- /content -->
  </div><!-- /main -->

</body>
</html>
