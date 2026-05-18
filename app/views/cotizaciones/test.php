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

            .total {
                margin-top: 20px;
                text-align: right;
            }
        </style>
    </head>
    <body>

        <div class="invoice">
            <div class="header">
                <h1>Factura Electrónica</h1>
                <h3>ID Cotización: ' . $id_coti . '</h3>
            </div>

            <div class="bill-to">
                <h2>Cliente:</h2>
                <p>Nombre del Cliente</p>
                <p>Dirección del Cliente</p>
                <p>Ciudad, País</p>
            </div>

            <div class="ship-to">
                <h2>Información de Envío:</h2>
                <p>Nombre del Cliente</p>
                <p>Dirección de Envío</p>
                <p>Ciudad, País</p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Descripción</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Producto 1</td>
                        <td>2</td>
                        <td>$50.00</td>
                        <td>$100.00</td>
                    </tr>
                    <tr>
                        <td>Producto 2</td>
                        <td>1</td>
                        <td>$75.00</td>
                        <td>$75.00</td>
                    </tr>
                </tbody>
            </table>

            <div class="total">
                <p>Total: $175.00</p>
            </div>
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
