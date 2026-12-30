<?php
// index.php — Punto de entrada único
require_once __DIR__ . '/includes/config.php';

spl_autoload_register(function (string $class): void {
    $dirs = [__DIR__.'/app/core/', __DIR__.'/app/models/', __DIR__.'/app/controllers/'];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) { require_once $file; return; }
    }
});

$router = new Router();

// Auth
$router->get('/',            'AuthController', 'loginView');
$router->post('/login',      'AuthController', 'login');
$router->get('/logout',      'AuthController', 'logout');

// Dashboard
$router->get('/dashboard',   'DashboardController', 'index');

// Registro
$router->get('/registro',        'RegistroController', 'index');
$router->post('/registro/taxi',  'RegistroController', 'guardarTaxi');
$router->post('/registro/pie',   'RegistroController', 'guardarPie');

// Activos
$router->get('/activos',         'ActivosController', 'index');
$router->post('/activos/salida', 'ActivosController', 'salida');
$router->post('/activos/editar-taxi', 'ActivosController', 'editarTaxi');

// Historial
$router->get('/historial',         'HistorialController', 'index');
$router->post('/historial/salida', 'HistorialController', 'salida');

// Buscar
$router->get('/buscar', 'BuscarController', 'index');

// Viviendas (admin)
$router->get('/viviendas',           'ViviendasController', 'index');
$router->post('/viviendas/crear',    'ViviendasController', 'crear');
$router->post('/viviendas/editar',   'ViviendasController', 'editar');
$router->post('/viviendas/eliminar', 'ViviendasController', 'eliminar');

// Visitas autorizadas
$router->get('/visitas',           'VisitasController', 'index');
$router->get('/visitas/vigentes',  'VisitasController', 'vigentes');
$router->post('/visitas/crear',    'VisitasController', 'crear');
$router->post('/visitas/cancelar', 'VisitasController', 'cancelar');

// Cambio de turno
$router->get('/turno',           'TurnoController', 'index');
$router->post('/turno/entregar', 'TurnoController', 'entregar');
$router->post('/turno/recibir',  'TurnoController', 'recibir');

// Alertas (admin; verificar lo usa el guardia)
$router->get('/alertas',           'AlertasController', 'index');
$router->get('/alertas/verificar', 'AlertasController', 'verificar');
$router->post('/alertas/crear',    'AlertasController', 'crear');
$router->post('/alertas/toggle',   'AlertasController', 'toggleActivo');
$router->post('/alertas/eliminar', 'AlertasController', 'eliminar');

// Usuarios (admin)
$router->get('/usuarios',           'UsuariosController', 'index');
$router->post('/usuarios/crear',    'UsuariosController', 'crear');
$router->post('/usuarios/editar',   'UsuariosController', 'editar');
$router->post('/usuarios/toggle',   'UsuariosController', 'toggleActivo');
$router->post('/usuarios/password', 'UsuariosController', 'cambiarPassword');
$router->post('/usuarios/eliminar', 'UsuariosController', 'eliminar');

// Reportes (admin)
$router->get('/reportes',       'ReportesController', 'index');
$router->get('/reportes/datos', 'ReportesController', 'datos');

// Autocomplete (AJAX, requiere sesión)
$router->get('/autocomplete/placa', 'ReportesController', 'buscarPlaca');
$router->get('/autocomplete/ci',    'ReportesController', 'buscarCI');
$router->get('/autocomplete/empresa', 'ReportesController', 'buscarEmpresa');

$router->dispatch();
