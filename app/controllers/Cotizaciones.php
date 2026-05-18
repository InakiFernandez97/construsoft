<?php

// require_once('\app\libraries\Tcpdf\Tcpdf.php');
// require_once('../models/FacturaPDF.php');
// require_once('\app\models\FacturaPDF.php');

class Cotizaciones
{
    private $config;
    private $view;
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
        app_require_case_insensitive($this->config->get('modelsDir'), 'Cotizaciones.php');
        $this->cotizaciones = new CotisModel($this->config);

        require_once($this->config->get('baseDir') . 'Template.php');
        $this->view = new Template();
    }

    public function indexAction($id_usr)
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Cotizaciones'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Cotizaciones"; //T�tulo del panel


        $this->view->cotisALL = $this->cotizaciones->cotisALL($id_usr);

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'cotizaciones/cotizaciones.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');

	}

    public function detCoti($id_coti)
    {
        $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
        $this->view->menuVal = 'Detalle Cotización'; //para seleccionar el menu como selected
        $this->view->TipoPanel = "Detalle"; //T�tulo del panel

        $result = $this->cotizaciones->detCoti($id_coti);
        $this->view->cli = $result['cli'];
        $this->view->det_coti = $result['det_coti'];
        $this->view->subtotal = $result['subtotal'];
        $this->view->iva = $result['iva'];
        $this->view->total = $result['total'];

        $this->view->baseUrl = $this->config->get('baseUrl');

        $this->view->id_coti = $id_coti;

        $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

        $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'cotizaciones/detalle_cotizacion.php');
        $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

        echo $this->view->render($this->config->get('viewsDir').'main.php');
    }

    // public function getItem($item)
    // {
    //     $item_info = $this->cotizaciones->getItem($item);
    //     echo json_encode($item_info);
    // }

    public function getItems($item)
    {
        $items_info = $this->cotizaciones->getItems($item);
        echo json_encode($items_info);
    }

    public function addCoti($id_usr)
    {
        $val = $this->cotizaciones->addCoti($id_usr);

        if ($val) {
            $res = array(
                'success' => 1,
                'message' => 'Cotización añadida correctamente.',
                'id_coti' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al añadir la cotización.',
                'id_coti' => ''
            );
        }

        echo json_encode($res);
    }

    public function saveCliCoti($id_coti, $name, $surname, $phone, $email)
    {
        $val = $this->cotizaciones->saveCliCoti($id_coti, $name, $surname, $phone, $email);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Cliente guardado correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al guardar cliente.',
                'value' => ''
            );
        }

        echo json_encode($res);
    }

    public function addItem($post)
    {
        $val = $this->cotizaciones->addItem($post);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Ítem añadido correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al añadir el ítem.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function delItem($id)
    {
        $val = $this->cotizaciones->delItem($id);

        if ($val && $val == 1) {
            $res = array(
                'success' => 1,
                'message' => 'Ítem eliminado correctamente.',
                'value' => $val
            );
        } else {
            $res = array(
                'success' => 0,
                'message' => 'Error al eliminar el ítem.',
                'value' => $val
            );
        }

        echo json_encode($res);
    }

    public function factPdf($id_coti) {
        // Definir los materiales
        // $materiales = [
        //     ['nombre' => 'Material 1', 'cantidad' => 5, 'precio' => 10.00],
        //     ['nombre' => 'Material 2', 'cantidad' => 3, 'precio' => 15.00],
        //     ['nombre' => 'Material 3', 'cantidad' => 2, 'precio' => 20.00],
        // ];

        $result = $this->cotizaciones->detCoti($id_coti);
        // $this->view->cli = $result['cli'];
        // $this->view->det_coti = $result['det_coti'];
        // $this->view->subtotal = $result['subtotal'];
        // $this->view->iva = $result['iva'];
        // $this->view->total = $result['total'];

        // Crear una instancia de la clase FacturaPDF
        // $pdf = new FacturaPDF();

        // Generar la factura con el listado de materiales
        // $pdf->generarFactura($result);

        // Generar el PDF y mostrarlo en el navegador
        // $pdf->Output('factura.pdf', 'I');

        $pdf_fact = $this->cotizaciones->factPdf($result);
        echo json_encode($pdf_fact);
    }

    public function pdfFact($id_coti)
    {
        $coti_exist = $this->cotizaciones->existCoti($id_coti);

        if ($coti_exist) {

            // $this->view->titulo = "ConstruSoft - Web"; //T�tulo de la p�gina
            // $this->view->menuVal = 'Factura PDF'; //para seleccionar el menu como selected
            // $this->view->TipoPanel = "Factura"; //T�tulo del panel

                $result = $this->cotizaciones->detCoti($id_coti);
                $this->view->cli = $result['cli'];
                $this->view->det_coti = $result['det_coti'];
                $this->view->subtotal = number_format($result['subtotal'], 0, ',', '.');
                $this->view->iva = number_format($result['iva'], 0, ',', '.');
                $this->view->total = number_format($result['total'], 0, ',', '.');

            // $this->view->baseUrl = $this->config->get('baseUrl');

                $this->view->id_coti = $id_coti;

            // $this->view->header = $this->view->render($this->config->get('viewsDir') . 'modulos/header2.php');

            // $this->view->contenido = $this->view->render($this->config->get('viewsDir') . 'cotizaciones/test.php');
            // $this->view->footer = $this->view->render($this->config->get('viewsDir') . 'modulos/footer.php');

            // echo $this->view->render($this->config->get('viewsDir').'main.php');

            // DOM PDF (Para Abrir el PDF)
            echo $this->view->render(APP_PATH . '/app/views/cotizaciones/pdf_fact.php');
            // echo $this->view->render(APP_PATH . '/app/views/cotizaciones/test.php');
            // TCPDF (Para Descargar el PDF)
            // echo $this->view->render(APP_PATH . '/app/views/cotizaciones/test2.php');

            // header('Location: ' . APP_PATH . '/app/views/cotizaciones/test.php');
            // header('Location: ' . $this->config->get('viewsDir') . 'cotizaciones/test.php');

        }
        else {
			header('Location: /cotizaciones/');
        }

    }

}