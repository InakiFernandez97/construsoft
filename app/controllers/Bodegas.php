<?php

class Bodegas
{
    private $config;
    private $view;
    private $bodegas;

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

        app_require_case_insensitive($this->config->get('modelsDir'), 'Bodegas.php');
        $this->bodegas = new BodegasModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function bodega($id_bod)
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Bodega'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Items - Bodega"; //T�tulo del panel

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->id_bod = $id_bod;
        $this->view->bodega = $this->bodegas->bodega($id_bod);
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'bodegas/bodega.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'main.php');
    }
    
    public function addMatBod($id_proy, $id_bod, $id_item)
    {
        $count = $this->bodegas->getItemBod($id_bod, $id_item);
        // print_r($count);

        if ($count['count'] == 0) {

            $val = $this->bodegas->addMatBod($id_proy, $id_bod, $id_item);
            // print_r($val);

            if ($val) {

                if ($val == 1) {
                    $res = array(
                        'success' => 1,
                        'message' => 'Material añadido correctamente.',
                        'value' => $val
                    );
                }
                
                if ($val == 0) {
                    $res = array(
                        'success' => 0,
                        'message' => 'Error al añadir el material.',
                        'value' => $val
                    );
                }

            } else {
                $res = array(
                    'success' => 3,
                    'message' => 'Error al añadir el material.',
                    'value' => $val
                );
            }
        }

        if ($count['count'] > 0) {
            $res = array(
                'success' => 2,
                'message' => 'El Ítem está en la bodega.',
                'count' => $count['count']
            );
        }

        echo json_encode($res);
    }
    
    public function modMatBod($id_bd)
    {
        $data = $this->bodegas->modMatBod($id_bd);

        $res = array(

            "id_bd" => $data['id_bd'],
            "id_item" => $data['id_material'],
            "item" => $data['item_material'],
            "des" => $data['descripcion_material'],
            "uni" => $data['unidad_material'],
            "stock" => $data['stock'],

        );

        echo json_encode($res);
    }

    public function updMatBod($id_bd, $id_proy, $id_item, $stock)
    {
        $val = $this->bodegas->updMatBod($id_bd, $id_proy, $id_item, $stock);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Stock cargado correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al cargar el stock.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function bodegas()
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'bodegas'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Lista - Bodegas"; //T�tulo del panel

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->bodegasALL = $this->bodegas->bodegasALL();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'bodegas/bodegas.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'main.php');
    }

    public function maestroMaterial()
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'bodegas'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Maestro - Materiales"; //T�tulo del panel

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->material = $this->bodegas->materialALL();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'bodegas/materiales.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'main.php');
    }

    public function nuevoItem($post)
    {
        $val = $this->bodegas->nuevoItem($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Material registrado correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al registrar material.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function modificarIem($id)
    {
        $data = $this->bodegas->modificarMaterial($id);

        $res = array(

            "id" => $data['id_material'],
            "item" => $data['item_material'],
            "descripcion" => $data['descripcion_material'],
            "unidad" => $data['unidad_material']

        );

        echo json_encode($res);
    }

    public function updateItem($post)
    {
        $val = $this->bodegas->updateMaterial($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Material modificada correctamente.',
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
    }

    public function eliminarItem($id)
    {
        $val = $this->bodegas->eliminarMaterial($id);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Material eliminada correctamente.',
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

    public function pedMat()
    {
        // $val = $this->bodegas->pedMat();

        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'bodegas'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Pedido - Material"; //T�tulo del panel

        $this->view->baseUrl = $this->config->get('baseUrl');

        // $this->view->material = $this->bodegas->materialALL();

        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'bodegas/ped_mat.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'main.php');
    }

    public function getItemBod($id_bod, $id_item)
    {
        // $val = $this->bodegas->getItemBod($id_bod, $id_item);

        // if ($val && $val == 1) {
        //     $res = array(
        //         'success' => 1,
        //         'message' => 'El Ítem está en la bodega.',
        //         'value' => $val
        //     );
        // } else {
        //     $res = array(
        //         'success' => 0,
        //         'message' => 'Error al buscar ítem.',
        //         'value' => $val
        //     );
        // }

        // echo json_encode($res);

        $id_item = $this->bodegas->getItemBod($id_bod, $id_item);
        echo json_encode($id_item);
    }
}