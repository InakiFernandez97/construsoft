<?php
require APP_PATH . '/app/libraries/dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$html = '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Factura Electrónica</title>
        <style>
            body {
                font-family: Arial, sans-serif;
            }

            .invoice {
                border: 1px solid #ccc;
                padding: 20px;
                max-width: 600px;
                margin: 0 auto;
            }

            .header {
                text-align: center;
                margin-bottom: 20px;
            }

            .bill-to, .ship-to {
                margin-bottom: 20px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }

            th {
                background-color: #f2f2f2;
            }

            // .subtotal {
                // margin-top: 20px;
                // text-align: left;
                // width: 33%;
            // }

            // .iva {
                // margin-top: 20px;
                // text-align: center;
                // width: 34%;
            // }

            // .total {
                // margin-top: 20px;
            //     text-align: right;
            //     width: 33%;
            // }

            // .totals {
            //     display: flex;
            //     justify-content: space-between;
            //     margin-top: 20px;
            // }
        
            // .subtotal, .iva, .total {
            //     flex-grow: 1;
            //     text-align: center;
            // }
        </style>
    </head>
    <body>

        <div class="invoice">
            <div class="header">
                <h1>Factura Electrónica</h1>
                <h3>ID Cotización: ' . $id_coti . '</h3>
            </div>

            <div class="bill-to">
                <h2>Datos Cliente:</h2>
                <p>Nombre: 
                    <b>' . $cli['name'] . '</b>
                </p>
                <p>Apellido: 
                    <b>' . $cli['surname'] . '</b>
                </p>
                <p>Teléfono: 
                    <b>' . $cli['phone'] . '</b>
                </p>
                <p>Correo: 
                    <b>' . $cli['email'] . '</b>
                </p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th class="col-2">Ítem</th>
                        <th class="col-4">Descripción</th>
                        <th class="col-2">Unidad</th>
                        <th class="col-1">Cantidad</th>
                        <th class="col-1">Precio c/u</th>
                        <th class="col-2">SubTotal</th>
                    </tr>
                </thead>
                <tbody>';

// Iterar sobre $det_coti y concatenar las filas a la cadena HTML
foreach ($det_coti as $det) {
    $html .= '
                    <tr>
                        <td>' . $det['item_material'] . '</td>
                        <td>' . $det['descripcion_material'] . '</td>
                        <td>' . $det['unidad_material'] . '</td>
                        <td>' . $det['cantidad'] . '</td>
                        <td>$ ' . $det['precio'] . '</td>
                        <td>$ ' . $det['precio'] * $det['cantidad'] . '</td>
                    </tr>';
}

$html .= '
                </tbody>

                <tfoot class="" style="background-color: rgba(0,0,0,.075); font-size: 14px;">
                        <tr>
                            <td class="border-bottom bg-light"><b>SUBTOTAL</b></td>
                            <td class="border-bottom">$ ' . $subtotal . '</td>
                            <td class="border-bottom bg-light"><b>IVA<!-- (19%)--></b></td>
                            <td class="border-bottom">$ ' . $iva . ' </td>
                            <td class="border-bottom bg-light"><b>TOTAL</b></td>
                            <td class="border-bottom">$ ' . $total . '</td>
                        </tr>
                    </tfoot>

            </table>

            <!--
            <div class="" style="margin-top: 20px;">

                <b class="subtotal">SUBTOTAL: </b>$ ' . $subtotal . '

                <b class="iva">IVA: </b>$ ' . $iva . '

                <b class="total">TOTAL: </b>$ ' . $total . '

            </div>
            -->

            <table>
            </table>

        </div>

    </body>
    </html>
';


// Cargar el HTML de la factura
// $html = file_get_contents('ruta_del_archivo.html');

// Crear una instancia de Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);

$dompdf = new Dompdf($options);

// Cargar el HTML en Dompdf
$dompdf->loadHtml($html);

// Establecer el tamaño del papel (opcional)
$dompdf->setPaper('A4', 'portrait');

// Renderizar el PDF (output a la pantalla o guardar en un archivo)
$dompdf->render();

// Salida del PDF en el navegador
$dompdf->stream('factura.pdf', array('Attachment' => 0));
