<?php

/**
 * INDEX.PHP UNIVERSAL - Compatible con desarrollo local y hosting con LiteSpeed
 * Versión optimizada para funcionar en una sola ruta
 * Requiere: PHP 8.1 o superior
 */

// Verificar versión de PHP
if (version_compare(PHP_VERSION, '8.1.0', '<')) {
    die('Error: Este sistema requiere PHP 8.1 o superior. Tu versión actual es: ' . PHP_VERSION);
}

// Configurar nivel de reporte de errores
// En producción cambiar a: error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
error_reporting(E_ALL);
ini_set('display_errors', '1'); // Cambiar a '0' en producción

/**
 * Definir el directorio de la aplicación
 * Detecta automáticamente si estamos en public/ o en otra ubicación
 */
if (!defined('APP_PATH')) {
    // Detectar la ruta base de la aplicación
    $possiblePaths = [
        realpath(__DIR__ . '/..'), // Estamos en /public/
        realpath(__DIR__), // Estamos en raíz
        dirname(__DIR__), // Alternativa
    ];
    
    foreach ($possiblePaths as $path) {
        if ($path && file_exists($path . '/app/config/config.php')) {
            define('APP_PATH', $path);
            break;
        }
    }
    
    // Si no se encontró, usar el directorio anterior por defecto
    if (!defined('APP_PATH')) {
        define('APP_PATH', realpath(__DIR__ . '/..'));
    }
}

// Verificar que la ruta existe
if (!file_exists(APP_PATH . '/app/config/config.php')) {
    die('Error: No se puede encontrar el archivo de configuración. APP_PATH: ' . APP_PATH);
}

// En caso de cualquier error durante la carga se mostrara
try {

    /**
     * Se carga el archivo principal de configuraciones
     * este archivo contiene los driver de base de datos, 
     * usuarios y direcciones de directorio para acceder más 
     * facilmente.
     */
    $config = include APP_PATH . "/app/config/config.php";
    
    if (!$config) {
        throw new Exception('Error al cargar el archivo de configuración');
    }

    /**
     * Desde acá se cargan y ejecutan librerías básicas 
     * como soporte a base de datos y el archivo de rutas
     * para la gestión de url's amigables (ayudan al SEO).
     */
    include APP_PATH . "/app/config/loader.php";

} catch (Throwable $e) {
    // En producción, registrar el error en un log y mostrar un mensaje genérico
    error_log('Error en index.php: ' . $e->getMessage());
    
    echo '<h1>Error en la aplicación</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    
    // En producción descomentar esto y comentar lo anterior:
    // echo '<h1>Error</h1><p>Ha ocurrido un error. Por favor contacte al administrador.</p>';
}
