<?php
	/**
	 * Controlador que muestra la pantalla de selección una vez loggeado
	 * separa por usuarios (usuario, encargado o administrador)
	 */

	Class Panel{
		private $config;
		private $view;
		private $indicadores;

		/**
		 * Se crea la función construct, que recibe  la configuración y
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

			/**
			 * Cargamos el modelo de la tabla panel
			 */
			app_require_case_insensitive($this->config->get('modelsDir'), 'Panel.php');
			$this->indicadores = new PanelModel($this->config);
		}

		/**
		 * Funcion que se encarga de mostrar la vista inicial
		 */
		public function indexAction(){
			/**
			 * Variables agregadas a las vistas
			 */
			$this->view->titulo = "RentalSoft - WEB"; //Título de la página
			$this->view->menuVal = 'panel'; //para seleccionar el menu como selected

			/**
			 * Agregamos la url base para incluir los css y demaces de
			 * la carpeta public
			 */
			$this->view->baseUrl = $this->config->get('baseUrl');


			//cargamos resultados desde modelo
			//$estadisticas = $this->indicadores->estadisticas();
           
       //foreach ($monedas as $d)
       // {
         //   $dolar = $d[ 'ValorDolar' ];
     //
      //  }

      

        //ARRENDADO = ARR  + ARRPAN
		//DISPONIBLE= DIS + RESSINOT
		//SERVICIO TECNICO=  TOTST +   RESCONOT


				//******************


				//PORCENTAJE ARRENDADOS

				//porcentaje disponibles

				//SubArriendo
		//EnVenta
		//ReservaOtAbierta
		//St
		//Disponibles
		//Arrendados
		//ArrendadoPanne



      //  $resultado = [
		//		"arrenuevo" =>$arrenuevo,
		

		//		];
		//	$this->view->resultado = $resultado;
        /**
         * Mostramos las vistas dependiendo del rol del usuario
         */
			if ($_SESSION["tipo"] == 'admin') {

            $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'normal/panel.php');

			} else {

				$this->view->contenido = $this->view->render($this->config->get('viewsDir').'normal/panel.php');

			}




			$this->view->header = $this->view->render($this->config->get('viewsDir').'modulos/header2.php');
			$this->view->footer = $this->view->render($this->config->get('viewsDir').'modulos/footer.php');
			echo $this->view->render($this->config->get('viewsDir').'main.php');
		}
	}