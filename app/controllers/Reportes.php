<?php

class Reportes
{
    private $config;
    private $view;
    private $reportes;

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

        require_once($this->config->get('modelsDir') . 'Reportes.php');
        $this->reportes = new ReporteModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function disponibles()
    {

        /**
         * Se crean variables en la vista.
         */
        $this->view->titulo = "RentalSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'reportes'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Reportes - Disponibles"; //T�tulo del panel

        /**
         * Agregamos la url base para incluir los css y demaces de
         * la carpeta public
         */

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();



        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->disponibles = $this->reportes->disponible();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'reportes/disponible.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');

		}





}