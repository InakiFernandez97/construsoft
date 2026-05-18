<?php
class AreaClientes
{
    private $config;
    private $view;
    private $clientes;
    private $proyectos;
    private $cotizaciones;

    /**
     * Constructor del controlador que recibe como
     * par�metro la configuraci�n
     */
    public function __construct($config)
    {
        /**
         * Asigna la configuraci�n recibida en la variable
         * privada $config
         */
        $this->config = $config;

        app_require_case_insensitive($this->config->get('modelsDir'), 'Clientes.php');
        $this->clientes = new ClientesModel($this->config);

        app_require_case_insensitive($this->config->get('modelsDir'), 'Proyectos.php');
        $this->proyectos = new ProyectosModel($this->config);

        app_require_case_insensitive($this->config->get('modelsDir'), 'Cotizaciones.php');
        $this->cotizaciones = new CotisModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function index()
    {

        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'clientes'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Clientes"; //T�tulo del panel

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();
        $this->view->empresa = $this->clientes->clientesId($_SESSION["IdUser"]);
        $this->view->proye = $this->proyectos->misProyectos($_SESSION["IdUser"]);
        $this->view->baseUrl = $this->config->get('baseUrl');

       // $this->view->disponibles = $this->reportes->disponible();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'template_clientes/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'areaClientes/index.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'template_clientes/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'template_clientes/main.php');

	}

    public function misCotizaciones()
    {
        $this->view->titulo = "ConstruSoft - Web";
        $this->view->menuVal = 'cotizaciones';
        $this->view->TipoPanel = "Mis Cotizaciones";

        $this->view->baseUrl = $this->config->get('baseUrl');
        $this->view->cotisALL = $this->cotizaciones->cotisByEmpresa($_SESSION["IdUser"]);

        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'template_clientes/header2.php');
        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'areaClientes/cotizaciones.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'template_clientes/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'template_clientes/main.php');
    }

    public function proyectosVIEW($id_proy)
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'proyectos'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Proyecto"; //T�tulo del panel

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->proye = $proye = $this->proyectos->proyectosIdFichal($id_proy);
        if (!$proye || !is_array($proye)) {
            header('Location: ' . $this->config->get('baseUrl') . '/areaCliente');
            exit();
        }
        $this->view->proceso = $this->proyectos->estadosProceso();
        $this->view->detalleProceso = $this->proyectos->detalleProceso($id_proy);
        $this->view->selectGrupos = $this->proyectos->selectGrupos($id_proy);
        $this->view->partidas = $this->proyectos->partidas();
        $this->view->trabajadores = $this->proyectos->trabajadoresProyecto();
        $this->view->gruposYTrabajadores = $this->proyectos->gruposYTrabajadores($id_proy);

        $this->view->id_proy = $id_proy;
        $this->view->pros = $this->proyectos->showPros($id_proy);
        $this->view->bod_logs = $this->proyectos->bodLogs($id_proy);
        $id_bodega = $this->proyectos->getIdBod($id_proy);
        isset($id_bodega) && $id_bodega ? $id_bod = $id_bodega['id'] : $id_bod = '';
        $this->view->id_bod = $id_bod;

        $fechaTermino = isset($proye['fecha_termino']) ? (string)$proye['fecha_termino'] : '';
        $timestampTermino = $fechaTermino !== '' ? strtotime($fechaTermino) : false;
        $timestampHoy = strtotime(date("Y-m-d"));
        if ($timestampTermino === false || $timestampHoy === false) {
            $this->view->fech = 0;
        } else {
            $resta = $timestampTermino - $timestampHoy;
            $this->view->fech = $resta / (24 * 3600);
        }
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'template_clientes/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'areaClientes/miproyecto.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'template_clientes/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'template_clientes/main.php');
    }
  




}