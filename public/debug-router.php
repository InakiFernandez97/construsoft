<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== DEBUG ROUTER ===<br><br>";

define('APP_PATH', realpath('..'));

// Cargar config
$config = include APP_PATH . "/app/config/config.php";
echo "✅ Config cargado<br>";

// Cargar Router
require_once(APP_PATH . '/app/base/Router.php');
echo "✅ Router cargado<br>";

// Probar Router
try {
    $ruta = new Router();
    echo "✅ Router instanciado<br>";
    
    $enlace = $ruta->enlace();
    echo "✅ Enlace parseado<br>";
    
    echo "<br>REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "<br>";
    echo "Enlace array:<br><pre>";
    print_r($enlace);
    echo "</pre>";
    
    echo "<br>enlace[0]: '" . ($enlace[0] ?? 'VACÍO') . "'<br>";
    echo "enlace[1]: '" . ($enlace[1] ?? 'VACÍO') . "'<br>";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
} catch (Error $e) {
    echo "❌ ERROR FATAL: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
