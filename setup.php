<?php
// setup.php — Ejecutar UNA SOLA VEZ tras instalar
// http://localhost/urbacontrol/setup.php
// Elimínalo después de usarlo.

require_once __DIR__ . '/includes/config.php';

try {
    $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
    $db  = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die('<p style="font-family:sans-serif;color:red;padding:40px">Error de conexión: '.$e->getMessage().
        '<br><br>Verifica que XAMPP esté corriendo y la base de datos "urbacontrol" exista.</p>');
}

$db->exec("DELETE FROM usuarios");

$usuarios = [
    ['nombre'=>'Administrador','usuario'=>'admin',   'pass'=>'admin','rol'=>'admin']
];
$stmt = $db->prepare("INSERT INTO usuarios (nombre,usuario,password,rol) VALUES (?,?,?,?)");
foreach ($usuarios as $u) {
    $stmt->execute([$u['nombre'],$u['usuario'],password_hash($u['pass'],PASSWORD_BCRYPT),$u['rol']]);
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Setup — UrbaControl</title>
<style>
body{font-family:sans-serif;background:#0d1117;color:#e6edf3;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}
.box{background:#161b22;border:1px solid #30363d;border-radius:10px;padding:36px;max-width:480px;width:90%}
h2{color:#3fb950;margin-bottom:16px}
table{width:100%;border-collapse:collapse;margin:16px 0;font-size:14px}
th{text-align:left;padding:8px;background:#1c2330;font-size:11px;text-transform:uppercase;color:#8b949e}
td{padding:8px;border-bottom:1px solid #21262d;font-family:monospace}
.warn{background:#2b1d0a;border:1px solid #4a3000;color:#d29922;padding:12px 16px;border-radius:6px;font-size:13px;margin-top:16px;line-height:1.6}
a{color:#58a6ff;font-weight:600}
</style></head><body>
<div class="box">
  <h2>✓ Setup completado</h2>
  <p style="color:#8b949e;font-size:13px;margin-bottom:16px">Usuarios creados con contraseñas correctamente hasheadas:</p>
  <table>
    <tr><th>Usuario</th><th>Contraseña</th><th>Rol</th></tr>
    <tr><td>admin</td><td>admin123</td><td>admin</td></tr>
    <tr><td>guardia1</td><td>1234</td><td>guardia</td></tr>
    <tr><td>guardia2</td><td>1234</td><td>guardia</td></tr>
  </table>
  <div class="warn">⚠️ <strong>Importante:</strong> Elimina <code>setup.php</code> por seguridad. Luego cambia las contraseñas desde Administración → Usuarios.</div>
  <p style="margin-top:20px"><a href="<?= APP_URL ?>/">→ Ir al sistema</a></p>
</div>
</body></html>
