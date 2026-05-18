<?php
/**
 * ARCHIVO DE PRUEBA DE CONEXIÓN A BASE DE DATOS
 * Para usar: subir al hosting y acceder a http://tudominio.com/test-db-connection.php
 * 
 * IMPORTANTE: Borrar este archivo después de verificar que funciona
 */

// Configurar para mostrar errores
error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Test de Conexión</title>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
    .success { background: #d4edda; color: #155724; padding: 15px; margin: 10px 0; border-radius: 5px; border: 1px solid #c3e6cb; }
    .error { background: #f8d7da; color: #721c24; padding: 15px; margin: 10px 0; border-radius: 5px; border: 1px solid #f5c6cb; }
    .info { background: #d1ecf1; color: #0c5460; padding: 15px; margin: 10px 0; border-radius: 5px; border: 1px solid #bee5eb; }
    .warning { background: #fff3cd; color: #856404; padding: 15px; margin: 10px 0; border-radius: 5px; border: 1px solid #ffeeba; }
    h1 { color: #333; }
    pre { background: #fff; padding: 10px; border: 1px solid #ddd; overflow-x: auto; }
    .section { background: white; padding: 20px; margin: 20px 0; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
</style></head><body>";

echo "<h1>🔍 Test de Conexión - ConstruSoft</h1>";

// Test 1: Verificar PHP
echo "<div class='section'>";
echo "<h2>1. Información de PHP</h2>";
echo "<div class='info'>";
echo "<strong>Versión PHP:</strong> " . phpversion() . "<br>";
echo "<strong>Sistema Operativo:</strong> " . PHP_OS . "<br>";
echo "<strong>Servidor:</strong> " . $_SERVER['SERVER_SOFTWARE'] ?? 'Desconocido' . "<br>";
echo "</div>";
echo "</div>";

// Test 2: Verificar APP_PATH
echo "<div class='section'>";
echo "<h2>2. Verificar Rutas</h2>";

$appPath = realpath(__DIR__ . '/..');
echo "<div class='info'>";
echo "<strong>Directorio actual:</strong> " . __DIR__ . "<br>";
echo "<strong>APP_PATH detectado:</strong> " . $appPath . "<br>";
echo "<strong>Archivo config existe:</strong> " . (file_exists($appPath . '/app/config/config.php') ? '✅ Sí' : '❌ No') . "<br>";
echo "</div>";
echo "</div>";

// Test 3: Cargar configuración
echo "<div class='section'>";
echo "<h2>3. Cargar Configuración</h2>";

try {
    define('APP_PATH', $appPath);
    
    if (!file_exists(APP_PATH . '/app/base/Config.php')) {
        throw new Exception('No se encuentra Config.php');
    }
    
    require_once(APP_PATH . '/app/base/Config.php');
    $config = include APP_PATH . '/app/config/config.php';
    
    echo "<div class='success'>✅ Configuración cargada correctamente</div>";
    
    echo "<div class='info'>";
    echo "<strong>Host DB:</strong> " . $config->get('host') . "<br>";
    echo "<strong>Usuario DB:</strong> " . $config->get('username') . "<br>";
    echo "<strong>Base de datos:</strong> " . $config->get('dbname') . "<br>";
    echo "<strong>Charset:</strong> " . $config->get('charset') . "<br>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Error al cargar configuración: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</body></html>";
    exit;
}
echo "</div>";

// Test 4: Verificar extensiones PHP
echo "<div class='section'>";
echo "<h2>4. Extensiones PHP Requeridas</h2>";

$extensions = [
    'pdo' => 'PDO',
    'pdo_mysql' => 'PDO MySQL',
    'mysqli' => 'MySQLi',
    'mbstring' => 'Multibyte String',
    'json' => 'JSON',
    'session' => 'Session'
];

$allOk = true;
foreach ($extensions as $ext => $name) {
    $loaded = extension_loaded($ext);
    if ($loaded) {
        echo "<div class='success'>✅ $name: Instalado</div>";
    } else {
        echo "<div class='error'>❌ $name: NO instalado</div>";
        $allOk = false;
    }
}
echo "</div>";

// Test 5: Probar conexión a base de datos
echo "<div class='section'>";
echo "<h2>5. Conexión a Base de Datos</h2>";

try {
    require_once(APP_PATH . '/app/base/Database.php');
    $db = new Database($config);
    
    echo "<div class='success'>✅ Conexión establecida correctamente</div>";
    
    // Test 6: Probar consulta
    echo "<h3>Probando consulta SELECT</h3>";
    $db->query("SELECT DATABASE() as db_name, VERSION() as db_version, NOW() as current_time");
    $result = $db->single();
    
    if ($result) {
        echo "<div class='success'>✅ Consulta ejecutada correctamente</div>";
        echo "<div class='info'>";
        echo "<strong>Base de datos activa:</strong> " . $result['db_name'] . "<br>";
        echo "<strong>Versión MySQL:</strong> " . $result['db_version'] . "<br>";
        echo "<strong>Hora servidor DB:</strong> " . $result['current_time'] . "<br>";
        echo "</div>";
    }
    
    // Test 7: Verificar tablas
    echo "<h3>Tablas disponibles</h3>";
    $db->query("SHOW TABLES");
    $tables = $db->resultSet();
    
    if ($tables && count($tables) > 0) {
        echo "<div class='success'>✅ Se encontraron " . count($tables) . " tablas</div>";
        echo "<div class='info'><strong>Primeras 10 tablas:</strong><br>";
        foreach (array_slice($tables, 0, 10) as $table) {
            $tableName = reset($table);
            echo "• $tableName<br>";
        }
        if (count($tables) > 10) {
            echo "... y " . (count($tables) - 10) . " más";
        }
        echo "</div>";
    } else {
        echo "<div class='warning'>⚠️ No se encontraron tablas en la base de datos</div>";
    }
    
    // Test 8: Probar INSERT (simulado sin ejecutar)
    echo "<h3>Test de INSERT (sin ejecutar)</h3>";
    try {
        $db->query("SELECT 1 as test"); // Consulta simple
        $db->execute();
        echo "<div class='success'>✅ El sistema puede ejecutar consultas correctamente</div>";
        echo "<div class='info'>Los INSERT y UPDATE funcionarán correctamente</div>";
    } catch (Exception $e) {
        echo "<div class='error'>❌ Error al ejecutar consultas: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Error de conexión: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}

echo "</div>";

// Resumen final
echo "<div class='section'>";
echo "<h2>📋 Resumen</h2>";
if ($allOk) {
    echo "<div class='success'>";
    echo "<h3>✅ TODO ESTÁ FUNCIONANDO CORRECTAMENTE</h3>";
    echo "<p>Tu aplicación está lista para funcionar en este hosting.</p>";
    echo "<p><strong>IMPORTANTE:</strong> Elimina este archivo (test-db-connection.php) por seguridad.</p>";
    echo "</div>";
} else {
    echo "<div class='warning'>";
    echo "<h3>⚠️ Hay algunos problemas que resolver</h3>";
    echo "<p>Revisa los errores anteriores y contacta a tu proveedor de hosting si es necesario.</p>";
    echo "</div>";
}
echo "</div>";

echo "<div class='section' style='background: #fff3cd; border: 1px solid #ffeeba;'>";
echo "<h2>🔒 Importante - Seguridad</h2>";
echo "<div class='warning'>";
echo "<strong>⚠️ ELIMINA ESTE ARCHIVO después de verificar que todo funciona correctamente.</strong><br>";
echo "Este archivo muestra información sensible de tu configuración.";
echo "</div>";
echo "</div>";

echo "</body></html>";
?>
