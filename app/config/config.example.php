<?php
/**
 * Archivo de ejemplo de configuración.
 * Copia este archivo a `config.php` y modifica los valores para tu entorno local.
 */
require_once(APP_PATH.'/app/base/Config.php');
$config = Config::singleton();

$config->set('controllersDir', APP_PATH . '/app/controllers/');
$config->set('modelsDir', APP_PATH . '/app/models/');
$config->set('viewsDir', APP_PATH . '/app/views/');
$config->set('baseDir', APP_PATH . '/app/base/');
$config->set('configDir', APP_PATH . '/app/config/');

$config->set('adapter', 'mysql');

// Valores de ejemplo — reemplaza para tu entorno local
$config->set('host', 'localhost');
$config->set('username', 'root');
$config->set('password', '');
$config->set('dbname', 'nplanet_construccion');

$config->set('charset', 'utf8mb4');

// Zona horaria y otras opciones
$config->set('timezone', 'America/Santiago');
$config->set('debug', true);

if (function_exists('date_default_timezone_set')) {
    date_default_timezone_set($config->get('timezone'));
}

return $config;
