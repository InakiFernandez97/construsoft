<?php
	/**
	 * Controlador de Login, muestra y trata la pantalla de login
	 */

	Class Login{
		private $config;
		private $view;
		private $usuario;

		private function isAjaxRequest(){
			return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
				&& strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
		}

		private function respondJson(array $payload){
			header('Content-Type: application/json; charset=utf-8');
			echo json_encode($payload);
		}

		/**
		 * Se crea la función construct, que recibe la configuración y
		 * activa el soporte para vistas
		 */
		public function __construct($config){
			/**
			 * Obtiene y asigna la configuración
			 */
			$this->config = $config;

			/**
			 * Carga el soporte para vistas
			 */
			require_once($this->config->get('baseDir').'Template.php');
			$this->view = new Template();

			app_require_case_insensitive($this->config->get('modelsDir'), 'Usuario.php');
			$this->usuario = new Usuario($this->config);
		}

		/**
		 * Función que se encarga de mostrar la vista inicial
		 */
		public function indexAction(){
			/**
			 * Variables asignadas a las vistas
			 */
			$this->view->titulo = "RentalSoft - WEB"; //Título de la página
			$this->view->menuVal = 'login'; //para seleccionar el menu como selected

			/**
			 * Agregamos la url base para incluir los css y demaces de
			 * la carpeta public
			 */
			$this->view->baseUrl = $this->config->get('baseUrl');

			/**
			 * Agregamos la plantilla menu a la vista
			 */
			$this->view->menu = $this->view->render($this->config->get('viewsDir').'menu/base.php');

			/**
			 * Agregamos la plantilla login a la vista
			 */
			$this->view->contenido = $this->view->render($this->config->get('viewsDir').'login.php');
			echo $this->view->render($this->config->get('viewsDir').'plantillalogin.php');
		}

		public function accesoCliente(){
			/**
			 * Variables asignadas a las vistas
			 */
			$this->view->titulo = "RentalSoft - WEB"; //Título de la página
			$this->view->menuVal = 'login'; //para seleccionar el menu como selected

			/**
			 * Agregamos la url base para incluir los css y demaces de
			 * la carpeta public
			 */
			$this->view->baseUrl = $this->config->get('baseUrl');

			/**
			 * Agregamos la plantilla menu a la vista
			 */
			$this->view->menu = $this->view->render($this->config->get('viewsDir').'menu/base.php');

			/**
			 * Agregamos la plantilla login a la vista
			 */
			$this->view->contenido = $this->view->render($this->config->get('viewsDir').'loginCliente.php');
			echo $this->view->render($this->config->get('viewsDir').'plantillalogin.php');
		}

		public function login($datos){
			try {
				if (!isset($_SESSION["user"])) {
					if (!isset($datos["l-ususario"]) || !isset($datos["l-passwd"])) {
						if ($this->isAjaxRequest()) {
							$this->respondJson(array("estado" => 0));
							return;
						}

						header('Location: '.$this->config->get('baseUrl').'/login');
						exit();
					}

					$user = $this->usuario->getUsuarioLogin($datos["l-ususario"], $datos["l-passwd"]);
            //print_r($user);
				if( isset($user["user"]) && !is_null($user["user"])){
					$userId = isset($user["Id"]) ? $user["Id"] : (isset($user["id"]) ? $user["id"] : null);
					 $_SESSION["user"] 			= $user["user"];
					 $_SESSION["tipo"] 			=  'admin';
					 $_SESSION["IdUser"] 		= $userId;
					 $_SESSION["SucUser"] 		= $user["user"];
                    $_SESSION["privilegio"] 		= $user["privilegio"];

					if ($this->isAjaxRequest()) {
						$resultado = array("estado" => 1);
						$this->respondJson($resultado);
					} else {
						header('Location: '.$this->config->get('baseUrl').'/panel');
						exit();
					}
            } else{
					if ($this->isAjaxRequest()) {
						$resultado = array("estado" => 0);
						$this->respondJson($resultado);
					} else {
						header('Location: '.$this->config->get('baseUrl').'/login');
						exit();
					}
				}
			} else {
				if ($this->isAjaxRequest()) {
					$resultado = array("estado" => 1, "redirect" => $this->config->get('baseUrl').'/panel');
					$this->respondJson($resultado);
				} else {
					header('Location: '.$this->config->get('baseUrl').'/panel');
					exit();
				}
			}
			} catch (Throwable $e) {
				error_log('Login error: '.$e->getMessage());
				if ($this->isAjaxRequest()) {
					$this->respondJson(array("estado" => 0));
					return;
				}

				header('Location: '.$this->config->get('baseUrl').'/login');
				exit();
			}
		}

		public function loginCliente($datos){
			try {
			if (!isset($_SESSION["user"])) {
				if (!isset($datos["l-ususario"]) || !isset($datos["l-passwd"])) {
					if ($this->isAjaxRequest()) {
						$this->respondJson(array("estado" => 0));
						return;
					}

					header('Location: '.$this->config->get('baseUrl').'/loginCliente');
					exit();
				}
				
				//if (isset($_SESSION["tipo"]) && ($_SESSION["tipo"] == 'cliente88')) {
				//	echo 'perfecto';
				//}else{
				
				//	header('Location: '.$this->config->get('baseUrl').'/loginCliente');
			//	}

				$user = $this->usuario->getClienteLogin($datos["l-ususario"], $datos["l-passwd"]);
           // print_r($user);
				if( isset($user["id_empresa"]) && !is_null($user["id_empresa"])){
					 $_SESSION["user"] 			= $user["razon_social_empresa"];
					 $_SESSION["tipo"] 			=  'cliente';
					 $_SESSION["IdUser"] 		= $user["id_empresa"];
					 $_SESSION["SucUser"] 		= $user["rut_empresa"];
                     $_SESSION["privilegio"] 		= 'empresa';

					if ($this->isAjaxRequest()) {
						$resultado = array("estado" => 1);
						$this->respondJson($resultado);
					} else {
						header('Location: '.$this->config->get('baseUrl').'/panel');
						exit();
					}
            } else{
					if ($this->isAjaxRequest()) {
						$resultado = array("estado" => 0);
						$this->respondJson($resultado);
					} else {
						header('Location: '.$this->config->get('baseUrl').'/loginCliente');
						exit();
					}
				}


			}else{
				if ($this->isAjaxRequest()) {
					$resultado = array("estado" => 1, "redirect" => $this->config->get('baseUrl').'/areaCliente');
					$this->respondJson($resultado);
				} else {
					header('Location: '.$this->config->get('baseUrl').'/areaCliente');
					exit();
				}
			}
			} catch (Throwable $e) {
				error_log('Login cliente error: '.$e->getMessage());
				if ($this->isAjaxRequest()) {
					$this->respondJson(array("estado" => 0));
					return;
				}

				header('Location: '.$this->config->get('baseUrl').'/loginCliente');
				exit();
			}
		}
	}
