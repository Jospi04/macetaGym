<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — MacetasGym Admin</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      Macetas<span>Gym</span>
    </div>

    <p class="sidebar-label">General</p>
    <nav class="sidebar-nav">
      <a href="index.php?page=dashboard" class="sidebar-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Dashboard
      </a>
    </nav>

    <p class="sidebar-label">Gestion</p>
    <nav class="sidebar-nav">
      <a href="index.php?page=clientes" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Clientes
      </a>
      <a href="index.php?page=entrenadores" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="5"/><path d="M3 21v-1a9 9 0 0 1 18 0v1"/></svg>
        Entrenadores
      </a>
      <a href="index.php?page=planes" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        Planes
      </a>
      <a href="index.php?page=membresias" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        Membresias
      </a>
      <a href="index.php?page=asistencias" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        Asistencias
      </a>
      <a href="index.php?page=pagos" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        Pagos
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="sidebar-avatar">
          <?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?>
        </div>
        <span class="sidebar-uname"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></span>
        <a href="index.php?page=logout" class="sidebar-logout">Salir</a>
      </div>
    </div>
  </aside>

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
