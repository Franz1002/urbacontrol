<?php
define('DB_HOST',    '127.0.0.1'); // no usar 'localhost': en Windows puede demorar cada conexión
define('DB_NAME',    'urbacontrol');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');
define('APP_NAME',   'UrbaControl');
define('APP_URL',    'http://localhost/urbacontrol');
define('URB_NOMBRE', 'OTB SIDUMSS NORTE PLAN A');
define('URB_CIUDAD', 'Cochabamba — Zona Puntiti, Bolivia');
date_default_timezone_set('America/La_Paz');
ini_set('display_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/php-error.log');