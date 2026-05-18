<?php 
	/**
	 * LOADER.PHP - Optimizado para hosting con LiteSpeed
	 * Carga las librerías base y configuraciones necesarias
	 */
	
	// Iniciar sesión si no está iniciada
	if (session_status() === PHP_SESSION_NONE) {
		// Configurar sesión para mayor seguridad
		ini_set('session.cookie_httponly', 1);
		ini_set('session.use_only_cookies', 1);
		
		// En producción, descomentar estas líneas para HTTPS:
		// ini_set('session.cookie_secure', 1);
		
		session_start();
	}
	
	/*
	* Se carga el soporte de base de datos básico
	* funciones generales que ayudarán al manejo de base
	* de datos, utiliza PDO que soporta varios tipos de 
	* Base de datos como (CUBRID, MS SQL Server, MySql, IBM,
	* Informix, Firebird, Oracle, ODBC, Postgree SQL, SQLite
	* y 4D)
	*/
	require($config->get('baseDir').'Database.php');

	if (!function_exists('app_require_case_insensitive')) {
		function app_require_case_insensitive($directory, $filename)
		{
			$directory = rtrim($directory, DIRECTORY_SEPARATOR . '/\\') . DIRECTORY_SEPARATOR;
			$expectedPath = $directory . $filename;

			if (file_exists($expectedPath)) {
				require_once($expectedPath);
				return $expectedPath;
			}

			if (!is_dir($directory)) {
				throw new Exception('Directorio no encontrado: ' . $directory);
			}

			$files = scandir($directory);
			foreach ($files as $file) {
				if (strcasecmp($file, $filename) === 0) {
					$resolvedPath = $directory . $file;
					require_once($resolvedPath);
					return $resolvedPath;
				}
			}

			throw new Exception('No se encontró el archivo requerido "' . $filename . '" en ' . $directory);
		}
	}

	/**
	 * En este archivo se llaman y se cargan las rutas
	 * de la aplicación web, se dividen por tipo GET y POST,
	 * pero se pueden agregar más como Delete por ejemplo.
	 *
	 * Cada vez que se hace una llamada, esta se filtra 
	 * por la ruta
	 */
	require($config->get('configDir').'route.php');