<?php

class Parametros
{
    private $config;
    private $view;
    private $parametros;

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

        app_require_case_insensitive($this->config->get('modelsDir'), 'Parametros.php');
        $this->parametros = new ParametrosModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function users()
    {

        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'usuarios'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Lista - Usuarios Sistema"; //T�tulo del panel

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->usuarios = $this->parametros->usuariosAll();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'parametros/usuarios.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'main.php');

    }

    public function nuevoUsuario($post)
    {
        $val = $this->parametros->nuevaUsuario($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Usuario registrado correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al registrar Usuario.',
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

    public function modificarUsuario($id)
    {
        $data = $this->parametros->modificarUsuario($id);

        $res = array(

            "id" => $data['Id'],
            "rut" => $data['rut'],
            "nombre" => $data[ 'nombre' ],
            "apellido" => $data[ 'apellido' ],
            "correo" => $data[ 'correo' ],
            "fono" => $data[ 'fono' ],
            "privilegio" => $data[ 'privilegio' ],
            "password" => $data[ 'password' ],
            "direccion" => $data[ 'direccion' ],
            "user" => $data[ 'user' ],
            "profesion" => $data[ 'profesion' ],
            "liderProyecto" => $data[ 'liderProyecto' ],
            "activo" => $data[ 'activo' ],

        );

        echo json_encode($res);
    }
    public function updateUsuario($post)
    {
        $val = $this->parametros->updateUsuario($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Usuario modificada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al modificar Usuario.',
                'value' => $val
            );
        }

        echo json_encode($res);

        // header('Location: /empresas');
        // exit();
    }
    public function eliminarUsuario($id)
    {
        $val = $this->parametros->eliminarUsuario($id);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Usuario eliminada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al eliminar Usuario.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }
}