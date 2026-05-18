<?php
echo "PHP funciona correctamente<br>";
echo "Versión de PHP: " . phpversion() . "<br>";
echo "Directorio actual: " . __DIR__ . "<br>";
echo "APP_PATH definido: ";
define('APP_PATH', realpath('.'));
echo APP_PATH . "<br>";
echo "¿Existe app/config/config.php? ";
echo file_exists(APP_PATH . '/app/config/config.php') ? 'SÍ' : 'NO';
?>
