<?php
	/**
	 * Se llama a la clase Router para tratar las rutas
	 * y el tipo de Método que utiliza (POST, GET u otro)
	 */
	require_once($config->get('baseDir').'Router.php');
	$ruta = new Router();

	/**
	 * Se cargan todos los controladores que son necesarios
	 * para las distintas rutas y se crean objetos de estas.
	 */
	require_once($config->get('controllersDir').'404.php');
	require_once($config->get('controllersDir').'Home.php');
	require_once($config->get('controllersDir').'Login.php');
	require_once($config->get('controllersDir').'Panel.php');
	require_once($config->get('controllersDir').'Salir.php');
	require_once($config->get('controllersDir').'Usuarios.php');
    require_once($config->get('controllersDir').'Proyectos.php');
    require_once($config->get('controllersDir').'Trabajadores.php');
    require_once($config->get('controllersDir').'Empresas.php');
    require_once($config->get('controllersDir').'Agenda.php');
    require_once($config->get('controllersDir') . 'Cotizaciones.php');
    require_once($config->get('controllersDir') . 'Parametros.php');
    require_once($config->get('controllersDir').'Bodegas.php');
	require_once($config->get('controllersDir').'AreaClientes.php');



	//require_once($config->get('controllersDir').'Equipos.php');
	//require_once($config->get('controllersDir').'Departamentos.php');
	//require_once($config->get('controllersDir').'Funcionarios.php');
	//require_once($config->get('controllersDir').'TipoArticulos.php');
	//require_once($config->get('controllersDir').'Estados.php');

	if (!class_exists('LazyControllerProxy')) {
		class LazyControllerProxy
		{
			private $factory;
			private $instance;

			public function __construct(callable $factory)
			{
				$this->factory = $factory;
				$this->instance = null;
			}

			private function getInstance()
			{
				if ($this->instance === null) {
					$factory = $this->factory;
					$this->instance = $factory();
				}

				return $this->instance;
			}

			public function __call($method, $arguments)
			{
				return call_user_func_array(array($this->getInstance(), $method), $arguments);
			}
		}
	}

	$controllerFactory = function ($className) use ($config) {
		return new LazyControllerProxy(function () use ($className, $config) {
			return new $className($config);
		});
	};

	$error404 = $controllerFactory('Error404');
	$home = $controllerFactory('Home');
	$login = $controllerFactory('Login');
	$panel = $controllerFactory('Panel');
	$usuario = $controllerFactory('Usuarios');
	$salir = $controllerFactory('Salir');
   	$proyecto = $controllerFactory('Proyectos');
   	$trabajador = $controllerFactory('Trabajadores');
   	$empresa = $controllerFactory('Empresas');
   	$agenda = $controllerFactory('Agenda');
   	$cotizacion = $controllerFactory('Cotizaciones');
	$parametros = $controllerFactory('Parametros');
	$bodegas = $controllerFactory('Bodegas');
	$area = $controllerFactory('AreaClientes');



	//$equipo = new Equipos($config);
	//$departamento = new Departamentos($config);
	//$funcionario = new Funcionarios($config);
	//$tipoArticulos = new TipoArticulos($config);
	//$estados = new Estados($config);



	/**
	 * Se separan las rutas por los métodos GET y POST
	 * que son los métodos más utilizados, se pueden
	 * incorporar otros según se requiera.
	 */
	if($ruta->get() == 'GET'){

		/**
		 * Se obtiene el enlace de la dirección web y se divide
		 * para poder tratarlas con un switch.
		 *
		 * Por ejemplo si la ruta es http://aplicacion.com/inicio
		 * el post procesado de ruta lo dejaría así:
		 * $enlace[0] = '';
		 * $enlace[1] = 'inicio';
		 *
		 * La ruta raíz de la página por defecto es vacía ''.
		 *
		 * Puedes anidar switches en caso que la ruta tenga
		 * subdirectorios, por ejemplo http://aplicacion.com/usuario/3
		 * $enlace[0] = "";
		 * $enlace[1] = "usuario";
		 * $enlace[2] = "3";
		 */
		$enlace = $ruta->enlace();

		/**
		 * El Switch utiliza una accion dependiendo de la ruta.
		 */
		switch ($enlace[1]){
			case '':
				/**
				 * Se llama y retorna la función indexAction() de la clase
				 * Home
				 */
				if (isset($_SESSION["user"]) && !is_null($_SESSION["user"])) {
					header('Location: '.$config->get('baseUrl').'/panel');
				}else{
					return $home->indexAction();
				}

				break; // Se finaliza el switch

			case 'login':
				/**
				 * Llamamos a la función indexAction, para mostrar la vista
				 * principal
				 */
				
				 
				if(isset($_SESSION["user"]) && !is_null($_SESSION["user"])){
					header('Location: '.$config->get('baseUrl').'/panel');
				}else{
					return $login->indexAction();
				}

				break;
				case 'loginCliente':
					
					if(isset($_SESSION["user"]) && !is_null($_SESSION["user"])){
						header('Location: '.$config->get('baseUrl').'/panel');
					}else{
						return $login->accesoCliente();
					}
	
					break;

			case 'panel':
				/**
				 * Llamamos a la función principal
				 */
				if(isset($_SESSION["user"]) && !is_null($_SESSION["user"])){
					return $panel->indexAction();
				}else{
					header('Location: '.$config->get('baseUrl'));
				}
				break;

			case 'users':

					return $parametros->users();

				break;

			case 'proyectos':
				/**
				 * Llamamos a la función principal
				 */
				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'admin')
				{
					return $proyecto->proyectosALL();
				} else
				{
					header('Location: ' . $config->get('baseUrl'));
				}
				break;
			case 'nuevoproyecto':
				/**
				 * Llamamos a la función principal
				 */
				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'admin')
				{
					return $proyecto->proyectosADD();
				} else
				{
					header('Location: ' . $config->get('baseUrl'));
				}
				break;

			case 'verproyecto':
				/**
				 * Llamamos a la función principal
				 */
				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'admin')
				{
					return $proyecto->proyectosVIEW($enlace[2]);
				} else
				{
					header('Location: ' . $config->get('baseUrl'));
				}
				break;

			case 'proceso':

				if (isset($_SESSION[ "tipo" ]) 
					&& ($_SESSION[ "tipo" ]) == 'admin'
						&& $enlace[2] != '')
				{
					return $proyecto->showPro($enlace[2]);
				} else
				{
					header('Location: ' . $config->get('baseUrl'));
					exit();
				}
				break;

			case 'trabajadores':
				/**
				 * Llamamos a la función principal
				 */
				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'admin')
				{
					return $trabajador->indexAction();
				} else
				{
					header('Location: ' . $config->get('baseUrl'));
				}
				break;

			case 'ficha_tra':

				if ($enlace[2] != '') {
					return $trabajador->fichaTra($enlace[2]);
				}else{
					header('Location: ' . $config->get('baseUrl'));
					exit();
				}

				break;

			case 'empresas':
				/**
				 * Llamamos a la función principal
				 */
				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'admin')
				{
					return $empresa->indexAction();
				} else
				{
					header('Location: ' . $config->get('baseUrl'));
				}
				break;

			case 'agenda':

				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'admin')
				{
					return $agenda->indexAction($_SESSION['IdUser']);
				} else
				{
					header('Location: ' . $config->get('baseUrl'));
				}
				break;

			case 'citas':

				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'admin')
				{
					return $agenda->citasALL($_SESSION['IdUser']);
				} else
				{
					header('Location: ' . $config->get('baseUrl'));
				}
				break;

			case 'cotizaciones':

				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'admin')
				{
					return $cotizacion->indexAction($_SESSION['IdUser']);
				} else
				{
					header('Location: ' . $config->get('baseUrl'));
				}
				break;

				break;

			case 'detalle_cotizacion':

				if ($enlace[2] !== '') {
					return $cotizacion->detCoti($enlace[2]);
				}else{
					header('Location: ' . $config->get('baseUrl'));
					exit();
				}

				break;

			case 'pdf-fact':

				if ($enlace[2] !== '') {
					return $cotizacion->pdfFact($enlace[2]);
				}else{
					header('Location: ' . $config->get('baseUrl'));
					exit();
				}

					// return $cotizacion->pdfFact($enlace[2]);
					// return $cotizacion->pdfFact();
				break;

			case 'bodegas':

				return $bodegas->bodegas();

				break;

			case 'bodega':

				if ($enlace[2] !== '') {
					return $bodegas->bodega($enlace[2]);
				}else{
					header('Location: ' . $config->get('baseUrl'));
					exit();
				}

				break;

			case 'materiales':

				return $bodegas->maestroMaterial();

				break;

			case 'partidas':

				return $proyecto->partidas();

				break;

			case 'pedido_material':

				return $bodegas->pedMat();

				break;

			case 'areaCliente':

				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'cliente')
				{
					return $area->index();
				} else

				break;

			case 'miscotizaciones':

				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'cliente')
				{
					return $area->misCotizaciones();
				}

				header('Location: ' . $config->get('baseUrl').'/loginCliente');
				exit();
				break;

			//area de clientes
			case 'miproyecto':
				/**
				 * Llamamos a la función principal
				 */
				if (isset($_SESSION[ "tipo" ]) && ($_SESSION[ "tipo" ]) == 'cliente')
				{
					$idProy = isset($enlace[2]) ? trim((string)$enlace[2]) : '';
					if ($idProy !== '') {
						return $area->proyectosVIEW($idProy);
					}

					header('Location: ' . $config->get('baseUrl').'/areaCliente');
					exit();
				} else
				{
					header('Location: ' . $config->get('baseUrl').'/loginCliente');
					exit();
				}
				break;

			case 'salir':

				return $salir->salir();
				break;

			default:

				return $error404->indexAction();
				break;

		}

	}else if($ruta->get() == 'POST'){
		$enlace = $ruta->enlace();
		/**
		 * No está implementado, pero es similar a los pasos del
		 * Método GET con el switch
		 */
		switch ($enlace[1]) {
			case 'login':
            //print_r($_POST);
				$login->login($_POST);

				break;
			case 'loginCliente':
					//print_r($_POST);
						$login->loginCliente($_POST);
		
						break;
				
			case 'equipos':

				$equipo->detectarAccion($_POST);

				break;

			case 'usuarios':

				$usuario->detectarAccion($_POST);

				break;

			case 'trabajadores':

				if ($_POST['accion'] == 'registrar'){
					$trabajador->nuevoTrabajador($_POST);
				}

				if ($_POST['accion'] == 'modificar'){
					$trabajador->modificarTrabajador($_POST['id']);
				}

				if ($_POST['accion'] == 'update'){
					$trabajador->updateTrabajador($_POST);
				}

				if ($_POST['accion'] == 'eliminar'){
					$trabajador->eliminarTrabajador($_POST['id']);
				}

				break;

			case 'ficha_tra':

				if ($_POST['accion'] == 'new_doc'){
					$trabajador->newDoc($_POST);
				}

				break;

			case 'empresas':

				if ($_POST['accion'] == 'registrar'){
					$empresa->nuevaEmpresa($_POST);
				}

				if ($_POST['accion'] == 'modificar'){
					$empresa->modificarEmpresa($_POST['id']);
				}

				if ($_POST['accion'] == 'update'){
					$empresa->updateEmpresa($_POST);
				}

				if ($_POST['accion'] == 'eliminar'){
					$empresa->eliminarEmpresa($_POST['id']);
				}

				break;

			case 'citas':

				// if ($_POST['accion'] == 'list_citas'){
				// 	// $agenda->citasALL($_POST['id_usr']);
				// 	$agenda->citasALL($_SESSION['IdUser']);
				// }

				if ($_POST['accion'] == 'registrar'){
					$agenda->nuevaCita($_POST);
				}

				if ($_POST['accion'] == 'eli_cita'){
					$agenda->eliCita($_POST['id']);
				}

				break;

			case 'coti':

				if ($_POST['accion'] == 'add_coti'){
					$cotizacion->addCoti($_POST['id_usr']);
				}

				if ($_POST['accion'] == 'save_cli_coti'){
					$cotizacion->saveCliCoti($_POST['id_coti'], $_POST['name'], 
						$_POST['surname'], $_POST['phone'], $_POST['email']);
				}

				// if ($_POST['accion'] == 'get_item'){
				// 	$cotizacion->getItem($_POST['item']);
				// }

				if ($_POST['accion'] == 'get_items'){
					$cotizacion->getItems($_POST['item']);
				}

				if ($_POST['accion'] == 'add_item'){
					$cotizacion->addItem($_POST);
				}

				if ($_POST['accion'] == 'del_item'){
					$cotizacion->delItem($_POST['id']);
				}

				if ($_POST['accion'] == 'pdf_fact'){
					// $cotizacion->factPdf($_POST['id_coti']);
					$cotizacion->pdfFact($_POST['id_coti']);
					// header('Location: ' . $config->get('baseUrl') . '/pdf-fact/' . $_POST['id_coti']);
				}

				break;
            case 'parametros':

                if ($_POST['accion'] == 'registrar'){
                    $parametros->nuevoUsuario($_POST);
                }

                if ($_POST['accion'] == 'modificar'){
                    $parametros->modificarUsuario($_POST['id']);
                }

                if ($_POST['accion'] == 'update'){
                    $parametros->updateUsuario($_POST);
                }

                if ($_POST['accion'] == 'eliminar'){
                    $parametros->eliminarUsuario($_POST['id']);
                }

                break;

			case 'material':

				if ($_POST[ 'accion' ] == 'registrar')
				{
					$bodegas->nuevoItem($_POST);
				}

				if ($_POST[ 'accion' ] == 'modificar')
				{
					$bodegas->modificarIem($_POST[ 'id' ]);
				}

				if ($_POST[ 'accion' ] == 'update')
				{
					$bodegas->updateItem($_POST);
				}

				if ($_POST[ 'accion' ] == 'eliminar')
				{
					$bodegas->eliminarItem($_POST[ 'id' ]);
				}

				break;

			case 'bodega':

				if ($_POST[ 'accion' ] == 'mod_mat_bod')
				{
					$bodegas->modMatBod($_POST['id']);
				}

				if ($_POST[ 'accion' ] == 'upd_mat_bod')
				{
					$bodegas->updMatBod($_POST['id_bd'], $_POST['id_proy'], $_POST['id_item'], $_POST['stock']);
				}

				if ($_POST[ 'accion' ] == 'add_mat_bod')
				{
					$bodegas->addMatBod($_POST['id_proy'], $_POST['id_bod'], $_POST['idMaterial']);
				}

				if ($_POST[ 'accion' ] == 'get_item_bod')
				{
					$bodegas->getItemBod($_POST['id_bod'], $_POST['id_item']);
				}

				// if ($_POST[ 'accion' ] == 'mod_mat')
				// // if ($_POST[ 'accion' ] == 'modificar')
				// {
				// 	$bodegas->modificarIem($_POST[ 'id' ]);
				// }

				// if ($_POST[ 'accion' ] == 'upd_mat')
				// // if ($_POST[ 'accion' ] == 'update')
				// {
				// 	$bodegas->updateItem($_POST);
				// }

				// if ($_POST[ 'accion' ] == 'del_mat')
				// // if ($_POST[ 'accion' ] == 'eliminar')
				// {
				// 	$bodegas->eliminarItem($_POST[ 'id' ]);
				// }

				break;

			case 'nuevoProy':
				 //print_r($_POST);
				// die;
				if ($_POST[ 'accion' ] == "crear")
				{
					$proyecto->insertoProyecto($_POST);
				}
				if ($_POST[ 'accion' ] == "modificar")
				{
					 //print_r($_POST);
				 //die;
				 $proyecto->cargaModProyecto($_POST);
					//print_r($data);
					//die;
					
				}

				if ($_POST[ 'accion' ] == "update")
				{
					$proyecto->updateProyecto($_POST);
				}

				//grupos
				if ($_POST[ 'accion' ] == "guardoGrupo")
				{
					$proyecto->nuevoGrupo($_POST);
				}
					
				if ($_POST[ 'accion' ] == "guardoAsignacion")
				{
					$proyecto->nuevaAsignacion($_POST);
				}

				break;

			case 'proyecto':

				if ($_POST['accion'] == 'upd_img_proy'){
					$proyecto->updImgProy($_POST);
				}
				// if ($_POST['accion'] == 'upd_img_proy' && isset($_FILES["file"])){
				// 	$file = $_FILES["file"];
				// 	$proyecto->updImgProy($_POST['id_proy'], $file);
				// }

				if ($_POST['accion'] == 'add_doc_proy'){
					$proyecto->addDocProy($_POST);
				}

				if ($_POST['accion'] == 'get_items'){
					$proyecto->getItems($_POST['item'], $_POST['id_bod']);
				}

				if ($_POST['accion'] == 'get_items_pro'){
					$proyecto->getProItems($_POST['id_bod'], $_POST['id_pd'], $_POST['item']);
				}

				if ($_POST['accion'] == 'add_mat_bod_pro'){
					$proyecto->addMatPro($_POST['id_bod'], $_POST['id_pd'], $_POST['id_item'], $_POST['stock']);
				}

				if ($_POST['accion'] == 'reg_ped_mat'){
					$proyecto->regPedMat($_POST['id_proy'], $_POST['id_item']);//, $_POST['stock']);
				}

				break;

			case 'partidas':

				if ($_POST['accion'] == 'add_part'){
					$proyecto->addPart($_POST['code'], $_POST['name']);
				}

				if ($_POST['accion'] == 'edit_part'){
					$proyecto->editPart($_POST['id_part']);
				}

				if ($_POST['accion'] == 'upd_part'){
					$proyecto->updPart($_POST['id_part'], $_POST['code'], $_POST['name']);
				}

				if ($_POST['accion'] == 'del_part'){
					$proyecto->delPart($_POST['id_part']);
				}

				break;

			case 'proceso':

				if ($_POST['accion'] == 'upd_av_pro')
				{
					$proyecto->updAvPro($_POST['id_pd'], $_POST['prog']);
				}

				if ($_POST['accion'] == 'mod_mat_pro_bod')
				{
					$proyecto->modMatProBod($_POST['id_bp']);
				}

				if ($_POST['accion'] == 'con_mat_pro_bod')
				{
					$proyecto->conMatProBod($_POST['id_bp'], $_POST['id_pd'], $_POST['id_item'], $_POST['stock']);
				}

				if ($_POST['accion'] == 'get_stock_item_bod')
				{
					$proyecto->getStockItemBod($_POST['id_bod'], $_POST['id_item']);
				}

				if ($_POST['accion'] == 'get_stock_item_bod_pro')
				{
					$proyecto->getStockItemBodPro($_POST['id_bp'], $_POST['id_item']);
				}

				if ($_POST['accion'] == 'add_pro')
				{
					$proyecto->addPro($_POST);
				}

				break;

		default:
			# code...
			break;
		}
	}else{
		/**
		 * Pueden agregarse más Métodos
		 */
		echo "Nothing";
	}