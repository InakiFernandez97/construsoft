<?php
class Agenda
{
    private $config;
    private $view;
    private $agenda;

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
        app_require_case_insensitive($this->config->get('modelsDir'), 'Agenda.php');
        $this->agenda = new AgendaModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function indexAction($id_usr)
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Agenda'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Agenda"; //T�tulo del panel

        $this->view->citasALL = $this->agenda->citasALL($id_usr);

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'agenda/agenda.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');
	}

    public function citasALL($id_usr)
    {
        $data = $this->agenda->citasALL($id_usr);

        $citas = [];
        for ($i = 0; $i < count($data); $i++) {
            $citas[] = [
                'id' => $data[$i]['id_cita'],
                'title' => $data[$i]['desc_cita'],
                'start' => $data[$i]['fecha_cita'] . ' ' . $data[$i]['hora_cita'],
                'link' => $data[$i]['link_cita'],
            ];
        }

        // print_r($citas);
        echo json_encode($citas);
    }

    public function nuevaCita($post)
    {
        $val = $this->agenda->nuevaCita($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Cita registrada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al registrar la cita.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function eliCita($id)
    {
        $val = $this->agenda->eliCita($id);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Cita eliminada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al eliminar la cita.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

}