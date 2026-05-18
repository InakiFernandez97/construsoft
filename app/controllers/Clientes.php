<?php
class Clientes
{
    private $config;
    private $view;
    private $clientes;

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

        require_once($this->config->get('modelsDir') . 'Clientes.php');
        //$this->reportes = new ReporteModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function clientesALL()
    {

        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'clientes'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Lista - Clientes"; //T�tulo del panel

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();

        $this->view->baseUrl = $this->config->get('baseUrl');

       // $this->view->disponibles = $this->reportes->disponible();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'clientes/clientes.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');

	}

    public function clientesADD()
    {

        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'clientes'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Nuevo - Cliente"; //T�tulo del panel

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();

        $this->view->baseUrl = $this->config->get('baseUrl');

        // $this->view->disponibles = $this->reportes->disponible();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'clientes/nuevocliente.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'main.php');

    }

    public function clientesVIEW()
    {

        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'clientes'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Cliente"; //T�tulo del panel

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();

        $this->view->baseUrl = $this->config->get('baseUrl');

        // $this->view->disponibles = $this->reportes->disponible();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'clientes/vercliente.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'main.php');

    }




}