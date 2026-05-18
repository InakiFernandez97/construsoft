<?php
class Empresas
{
    private $config;
    private $view;
    private $empresas;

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
        //require_once($this->config->get('ajaxDir') . 'preguntasAjax.php');
        app_require_case_insensitive($this->config->get('modelsDir'), 'Empresas.php');
        $this->empresas = new EmpresasModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function indexAction()
    {
        //print_r($hola);
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Nueva'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Nueva - Empresa"; //T�tulo del panel


        $this->view->empresasAll = $this->empresas->empresasALL();

        $this->view->baseUrl = $this->config->get('baseUrl');

       // $this->view->disponibles = $this->reportes->disponible();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'empresas/empresas.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');
	}

    public function nuevaEmpresa($post)
    {
        $val = $this->empresas->nuevaEmpresa($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Empresa registrada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al registrar la empresa.',
                'value' => $val
            );
        }

        // header('Content-Type: application/json');
        echo json_encode($res);

        // Ambos funcionan
        // header('Location: ' . $this->config->get('baseUrl') . '/empresas');
        // header('Location: /empresas?id=$empresaId&accion=$accion');
        // exit();

    }

    public function modificarEmpresa($id)
    {
        $data = $this->empresas->modificarEmpresa($id);

        $res = array(

            "id" => $data['id_empresa'],
            "rut" => $data['rut_empresa'],
            "razon_social" => $data[ 'razon_social_empresa' ],
            "giro" => $data[ 'giro_empresa' ],
            "direccion" => $data[ 'direccion_empresa' ],
            "comuna" => $data[ 'comuna_empresa' ],
            "region" => $data[ 'region_empresa' ],
            "email" => $data[ 'email_empresa' ],
            "fono" => $data[ 'fono_empresa' ],
            "encargado" => $data[ 'encargado_empresa' ],
            "fono_encargado" => $data[ 'fono_encargado_empresa' ],
            "email_encargado" => $data[ 'email_encargado_empresa' ],

        );

        echo json_encode($res);
    }

    public function updateEmpresa($post)
    {
        $val = $this->empresas->updateEmpresa($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Empresa modificada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al modificar la empresa.',
                'value' => $val
            );
        }

        echo json_encode($res);

        // header('Location: /empresas');
        // exit();
    }

    public function eliminarEmpresa($id)
    {
        $val = $this->empresas->eliminarEmpresa($id);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Empresa eliminada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al eliminar la empresa.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

}