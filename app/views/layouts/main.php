<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $pageTitle ?? APP_NAME ?></title>
<script>(function(){try{if(localStorage.getItem('uc_theme')==='light')document.documentElement.setAttribute('data-theme','light');}catch(e){}})();</script>
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css?v=6">
</head>
<body>
<?php
$user     = Auth::user();
$initials = implode('', array_map(fn($w)=>$w[0], array_slice(explode(' ',$user['nombre']),0,2)));
$isAdmin  = $user['rol']==='admin';
$uri      = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
$base     = rtrim(dirname($_SERVER['SCRIPT_NAME']),'/');
$current  = strtok('/'.ltrim(str_replace($base,'',$uri),'/'),'?');
function isActive(string $path, string $cur): string {
    return str_starts_with($cur,$path) ? 'active' : '';
}
// Contar activos para badge
$cntAct = 0;
try { $cntAct = count((new IngresoTaxi())->getActivos()) + count((new IngresoPie())->getActivos()); } catch(Exception $e){}
?>
<div id="app">
  <div class="topbar">
    <div class="brand">
      <span>🏘️</span>
      <div>
        <strong><?= APP_NAME ?></strong>
        <div class="brand-urb"><?= URB_NOMBRE ?></div>
      </div>
      <div class="dot-live"></div>
    </div>
    <span class="topbar-sep">/</span>
    <span class="topbar-page"><?= $pageSlug ?? '' ?></span>
    <div class="ts"></div>
    <div id="clock" class="clock"></div>
    <button type="button" class="theme-toggle" id="themeToggle" onclick="toggleTheme()" title="Cambiar tema">🌙</button>
    <div class="tb-user">
      <div class="avatar <?= $isAdmin?'av-admin':'av-guardia' ?>"><?= htmlspecialchars($initials) ?></div>
      <div>
        <div class="tb-uname"><?= htmlspecialchars($user['nombre']) ?></div>
        <div class="tb-urole"><?= $user['rol'] ?></div>
      </div>
    </div>
    <a href="<?= APP_URL ?>/logout" class="btn-logout">Salir</a>
  </div>
  <div class="layout">
    <div class="sidebar">
      <div>
        <div class="ns-label">Principal</div>
        <a href="<?= APP_URL ?>/dashboard" class="nav-item <?= isActive('/dashboard',$current) ?>"><span class="nav-icon">◉</span><span>Panel</span></a>
        <a href="<?= APP_URL ?>/registro"  class="nav-item <?= isActive('/registro',$current) ?>"><span class="nav-icon">＋</span><span>Registrar</span></a>
        <a href="<?= APP_URL ?>/visitas"   class="nav-item <?= isActive('/visitas',$current) ?>"><span class="nav-icon">✓</span><span>Visitas</span></a>
        <a href="<?= APP_URL ?>/activos"   class="nav-item <?= isActive('/activos',$current) ?>">
          <span class="nav-icon">◎</span><span>Dentro ahora</span>
          <?php if($cntAct>0): ?><span class="nav-badge"><?= $cntAct ?></span><?php endif; ?>
        </a>
        <a href="<?= APP_URL ?>/historial" class="nav-item <?= isActive('/historial',$current) ?>"><span class="nav-icon">≡</span><span>Historial</span></a>
        <a href="<?= APP_URL ?>/buscar"    class="nav-item <?= isActive('/buscar',$current) ?>"><span class="nav-icon">⌕</span><span>Buscar</span></a>
        <a href="<?= APP_URL ?>/turno"     class="nav-item <?= isActive('/turno',$current) ?>"><span class="nav-icon">⇄</span><span>Cambio de turno</span></a>
      </div>
      <?php if($isAdmin): ?>
      <div>
        <div class="ns-label">Administración</div>
        <a href="<?= APP_URL ?>/viviendas" class="nav-item <?= isActive('/viviendas',$current) ?>"><span class="nav-icon">⊞</span><span>Viviendas</span></a>
        <a href="<?= APP_URL ?>/alertas"   class="nav-item <?= isActive('/alertas',$current) ?>"><span class="nav-icon">⚠</span><span>Alertas</span></a>
        <a href="<?= APP_URL ?>/usuarios"  class="nav-item <?= isActive('/usuarios',$current) ?>"><span class="nav-icon">👤</span><span>Usuarios</span></a>
        <a href="<?= APP_URL ?>/reportes"  class="nav-item <?= isActive('/reportes',$current) ?>"><span class="nav-icon">↗</span><span>Reportes</span></a>
      </div>
      <?php endif; ?>
      <div class="sb-footer"><?= htmlspecialchars($user['nombre']) ?><br><?= $user['rol'] ?><br><?= date('d/m/Y') ?></div>
    </div>
    <div class="main">
      <?php if(!$isAdmin&&!str_starts_with($current,'/turno')&&($turnoPend=(new Turno())->aviso($user['id']))): ?>
        <div class="alert al-aviso">📋 <span><strong><?= htmlspecialchars($turnoPend['entrega_nombre']) ?></strong> te dejó el turno (<?= date('d/m H:i',strtotime($turnoPend['entregado_en'])) ?>).</span> <a class="btn btn-sm" href="<?= APP_URL ?>/turno">Ver novedades y recibir</a></div>
      <?php endif; ?>
      <?php require $content; ?>
    </div>
  </div>
</div>
<script>const APP_URL='<?= APP_URL ?>';const CU_NOMBRE=<?= json_encode($user['nombre'], JSON_HEX_TAG) ?>;</script>
<script src="<?= APP_URL ?>/assets/js/app.js?v=4"></script>
<?php if(!empty($extraJs)) echo $extraJs; ?>
</body>
</html>
