<?php

require_once('FacturaPDF.php');
// use \FacturaPDF;

class CotisModel extends FacturaPDF
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }

    /**	  Reporte Disponibles **/
    public function cotisALL($id_usr)
    {
        $this->db->query('SELECT * FROM cotizacion WHERE id_usr = :id_usr AND estado = 1');
        $this->db->bind(':id_usr', $id_usr);
        $cotis = $this->db->resultSet();

        foreach ($cotis as $key => $val) {
        
            // $this->db->query('SELECT rut, nombre, apellido FROM usuarios WHERE Id = :id_usr AND activo = 0');
            // $this->db->bind(':id_usr', $val['id_usr']);
            // $cotis[$key]['usr'] = $this->db->single();

            $this->db->query('SELECT * FROM cotizacion_detalle WHERE id_coti = :id_coti AND estado = 1');
            $this->db->bind(':id_coti', $val['id']);
            $detalles = $this->db->resultSet();

            $subtotal = 0;
            foreach ($detalles as $detalle) {
                $subtotal += $detalle['precio'] * $detalle['cantidad'];
            }

            $this->db->query('UPDATE cotizacion SET subtotal = :subtotal WHERE id = :id');
            $this->db->bind(':id', $val['id']);
            $this->db->bind(':subtotal', $subtotal);
            $this->db->execute();

            $cotis[$key]['subtotal'] = $subtotal;
            $iva = $cotis[$key]['iva'] = $subtotal * 0.19;
            $cotis[$key]['total'] = $subtotal + $iva;
        }

        // print_r($cotis);
        return $cotis;
    }

    public function cotisByEmpresa($id_empresa)
    {
        $this->db->query('SELECT email_empresa, email_encargado_empresa FROM empresas WHERE id_empresa = :id_empresa');
        $this->db->bind(':id_empresa', $id_empresa);
        $empresa = $this->db->single();

        if (!$empresa || !is_array($empresa)) {
            return array();
        }

        $emailEmpresa = isset($empresa['email_empresa']) ? trim((string)$empresa['email_empresa']) : '';
        $emailEncargado = isset($empresa['email_encargado_empresa']) ? trim((string)$empresa['email_encargado_empresa']) : '';

        if ($emailEmpresa === '' && $emailEncargado === '') {
            return array();
        }

        if ($emailEmpresa !== '' && $emailEncargado !== '') {
            $this->db->query('SELECT * FROM cotizacion
                WHERE estado = 1 AND (email = :email_empresa OR email = :email_encargado)
                ORDER BY id DESC');
            $this->db->bind(':email_empresa', $emailEmpresa);
            $this->db->bind(':email_encargado', $emailEncargado);
        } else {
            $emailFiltro = $emailEmpresa !== '' ? $emailEmpresa : $emailEncargado;
            $this->db->query('SELECT * FROM cotizacion
                WHERE estado = 1 AND email = :email_filtro
                ORDER BY id DESC');
            $this->db->bind(':email_filtro', $emailFiltro);
        }

        $cotis = $this->db->resultSet();

        foreach ($cotis as $key => $val) {
            $this->db->query('SELECT * FROM cotizacion_detalle WHERE id_coti = :id_coti AND estado = 1');
            $this->db->bind(':id_coti', $val['id']);
            $detalles = $this->db->resultSet();

            $subtotal = 0;
            foreach ($detalles as $detalle) {
                $subtotal += $detalle['precio'] * $detalle['cantidad'];
            }

            $this->db->query('UPDATE cotizacion SET subtotal = :subtotal WHERE id = :id');
            $this->db->bind(':id', $val['id']);
            $this->db->bind(':subtotal', $subtotal);
            $this->db->execute();

            $cotis[$key]['subtotal'] = $subtotal;
            $iva = $cotis[$key]['iva'] = $subtotal * 0.19;
            $cotis[$key]['total'] = $subtotal + $iva;
        }

        return $cotis;
    }

    // public function cotisALL()
    // {
    //     $this->db->query('SELECT c.*, u.rut, u.nombre, u.apellido,
    //                             SUM(cd.precio * cd.cantidad) AS total
    //                     FROM cotizacion c
    //                     JOIN usuarios u ON c.id_usr = u.Id
    //                     JOIN cotizacion_detalle cd ON c.id = cd.id_coti
    //                     WHERE c.estado = 1 AND cd.estado = 1
    //                     GROUP BY c.id');
        
    //     $cotis = $this->db->resultSet();
        
    //     return $cotis;
    // }

    // Variables SQL & Nombres 'cotizacion'
    /* 
        id

        id_usr
        total

        estado
    */

    // Variables SQL & Nombres 'cotizacion_detalle'
    /* 
        id

        id_coti
        id_item
        precio
        cantidad

        estado
    */

    // Variables SQL & Nombres 'materiales'
    /* 
        id_material

        item_material
        descripcion_material
        unidad_material

        estado
    */

    // public function detCoti($id)
    // {
    //     $this->db->query('SELECT * FROM cotizacion_detalle WHERE id_coti = :id');
    //     $this->db->bind(':id', $id);
    //     $det_coti = $this->db->resultSet();

    //     foreach ($det_coti as $key => $val) {
        
    //         $this->db->query('SELECT * FROM materiales WHERE id_material = :id_item AND estado = 1');
    //         $this->db->bind(':id_item', $val['id_item']);
        
    //         $det_coti[$key]['item'] = $this->db->single();
    //     }

    //     print_r($det_coti);
    //     return $det_coti;
    // }

    public function detCoti($id_coti)
    {
        $this->db->query('SELECT * FROM cotizacion 
            WHERE id = :id_coti AND estado = 1');
        $this->db->bind(':id_coti', $id_coti);
        $cli = $this->db->single();

        $this->db->query('SELECT cd.*, i.item_material, i.descripcion_material, i.unidad_material 
            FROM cotizacion_detalle cd LEFT JOIN materiales i ON cd.id_item = i.id_material WHERE cd.estado = 1 AND cd.id_coti = :id');
        $this->db->bind(':id', $id_coti);
        $det_coti = $this->db->resultSet();

        $subtotal = 0;
        foreach ($det_coti as $det) {
            $subtotal += $det['precio'] * $det['cantidad'];
        }

        $iva = $subtotal * 0.19;
        $total = $subtotal + $iva;

        $result = array(
            'cli' => $cli,
            'det_coti' => $det_coti,
            'subtotal' => $subtotal,
            'iva' => $iva,
            'total' => $total
        );

        // print_r($result);
        return $result;
    }

    // public function getItem($item)
    // {
    //     $this->db->query('SELECT 
    //             id_material AS id_item, 
    //             item_material AS item,
    //             descripcion_material AS des,
    //             unidad_material AS uni
    //         FROM materiales WHERE estado = 1 
    //         AND item_material LIKE :item LIMIT 1');
    //     $this->db->bind(':item', '%'.$item.'%');
    //     $item_info = $this->db->single();

    //     return $item_info;
    // }

    public function getItems($item)
    {
        $this->db->query('SELECT 
                id_material AS id_item, 
                item_material AS item,
                descripcion_material AS des,
                unidad_material AS uni
            FROM materiales WHERE estado = 1 
            AND item_material LIKE :item LIMIT 10');
        $this->db->bind(':item', '%'.strtoupper($item).'%');
        $item_info = $this->db->resultSet();

        return $item_info;
    }

    public function addCoti($id_usr)
    {
        $this->db->query('INSERT INTO cotizacion (id_usr) VALUES (:id_usr)');

        $this->db->bind(':id_usr', $id_usr);

        $this->db->execute();

        return $this->db->lastInsertId();
    }

    public function saveCliCoti($id_coti, $name, $surname, $phone, $email)
    {
        $this->db->query('UPDATE cotizacion 
            SET name = :name, surname = :surname, phone = :phone, email = :email
            WHERE id = :id_coti');
        $this->db->bind(':name', $name);
        $this->db->bind(':surname', $surname);
        $this->db->bind(':phone', $phone);
        $this->db->bind(':email', $email);
        $this->db->bind(':id_coti', $id_coti);
        return $this->db->execute();
    }

    public function addItem($post)
    {
        $this->db->query('INSERT INTO cotizacion_detalle (id_coti, id_item, precio, cantidad) 
                            VALUES (:id_coti, :id_item, :pre, :can)');

        // $this->db->query('UPDATE cotizacion
        //         SET total = (
        //             SELECT SUM(precio * cantidad)
        //             FROM cotizacion_detalle
        //             WHERE id_coti = :id_coti
        //         )
        //         WHERE id = :id_coti;');

        $this->db->bind(':id_coti', $post['id_coti']);
        $this->db->bind(':id_item', $post['id_item']);
        $this->db->bind(':pre', $post['pre']);
        $this->db->bind(':can', $post['can']);

        return $this->db->execute();
    }

    public function delItem($id)
    {
        $this->db->query('UPDATE cotizacion_detalle SET estado = 0 WHERE id = :id');
        $this->db->bind(':id', $id);
        
        return $this->db->execute();
    }

    public function existCoti($id_coti)
    {
        $this->db->query('SELECT * FROM cotizacion WHERE id = :id_coti');
        $this->db->bind(':id_coti', $id_coti);
        $coti = $this->db->single();
        return $coti;
    }

    public function factPdf($result)
    {
        // Crear una instancia de la clase FacturaPDF
        $pdf = new FacturaPDF();

        // Generar la factura con el listado de materiales
        $pdf->generarFactura($result);

        // Generar el PDF y mostrarlo en el navegador
        $pdf->Output('factura.pdf', 'I');
    }
}