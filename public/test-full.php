<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== TEST COMPLETO ===<br><br>";

define('APP_PATH', realpath('..'));
echo "1. APP_PATH: " . APP_PATH . "<br>";

try {
    echo "2. Cargando config.php...<br>";
    $config = include APP_PATH . "/app/config/config.php";
    echo "   ✅ Config cargado<br><br>";
    
    echo "3. Cargando loader.php...<br>";
    include APP_PATH . "/app/config/loader.php";
    echo "   ✅ Loader cargado<br><br>";
    
    echo "🎉 TODO FUNCIONA CORRECTAMENTE!<br>";
    echo "El proyecto debería estar funcionando.<br>";
    
} catch (Exception $e) {
    echo "❌ ERROR:<br>";
    echo "Mensaje: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
} catch (Error $e) {
    echo "❌ ERROR FATAL:<br>";
    echo "Mensaje: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
