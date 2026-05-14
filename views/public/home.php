<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Macetas — Centro de entrenamiento especializado. Planes mensuales, trimestrales y anuales. Entrenadores certificados.">
  <title>Macetas — Centro de Entrenamiento</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="icon" href="assets/img/icon.jpg">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="container">
      <a href="index.php?page=home" class="nav-brand">Macetas<span>Gym</span></a>
      <div class="nav-links">
        <a href="#planes">Planes</a>
        <a href="#horarios">Horarios</a>
        <a href="#entrenadores">Entrenadores</a>
      </div>
      <a href="index.php?page=inscribir" class="nav-cta">Solicitar inscripción</a>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <span class="hero-tag">Centro de entrenamiento</span>
        <h1>El lugar donde <em>los resultados</em> hablan</h1>
        <p>Planes diseñados para cada objetivo, entrenadores certificados y un ambiente que te impulsa a superar tus límites cada día.</p>
        <div class="hero-actions">
          <a href="#planes" class="btn btn-primary btn-lg">Ver planes disponibles</a>
          <a href="index.php?page=inscribir" class="btn btn-outline btn-lg">Solicitar inscripción</a>
        </div>
        <div class="hero-stats">
          <div>
            <span class="hero-stat-num">4+</span>
            <span class="hero-stat-label">Planes disponibles</span>
          </div>
          <div>
            <span class="hero-stat-num">8</span>
            <span class="hero-stat-label">Entrenadores</span>
          </div>
          <div>
            <span class="hero-stat-num">6am</span>
            <span class="hero-stat-label">Apertura diaria</span>
          </div>
        </div>
      </div>

      <div class="hero-visual">
        <div class="hero-glow"></div>
        <div class="hero-ring"></div>
        <div class="hero-img-wrap">
          <img src="assets/img/cbum.jpg"
               alt="Entrenamiento en Macetas Gym"
               onerror="this.style.display='none'">
        </div>
      </div>
    </div>
  </section>

  <?php if (isset($_GET['msg']) && $_GET['msg'] === 'inscripcion_ok'): ?>
  <div class="container" style="padding-top:24px;">
    <div class="alert alert-success">
      Tu solicitud de inscripción fue registrada correctamente. Nos pondremos en contacto contigo pronto.
    </div>
  </div>
  <?php endif; ?>

  <!-- PLANES -->
  <section class="section" id="planes">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Membresías</span>
        <h2 class="section-title">Elige el plan que se adapta a ti</h2>
        <p class="section-sub">Todos los planes incluyen acceso completo a las instalaciones, vestuarios y WiFi.</p>
      </div>

      <?php if (empty($planes)): ?>
        <p style="color: var(--text-muted); font-size:14px;">No hay planes disponibles en este momento.</p>
      <?php else: ?>
        <div class="plans-grid">
          <?php foreach ($planes as $i => $plan): ?>
            <div class="plan-card <?= $i === 2 ? 'featured' : '' ?>">
              <?php if ($i === 2): ?>
                <span class="featured-badge">Más popular</span>
              <?php endif; ?>

              <p class="plan-name"><?= htmlspecialchars($plan['nombre']) ?></p>

              <div class="plan-price">
                <span class="currency">S/</span>
                <span class="amount"><?= number_format($plan['precio'], 2) ?></span>
              </div>

              <p class="plan-duration">
                Duración: <?= (int)$plan['duracion_dias'] ?> días
                <?php if ($plan['clases_grupales']): ?> &middot; Incluye clases grupales<?php endif; ?>
              </p>

              <p class="plan-desc"><?= htmlspecialchars($plan['descripcion']) ?></p>

              <?php if (!empty($plan['beneficios'])): ?>
                <ul class="plan-benefits">
                  <?php foreach (explode(',', $plan['beneficios']) as $b): ?>
                    <li><?= htmlspecialchars(trim($b)) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <?php if (!empty($plan['entrenador_nombre'])): ?>
                <p style="font-size:12px;color:var(--text-dim);margin-bottom:20px;">
                  Entrenador: <?= htmlspecialchars($plan['entrenador_nombre']) ?>
                </p>
              <?php endif; ?>

              <a href="index.php?page=inscribir&plan_id=<?= (int)$plan['id'] ?>"
                 class="btn btn-primary btn-full">
                Solicitar inscripción
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <hr class="divider">

  <!-- HORARIOS -->
  <section class="section" id="horarios">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Horarios</span>
        <h2 class="section-title">Abiertos cuando tú lo necesitas</h2>
      </div>
      <div class="schedule-grid">
        <div class="schedule-card">
          <p class="schedule-day">Lunes — Viernes</p>
          <p class="schedule-time">6:00 am — 10:00 pm</p>
        </div>
        <div class="schedule-card">
          <p class="schedule-day">Sábado</p>
          <p class="schedule-time">7:00 am — 8:00 pm</p>
        </div>
        <div class="schedule-card">
          <p class="schedule-day">Domingo</p>
          <p class="schedule-time">8:00 am — 2:00 pm</p>
        </div>
        <div class="schedule-card">
          <p class="schedule-day">Feriados</p>
          <p class="schedule-time">9:00 am — 1:00 pm</p>
        </div>
      </div>
    </div>
  </section>

  <hr class="divider">

  <!-- ENTRENADORES -->
  <section class="section" id="entrenadores">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Equipo</span>
        <h2 class="section-title">Entrenadores certificados</h2>
        <p class="section-sub">Profesionales dedicados a guiarte en cada etapa de tu proceso.</p>
      </div>

      <?php if (!empty($entrenadores)): ?>
        <div class="trainers-grid">
          <?php foreach ($entrenadores as $t): ?>
            <div class="trainer-card"
                 onclick="openTrainer(this)"
                 data-nombre="<?= htmlspecialchars($t['nombre']) ?>"
                 data-spec="<?= htmlspecialchars($t['especialidad'] ?? '') ?>"
                 data-desc="<?= htmlspecialchars($t['descripcion'] ?? 'Sin descripcion disponible.') ?>"
                 data-foto="<?= !empty($t['foto']) ? 'assets/img/' . htmlspecialchars($t['foto']) : '' ?>">
              <div class="trainer-avatar">
                <?php if (!empty($t['foto'])): ?>
                  <img src="assets/img/<?= htmlspecialchars($t['foto']) ?>"
                       alt="<?= htmlspecialchars($t['nombre']) ?>"
                       onerror="this.parentElement.innerHTML='<?= strtoupper(substr($t['nombre'], 0, 1)) ?>'">
                <?php else: ?>
                  <?= strtoupper(substr($t['nombre'], 0, 1)) ?>
                <?php endif; ?>
              </div>
              <p class="trainer-name"><?= htmlspecialchars($t['nombre']) ?></p>
              <p class="trainer-spec"><?= htmlspecialchars($t['especialidad'] ?? '') ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="footer-inner">
        <span class="footer-brand">Macetas<span>Gym</span></span>
        <div class="footer-links">
          <a href="#planes">Planes</a>
          <a href="#horarios">Horarios</a>
          <a href="index.php?page=login">Administración</a>
        </div>
        <p class="footer-copy">&copy; <?= date('Y') ?> Macetas. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

  <!-- MODAL ENTRENADOR -->
  <div class="modal-overlay" id="trainerModal" onclick="closeOnOverlay(event)">
    <div class="modal">
      <div class="modal-header">
        <div class="modal-avatar" id="modalAvatar"></div>
        <div class="modal-info">
          <p class="modal-name" id="modalName"></p>
          <p class="modal-spec" id="modalSpec"></p>
        </div>
        <button class="modal-close" onclick="closeTrainer()" aria-label="Cerrar">&times;</button>
      </div>
      <div class="modal-body">
        <p class="modal-desc" id="modalDesc"></p>
      </div>
    </div>
  </div>

  <script>
    const modal = document.getElementById('trainerModal');

    function openTrainer(card) {
      const nombre = card.dataset.nombre;
      const spec   = card.dataset.spec;
      const desc   = card.dataset.desc;
      const foto   = card.dataset.foto;
      const inicial = nombre.charAt(0).toUpperCase();

      document.getElementById('modalName').textContent = nombre;
      document.getElementById('modalSpec').textContent = spec;
      document.getElementById('modalDesc').textContent = desc;

      const avatar = document.getElementById('modalAvatar');
      if (foto) {
        avatar.innerHTML = `<img src="${foto}" alt="${nombre}" onerror="this.parentElement.textContent='${inicial}'">`;
      } else {
        avatar.textContent = inicial;
      }

      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeTrainer() {
      modal.classList.remove('active');
      document.body.style.overflow = '';
    }

    function closeOnOverlay(e) {
      if (e.target === modal) closeTrainer();
    }

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') closeTrainer();
    });
  </script>

</body>
</html>
