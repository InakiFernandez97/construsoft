<?php

error_reporting(E_ALL); // Activa todos los reporte de errores

/**
 * VERSIÓN PARA HOSTING - OPCIÓN 2
 * Cuando app/ está fuera de public_html
 * 
 * Estructura:
 * /home/tuusuario/
 *   ├── construsoft/app/
 *   └── public_html/  (index.php, css, js, etc)
 */

// Cambia esta ruta según tu estructura de hosting
// Si tu estructura es: /home/tuusuario/construsoft/app/
// Y public_html está en: /home/tuusuario/public_html/
// Entonces usa: define('APP_PATH', '/home/tuusuario/construsoft');

define('APP_PATH', realpath('../construsoft')); // Apunta a la carpeta construsoft fuera de public_html

//En caso de cualquier error durante la carga se mostrará
try {

    /**
     * Se carga el archivo principal de configuraciones
     * este archivo contiene los driver de base de datos, 
     * usuarios y direcciones de directorio para acceder más 
     * facilmente.
     */
    $config = include APP_PATH . "/app/config/config.php";
    

    /**
     * Desde acá se cargan y ejecutan librerías básicas 
     * como soporte a base de datos y el archivo de rutas
     * para la gestión de url's amigables (ayudan al SEO).
     */
    include APP_PATH . "/app/config/loader.php";


} catch (Exception $e) {
    echo $e->getMessage() . '<br>';
    echo '<pre>' . $e->getTraceAsString() . '</pre>';
}
