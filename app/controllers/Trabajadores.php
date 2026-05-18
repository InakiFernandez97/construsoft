<?php
class Trabajadores
{
    private $config;
    private $view;
    private $trabajadores;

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
        app_require_case_insensitive($this->config->get('modelsDir'), 'Trabajadores.php');
        $this->trabajadores = new TrabajadoresModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function indexAction()
    {
        //print_r($hola);
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Nuevo'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Nuevo - Trabajador"; //T�tulo del panel


        $this->view->trabajadoresAll = $this->trabajadores->trabajadoresALL();

        $this->view->baseUrl = $this->config->get('baseUrl');

       // $this->view->disponibles = $this->reportes->disponible();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'trabajadores/trabajadores.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');

	}

    public function nuevoTrabajador($post)
    {
        $val = $this->trabajadores->nuevoTrabajador($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Trabajador registrado correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al registrar el trabajador.',
                'value' => $val
            );
        }

        // header('Content-Type: application/json');
        echo json_encode($res);

        //  header('Location: /trabajadores');
        //  exit();
    }

    public function infoTra($id)
    {
        $data = $this->trabajadores->infoTra($id);

        $res = array(

            "id" => $data['id_trabajador'],
            "rut" => $data['rut_trabajador'],
            "nombre" => $data[ 'nombre_trabajador' ],
            "apellido" => $data[ 'apellido_trabajador' ],
            "edad" => $data[ 'edad_trabajador' ],
            "domicilio" => $data[ 'domicilio_trabajador' ],
            "nacionalidad" => $data[ 'nacionalidad_trabajador' ],
            "profesion" => $data[ 'profesion_trabajador' ],
            "experiencia" => $data[ 'experiencia_trabajador' ],
            "tipo_contrato" => $data[ 'tipo_contrato_trabajador' ],

        );

        return $res;
    }

    public function modificarTrabajador($id)
    {
        $res = $this->infoTra($id);
        echo json_encode($res);
    }

    public function updateTrabajador($post)
    {
        $val = $this->trabajadores->updateTrabajador($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Trabajador modificado correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al modificar el trabajador.',
                'value' => $val
            );
        }

        echo json_encode($res);

        // header('Location: /trabajadores');
        // exit();
    }

    public function eliminarTrabajador($id)
    {
        $val = $this->trabajadores->eliminarTrabajador($id);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Trabajador eliminado correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al eliminar el trabajador.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function fichaTra($id)
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Ficha'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Ficha - Trabajador"; //T�tulo del panel

        $this->view->info_tra = $this->infoTra($id);
        $this->view->tra_docs = $this->trabajadores->traDocs($id);

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'trabajadores/ficha_tra.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');
    }

    public function newDoc($post)
    {
        $ruta_doc = $this->upDoc($post);
        $val = $this->trabajadores->newDoc($post, $ruta_doc);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Documento subido correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al subir el documento.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function upDoc($post){
        $uploadPath = APP_PATH . '/public/docs/trabajadores/';
        $doc = $_FILES[ 'doc' ][ 'name' ];
        $s = '-';
        
        // Ruta completa de la carpeta
        $folderPath = APP_PATH . '/public/docs/trabajadores/';
    
        // Verificar si la carpeta existe, si no, crearla
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true); // Crear la carpeta recursivamente
        }
    
        if (isset($doc) && $doc != "") {
            // $temp = $_FILES[ 'doc' ][ 'tmp_name' ];
            $temp2 = $_FILES[ 'doc' ][ 'tmp_name' ];
    
            // File info
            $res = 'trabajador'. $s . $post[ 'id_tra' ];
            $fileName = basename($_FILES[ "doc" ][ "name" ]);
            // $temp = explode(".", $_FILES[ "doc" ][ "name" ]);
            // $newfilename = $res . '_' . pathinfo($fileName, PATHINFO_FILENAME) . '.' . end($temp);
            $newfilename = $res . '_' . $fileName;
            
            if (move_uploaded_file($temp2, $uploadPath . $newfilename)) {
                chmod($uploadPath . $newfilename, 0777);
    
                return $newfilename;
            } else {
                return $newfilename;
            }
        }
    }

}