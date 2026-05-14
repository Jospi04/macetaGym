<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceso Administrativo — MacetasGym</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="icon" href="assets/img/icon.jpg">

  <style>
    /* Override para centrar el login */
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background:
        radial-gradient(ellipse 50% 60% at 50% 40%, rgba(232,52,42,0.07) 0%, transparent 65%),
        #0e0c0b;
      padding: 24px;
    }
    .login-wrap { width: 100%; max-width: 400px; }
    .login-brand {
      text-align: center;
      margin-bottom: 32px;
    }
    .login-brand-name {
      font-size: 22px;
      font-weight: 800;
      letter-spacing: -0.5px;
    }
    .login-brand-name span { color: #e8342a; }
    .login-brand-sub {
      font-size: 12px;
      color: #5a5550;
      margin-top: 4px;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-weight: 600;
    }
    .login-card {
      background: #151210;
      border: 1px solid rgba(255,255,255,0.07);
      border-radius: 16px;
      padding: 36px 32px;
    }
    .login-card h2 {
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 4px;
    }
    .login-card p {
      font-size: 13px;
      color: #9a9590;
      margin-bottom: 28px;
    }
    .login-back {
      text-align: center;
      margin-top: 20px;
      font-size: 12px;
      color: #5a5550;
    }
    .login-back a {
      color: #9a9590;
      transition: color 0.2s;
    }
    .login-back a:hover { color: #f5f3f0; }
  </style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-brand">
      <p class="login-brand-name">Macetas<span>Gym</span></p>
      <p class="login-brand-sub">Panel Administrativo</p>
    </div>

    <div class="login-card">
      <h2>Iniciar sesión</h2>
      <p>Ingresa tus credenciales para acceder al panel.</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="index.php?page=login">
        <div class="form-group">
          <label for="email">Correo electrónico</label>
          <input type="email" id="email" name="email"
                 placeholder="admin@gym.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 required autofocus>
        </div>
        <div class="form-group">
          <label for="password">Contraseña</label>
          <input type="password" id="password" name="password"
                 placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:8px;">
          Ingresar
        </button>
      </form>
    </div>

    <div class="login-back">
      <a href="index.php?page=home">&larr; Volver al sitio</a>
    </div>
  </div>
</body>
</html>
