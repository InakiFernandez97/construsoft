<?php
class Proyectos
{
    private $config;
    private $view;
    private $proyectos;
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

        app_require_case_insensitive($this->config->get('modelsDir'), 'Proyectos.php');
        $this->proyectos = new ProyectosModel($this->config);

        app_require_case_insensitive($this->config->get('modelsDir'), 'Bodegas.php');
        $this->bodegas = new BodegasModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function proyectosALL()
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'proyectos'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Lista - Proyectos"; //T�tulo del panel

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'proyectos/proyectos.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');
	}

    public function proyectosADD()
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'proyectos'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Nuevo - Proyecto"; //T�tulo del panel

        /** llamamos el metodo de la clase reportes**/
        //$this->view->listaTipos = $this->tipoArticulo->getTipoArticulo();

        $this->view->baseUrl = $this->config->get('baseUrl');
        $this->view->lider = $this->proyectos->liderProyecto();
        $this->view->empresas = $this->proyectos->selectClientes();
        $this->view->estados = $this->proyectos->estadosProyecto();
        $this->view->proyecto = $this->proyectos->proyectosAll();
        // $this->view->disponibles = $this->reportes->disponible();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'proyectos/nuevoproyecto.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'main.php');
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
        $this->view->proceso = $this->proyectos->estadosProceso();
        $this->view->detalleProceso = $this->proyectos->detalleProceso($id_proy);
        $this->view->selectGrupos = $this->proyectos->selectGrupos($id_proy);
        $this->view->partidas = $this->proyectos->partidas();
        $this->view->trabajadores = $this->proyectos->trabajadoresProyecto();
        $this->view->gruposYTrabajadores = $this->proyectos->gruposYTrabajadores($id_proy);

        $this->view->id_proy = $id_proy;
        $this->view->img_proy = $this->proyectos->imgProy($id_proy);
        $this->view->docs_proy = $this->proyectos->docsProy($id_proy);
        $this->view->prog_proy = $this->proyectos->progProy($id_proy);
        $pros = $this->proyectos->showPros($id_proy);
        $this->view->pros = $pros;
        $this->view->bod_logs = $this->proyectos->bodLogs($id_proy);
        $id_bodega = $this->proyectos->getIdBod($id_proy);
        isset($id_bodega) && $id_bodega ? $id_bod = $id_bodega['id'] : $id_bod = '';
        $this->view->id_bod = $id_bod;
        $this->view->ped_mat_logs = $this->proyectos->pedMatLogs($id_proy);

        $resta = (strtotime($proye[ 'fecha_termino' ]) - strtotime(date("Y-m-d")));

        $this->view->fech = $resta / (24 * 3600);
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'proyectos/verproyecto.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir') . 'main.php');
    }

    // public function updImgProy($id_proy, $file)
    // {
    //     if ($file["error"] === 0) {

    //         $uploadDir = APP_PATH . '/public/img/projects/';  // Ruta donde deseas guardar la imagen
    //         $uploadPath = $uploadDir . $id_proy . '_' . $file["name"];

    //         if (move_uploaded_file($file["tmp_name"], $uploadPath)) {
    //             // echo "El archivo se ha subido con éxito.";
    //             $route_file = $this->upImgProy($id_proy, $files);
    //             $val = $this->proyectos->updImgProy($id_proy, $route_file);
    //             if ($val && $val == 1) {
    //                 $res = array(
    //                     'success' => 1,
    //                     'message' => 'Imagen actualizada.',
    //                     'value' => $val
    //                 );
    //             } else {
    //                 $res = array(
    //                     'success' => 0,
    //                     'message' => 'Error al actualizar imagen.',
    //                     'value' => $val
    //                 );
    //             }
    //             echo json_encode($res);
    //         } else {
    //             // echo "Hubo un problema al subir el archivo.";
    //             $res = array(
    //                 'success' => 0,
    //                 'message' => 'Error al actualizar imagen.',
    //                 'value' => ''
    //             );
    //             echo json_encode($res);
    //         }

    //     } else {
    //         // echo "Error al subir el archivo. Código de error: " . $file["error"];
    //         $res = array(
    //             'success' => 0,
    //             'message' => 'Error al actualizar imagen.',
    //             'value' => ''
    //         );

    //         echo json_encode($res);
    //     }
    // }

    // public function upImgProy($id_proy, $file){
    //     $uploadPath = APP_PATH . '/public/img/projects/';
    //     $doc = $_FILES[ 'doc' ][ 'name' ];
    //     $s = '-';
        
    //     // Ruta completa de la carpeta
    //     $folderPath = APP_PATH . '/public/img/projects/';
    
    //     // Verificar si la carpeta existe, si no, crearla
    //     if (!file_exists($folderPath)) {
    //         mkdir($folderPath, 0777, true); // Crear la carpeta recursivamente
    //     }
    
    //     if (isset($doc) && $doc != "") {
    //         // $temp = $_FILES[ 'doc' ][ 'tmp_name' ];
    //         $temp2 = $_FILES[ 'doc' ][ 'tmp_name' ];
    
    //         // File info
    //         $res = 'gantt_img_proy'. $s . $id_proy;
    //         $fileName = basename($_FILES[ "doc" ][ "name" ]);
    //         // $temp = explode(".", $_FILES[ "doc" ][ "name" ]);
    //         // $newfilename = $res . '_' . pathinfo($fileName, PATHINFO_FILENAME) . '.' . end($temp);
    //         $newfilename = $res . '_' . $fileName;
            
    //         if (move_uploaded_file($temp2, $uploadPath . $newfilename)) {
    //             chmod($uploadPath . $newfilename, 0777);
    
    //             return $newfilename;
    //         } else {
    //             return $newfilename;
    //         }
    //     }
    // }

    public function updImgProy($post)
    {
        $route_file = $this->upImgProy($post);
        $val = $this->proyectos->updImgProy($post, $route_file);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Imagen actualizada.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al actualizar imagen.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function upImgProy($post){
        // print_r($_FILES);
        // print_r($post);
        $uploadPath = APP_PATH . '/public/img/projects/';
        $file = $_FILES[ 'img_gantt' ][ 'name' ];
        $s = '-';
        
        // Ruta completa de la carpeta
        $folderPath = APP_PATH . '/public/img/projects/';
    
        // Verificar si la carpeta existe, si no, crearla
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true); // Crear la carpeta recursivamente
        }
    
        if (isset($file) && $file != "") {
            // $temp = $_FILES[ 'img_gantt' ][ 'tmp_name' ];
            $temp2 = $_FILES[ 'img_gantt' ][ 'tmp_name' ];
    
            // File info
            $res = 'img_gantt'. $s . $post['id_proy_img'];
            $fileName = basename($_FILES[ "img_gantt" ][ "name" ]);
            // $temp = explode(".", $_FILES[ "img_gantt" ][ "name" ]);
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

    public function addDocProy($post)
    {
        $route_file = $this->upDocProy($post);
        $val = $this->proyectos->addDocProy($post, $route_file);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Documento Subido.',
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

    public function upDocProy($post){
        // print_r($_FILES);
        // print_r($post);
        $uploadPath = APP_PATH . '/public/docs/projects/';
        $file = $_FILES['doc_proy']['name'];
        $s = '-';

        // Ruta completa de la carpeta
        $folderPath = APP_PATH . '/public/docs/projects/';

        // Verificar si la carpeta existe, si no, crearla
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true); // Crear la carpeta recursivamente
        }

        if (isset($file) && $file != '') {
            // $temp = $_FILES['doc_proy']['tmp_name'];
            $temp2 = $_FILES['doc_proy']['tmp_name'];

            // File info
            $res = 'doc_proy'. $s . $post['id_proy_doc'];
            $fileName = basename($_FILES['doc_proy']['name']);
            // $temp = explode('.', $_FILES['doc_proy']['name']);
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

    public function cargaModProyecto($post)
    {
        //print_r($hola);
        $this->view->titulo = "EncuestaSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Nueva'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Modificar - Proyecto"; //T�tulo del panel

        //$this->view->preguntasAll = $this->preguntas->preguntasALL();
        $data = $this->proyectos->proyectoId($post);
        //print_r($data);
        //$data2 = $this->preguntas->modificarRespuesta($data[ 'id' ]);

        $resultado = array(
            "id" => $data[ 'id_proyecto' ],
            "nombre" => $data[ 'nombre_proyecto' ],
            "descripcion" => $data[ 'descripcion_proyecto' ],
            "status" => $data[ 'status_proyecto' ],
            "cliente" => $data[ 'cliente_proyecto' ],
            "lider" => $data[ 'lider_proyecto' ],
            "inicio" => $data[ 'fecha_inicio' ],
            "fin" => $data[ 'fecha_termino' ],
            "ubicacion" => $data[ 'ubicacion_proyecto' ],
            "presupuesto" => $data[ 'presupuesto_proyecto' ],
            "notas" => $data[ 'notas_proyecto' ]
        );
        //print_r($resultado);
        echo json_encode($resultado);
       
    }

    public function insertoProyecto($post)
    {
        $id = $this->proyectos->insertoProyecto($post);
        $this->bodegas->nuevaBodega($id, $post['proyecto']);
        // $this->preguntas->insertoRespuestas($post, $data);

        $res = array(
            'success' => 1,
            'message' => 'Proyecto creado exitosamente.'

        );

        echo json_encode($res);
    }

    public function updateProyecto($post)
    {
        $val = $this->proyectos->updateProyecto($post);
        //$this->preguntas->updateRespuestas($post);
        if ($val && $val == 1)
        {
            $res = array(
                'success' => 1,
                'message' => 'Trabajador eliminado correctamente.',
                'value' => $val
            );
        } else
        {
            $res = array(
                'success' => 0,
                'message' => 'Error al eliminar el trabajador.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function nuevoGrupo($post)
    {
        $val = $this->proyectos->nuevoGrupo($post);
        //$this->preguntas->updateRespuestas($post);
        if ($val && $val == 1)
        {
            $res = array(
                'success' => 1,
                'message' => 'Grupo creado correctamente.',
                'value' => $val
            );
        } else
        {
            $res = array(
                'success' => 0,
                'message' => 'Error al crear grupo',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function nuevaAsignacion($post)
    {
        $val = $this->proyectos->nuevaAsignacion($post);
        //$this->preguntas->updateRespuestas($post);
        if ($val && $val == 1)
        {
            $res = array(
                'success' => 1,
                'message' => 'Trabajador asignado  correctamente.',
                'value' => $val
            );
        } else
        {
            $res = array(
                'success' => 0,
                'message' => 'Error al asignar a grupo',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function addPro($post)
    {
        $val = $this->proyectos->addPro($post);

        if ($val && $val == 1)
        {
            $res = array(
                'success' => 1,
                'message' => 'Proceso creado correctamente.',
                'value' => $val
            );
        } else
        {
            $res = array(
                'success' => 0,
                'message' => 'Error al crear proceso.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function regPedMat($id_proy, $id_item)
    {
        $val = $this->proyectos->regPedMat($id_proy, $id_item);

        if ($val && $val == 1)
        {
            $res = array(
                'success' => 1,
                'message' => 'Pedido registrado correctamente.',
                'value' => $val
            );
        } else
        {
            $res = array(
                'success' => 0,
                'message' => 'Error al registrar pedido.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function getItems($item, $id_bod)
    {
        $items_info = $this->proyectos->getItems($item, $id_bod);
        echo json_encode($items_info);
    }

    public function getProItems($id_bod, $id_pd, $item)
    {
        $items_info = $this->proyectos->getProItems($id_bod, $id_pd, $item);
        echo json_encode($items_info);
    }

    public function getStockItemBod($id_bod, $id_item)
    {
        $stock = $this->proyectos->getStockItemBod($id_bod, $id_item);
        echo json_encode($stock);
    }

    public function getStockItemBodPro($id_bp, $id_item)
    {
        $stock = $this->proyectos->getStockItemBodPro($id_bp, $id_item);
        echo json_encode($stock);
    }

    public function showPro($id_pd)
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Proceso'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Proceso - Proyecto"; //T�tulo del panel
        
        $this->view->id_pd = $id_pd;
        $pro = $this->proyectos->showPro($id_pd);
        $this->view->pro = $pro;
        $id_bodega = $this->proyectos->getIdBod($pro['id_proy']);
        isset($id_bodega) && $id_bodega ? $id_bod = $id_bodega['id'] : $id_bod = '';
        $this->view->id_bod = $id_bod;

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'proyectos/proceso.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');
    }

    public function updAvPro($id_pd, $prog)
    {
        $val = $this->proyectos->updAvPro($id_pd, $prog);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Avance del proceso actualizado.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al actualizar el avance del proceso.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function addMatPro($id_bod, $id_pd, $id_item, $stock)
    {
        $val = $this->proyectos->addMatPro($id_bod, $id_pd, $id_item, $stock);

        if ($val) {
            if ($val == 1) {
                $res = array(
                    'success' => 1,
                    'message' => 'Material añadido exitosamente.',
                    'value' => $val
                );
            }
            if ($val == 2) {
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
                // 'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function modMatProBod($id_bp)
    {
        $data = $this->proyectos->modMatProBod($id_bp);
        // print_r($data);
        echo json_encode($data);
    }

    public function conMatProBod($id_bp, $id_pd, $id_item, $stock)
    {
        $val = $this->proyectos->conMatProBod($id_bp, $id_pd, $id_item, $stock);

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

    public function partidas()
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Nueva'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Nueva - Partida"; //T�tulo del panel

        $this->view->partidas = $this->proyectos->partidas();

        $this->view->baseUrl = $this->config->get('baseUrl');

       // $this->view->disponibles = $this->reportes->disponible();
        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'proyectos/partidas.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');
    }

    public function addPart($code, $name)
    {
        $val = $this->proyectos->addPart($code, $name);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Partida registrada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al registrar la partida.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function editPart($id_part)
    {
        $data = $this->proyectos->editPart($id_part);
        echo json_encode($data);
    }

    public function updPart($id_part, $code, $name)
    {
        $val = $this->proyectos->updPart($id_part, $code, $name);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Partida actualizada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al modificar la partida.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function delPart($id_part)
    {
        $val = $this->proyectos->delPart($id_part);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Partida eliminada correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al eliminar la partida.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

}