<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Solicita tu inscripción en Macetas. Elige tu plan y fecha de inicio.">
  <title>Solicitar Inscripción — Macetas</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="icon" href="assets/img/icon.jpg">

</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="container">
      <a href="index.php?page=home" class="nav-brand">Macetas<span>Centro de Entrenamiento</span></a>
      <div class="nav-links">
        <a href="index.php?page=home#planes">Planes</a>
        <a href="index.php?page=home#horarios">Horarios</a>
        <a href="index.php?page=home#entrenadores">Entrenadores</a>
      </div>
      <a href="index.php?page=inscribir" class="nav-cta">Solicitar inscripción</a>
    </div>
  </nav>

  <!-- FORMULARIO -->
  <div class="form-page">
    <div class="container">
      <div class="form-card">

        <a href="index.php?page=home" class="form-back">
          &larr; Volver al inicio
        </a>

        <h2>Solicitar inscripción</h2>
        <p class="form-subtitle">Completa el formulario y nos pondremos en contacto contigo para confirmar tu membresía.
        </p>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'ok'): ?>
          <div class="alert alert-success" style="margin-bottom:24px;">
            Tu solicitud fue enviada correctamente. Nos pondremos en contacto contigo pronto para confirmar tu membresía.
          </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
          <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=inscribir">

          <div class="form-row">
            <div class="form-group">
              <label for="nombre">Nombre completo *</label>
              <input type="text" id="nombre" name="nombre" placeholder="Juan Pérez"
                value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
            </div>
            <div class="form-group">
              <label for="email">Correo electrónico *</label>
              <input type="email" id="email" name="email" placeholder="correo@ejemplo.com"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="telefono">Teléfono</label>
              <input type="tel" id="telefono" name="telefono" placeholder="999 000 000"
                value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label for="fecha_inicio">Fecha de inicio deseada *</label>
              <input type="date" id="fecha_inicio" name="fecha_inicio" min="<?= date('Y-m-d') ?>"
                value="<?= htmlspecialchars($_POST['fecha_inicio'] ?? date('Y-m-d')) ?>" required>
            </div>
          </div>

          <div class="form-group">
            <label for="plan_id">Plan deseado *</label>
            <select id="plan_id" name="plan_id" required>
              <option value="">Selecciona un plan</option>
              <?php foreach ($planes as $plan): ?>
                <option value="<?= (int) $plan['id'] ?>" <?= (isset($_GET['plan_id']) && $_GET['plan_id'] == $plan['id']) || (isset($_POST['plan_id']) && $_POST['plan_id'] == $plan['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($plan['nombre']) ?> — S/ <?= number_format($plan['precio'], 2) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones"
              placeholder="Cuéntanos tus objetivos, lesiones previas u otras observaciones..."><?= htmlspecialchars($_POST['observaciones'] ?? '') ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-full btn-lg">
            Enviar solicitud
          </button>

        </form>

      </div>
    </div>
  </div>

</body>

</html>