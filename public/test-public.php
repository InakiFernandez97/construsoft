<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== TEST DESDE PUBLIC ===<br>";
echo "Directorio actual: " . __DIR__ . "<br>";
echo "Directorio padre (..) : " . realpath('..') . "<br>";

define('APP_PATH', realpath('..'));
echo "APP_PATH definido como: " . APP_PATH . "<br>";

echo "¿Existe app/config/config.php? ";
$configFile = APP_PATH . "/app/config/config.php";
echo file_exists($configFile) ? 'SÍ' : 'NO';
echo "<br>";
echo "Ruta completa: $configFile<br>";

if (file_exists($configFile)) {
    echo "<br>Intentando cargar config...<br>";
    try {
        $config = include $configFile;
        echo "✅ Config cargado exitosamente!<br>";
        echo "Tipo de \$config: " . gettype($config) . "<br>";
    } catch (Exception $e) {
        echo "❌ ERROR: " . $e->getMessage() . "<br>";
        echo $e->getTraceAsString();
    }
}
?>
