<?php

// require_once('app\libraries\Tcpdf\Tcpdf.php');
// require_once '../libraries/Tcpdf/Tcpdf.php';
// require_once('../libraries/Tcpdf/Tcpdf.php');
// require('../libraries/Tcpdf/Tcpdf.php');
// include('../libraries/Tcpdf/Tcpdf.php');
// require_once(dirname(__FILE__) . '/../libraries/Tcpdf/Tcpdf.php');
// require('../libraries/tc-lib-pdf-main/src/Tcpdf/Tcpdf.php');

// use \app\libraries\Tcpdf\Tcpdf;

class FacturaPDF //extends Tcpdf 
{

    public function Header() {
        // Encabezado de la factura
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'FACTURA', 0, false, 'C', 0, '', 0, false, 'M', 'M');

        // Línea divisoria
        $this->Ln(10);
    }

    public function Footer() {
        // Pie de página de la factura
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Gracias por su compra', 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

    public function generarFactura($result) {
        $this->AddPage();

        // Título del listado de materiales
        $this->SetFont('helvetica', '', 12);
        $this->Cell(0, 10, 'Listado de Materiales', 0, 1, 'L');

        // Cabeceras de la tabla
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(60, 10, 'Ítem', 1);
        $this->Cell(40, 10, 'Descripción', 1);
        $this->Cell(40, 10, 'Unidad', 1);
        $this->Cell(40, 10, 'Precio c/u', 1);
        $this->Cell(40, 10, 'Cantidad', 1);
        $this->Cell(40, 10, 'Suma', 1);
        // $this->Cell(50, 10, 'Total', 1);
        $this->Ln();

        $this->SetFont('helvetica', '', 12);
        $totalFactura = 0;

        // Itera a través de los materiales y agrega cada fila a la tabla
        foreach ($result['det_coti'] as $mat) {
            $this->Cell(60, 10, $mat['item_material'], 1);
            $this->Cell(60, 10, $mat['descripcion_material'], 1);
            $this->Cell(60, 10, $mat['unidad_material'], 1);
            $this->Cell(40, 10, $mat['precio'], 1);
            $this->Cell(40, 10, $mat['cantidad'], 1);
            $this->Cell(40, 10, $mat['precio'] * $mat['cantidad'], 1);
            // $this->Cell(40, 10, '$' . number_format($mat['precio'], 2), 1);
            // $total = $mat['cantidad'] * $mat['precio'];
            // $this->Cell(50, 10, '$' . number_format($total, 2), 1);
            $this->Ln();
            // $totalFactura += $total;
        }

        // Total de la factura
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(140, 10, 'Total:', 1);
        $this->Cell(50, 10, '$' . $result['total'], 1);
        // $this->Cell(50, 10, '$' . number_format($totalFactura, 2), 1);
    }
}

// Crear una instancia de la clase FacturaPDF
// $pdf = new FacturaPDF();

// Definir los materiales
// $materiales = [
//     ['nombre' => 'Material 1', 'cantidad' => 5, 'precio' => 10.00],
//     ['nombre' => 'Material 2', 'cantidad' => 3, 'precio' => 15.00],
//     ['nombre' => 'Material 3', 'cantidad' => 2, 'precio' => 20.00],
// ];

// Generar la factura con el listado de materiales
// $pdf->generarFactura($result);

// Generar el PDF y mostrarlo en el navegador
// $pdf->Output('factura.pdf', 'I');

?>