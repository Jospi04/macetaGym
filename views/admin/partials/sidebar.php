<?php
// Determina el link activo en el sidebar
$currentPage = $_GET['page'] ?? 'dashboard';
?>
<aside class="sidebar">
  <div class="sidebar-brand">
    Macetas<span>Gym</span>
  </div>

  <p class="sidebar-label">General</p>
  <nav class="sidebar-nav">
    <a href="index.php?page=dashboard" class="sidebar-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      Dashboard
    </a>
    <a href="index.php?page=inscripciones" class="sidebar-link <?= $currentPage === 'inscripciones' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
      Solicitudes
    </a>
  </nav>

  <p class="sidebar-label">Gestion</p>
  <nav class="sidebar-nav">
    <a href="index.php?page=clientes" class="sidebar-link <?= $currentPage === 'clientes' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Clientes
    </a>
    <a href="index.php?page=entrenadores" class="sidebar-link <?= $currentPage === 'entrenadores' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="5"/><path d="M3 21v-1a9 9 0 0 1 18 0v1"/></svg>
      Entrenadores
    </a>
    <a href="index.php?page=planes" class="sidebar-link <?= $currentPage === 'planes' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      Planes
    </a>
    <a href="index.php?page=membresias" class="sidebar-link <?= $currentPage === 'membresias' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
      Membresias
    </a>
    <a href="index.php?page=asistencias" class="sidebar-link <?= $currentPage === 'asistencias' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
      Asistencias
    </a>
    <a href="index.php?page=pagos" class="sidebar-link <?= $currentPage === 'pagos' ? 'active' : '' ?>">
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

<!-- Modal global de confirmación -->
<div class="confirm-overlay" id="globalConfirmOverlay">
  <div class="confirm-box">
    <p class="confirm-title">Confirmar accion</p>
    <p class="confirm-msg" id="globalConfirmMsg"></p>
    <div class="confirm-actions">
      <button class="confirm-cancel" onclick="closeGlobalConfirm()">Cancelar</button>
      <a class="confirm-ok" id="globalConfirmBtn">Confirmar</a>
    </div>
  </div>
</div>

<script>
  function confirmAction(e, url, msg) {
    e.preventDefault();
    document.getElementById('globalConfirmMsg').textContent = msg;
    document.getElementById('globalConfirmBtn').href = url;
    document.getElementById('globalConfirmOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeGlobalConfirm() {
    document.getElementById('globalConfirmOverlay').classList.remove('active');
    document.body.style.overflow = '';
  }
  document.getElementById('globalConfirmOverlay').addEventListener('click', ev => {
    if (ev.target === document.getElementById('globalConfirmOverlay')) closeGlobalConfirm();
  });
  document.addEventListener('keydown', ev => { if (ev.key === 'Escape') closeGlobalConfirm(); });
</script>
