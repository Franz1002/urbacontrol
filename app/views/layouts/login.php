<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ingresar — <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css">
</head>
<body>
<div id="login-screen">
  <div class="login-card">
    <div class="login-logo">
      <div class="login-logo-icon">🏘️</div>
      <div class="login-logo-text">
        <strong><?= APP_NAME ?></strong>
        <?= URB_NOMBRE ?>
      </div>
    </div>
    <h2 style="font-size:18px;font-weight:600;margin-bottom:5px">Iniciar sesión</h2>
    <p style="font-size:13px;color:var(--text2);margin-bottom:22px"><?= URB_CIUDAD ?></p>
    <?php if(!empty($errorMsg)): ?>
      <div class="alert al-err" style="display:flex">⚠ <?= htmlspecialchars($errorMsg) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= APP_URL ?>/login">
      <div class="field">
        <label>Usuario</label>
        <input type="text" name="usuario" placeholder="nombre.apellido" autocomplete="username" required autofocus>
      </div>
      <div class="field">
        <label>Contraseña</label>
        <input type="password" name="password" placeholder="••••••" autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Entrar al sistema</button>
    </form>

  </div>
</div>
</body>
</html>
