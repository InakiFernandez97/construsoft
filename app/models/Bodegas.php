<?php


class BodegasModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }

    public function bodega($id_bod)
    {
        $this->db->query("SELECT bd.id, bd.stock, 
            item.item_material, item.descripcion_material, item.unidad_material 
                FROM bodega_detalle as bd, materiales as item 
                    WHERE bd.id_bodega = :id_bod AND item.id_material = bd.id_item");
        $this->db->bind(':id_bod', $id_bod);
        $bodega['items'] = $this->db->resultSet();

        $this->db->query("SELECT id_proyecto AS id_proy FROM bodega WHERE id = :id_bod");
        $this->db->bind(':id_bod', $id_bod);
        $bodega['id_proy'] = $this->db->single()['id_proy'];

        // print_r($bodega);
        return $bodega;
    }

    public function addMatBod($id_proy, $id_bod, $id_item)
    {
        // print_r($id_proy);
        // print_r($id_bod);
        // print_r($id_item);

        $this->db->beginTransaction(); // Iniciar la transacción

        try {
            // NUEVO ÍTEM EN BODEGA
            $this->db->query('INSERT INTO bodega_detalle (id_bodega, id_item, stock) 
                            VALUES (:id_bod, :id_item, 0)');
            $this->db->bind(':id_bod', $id_bod);
            $this->db->bind(':id_item', $id_item);
            $this->db->execute();

            $id_bd = $this->db->lastInsertId();

            // REGISTRO EN LOG
            $this->db->query('INSERT INTO bod_proy_log (id_bd, id_proy, id_item, stock, accion, date_time) 
                VALUES (:id_bd, :id_proy, :id_item, :stock, :accion, :date_time)');
            $this->db->bind(':id_bd', $id_bd);
            $this->db->bind(':id_proy', $id_proy);
            $this->db->bind(':id_item', $id_item);
            $this->db->bind(':stock', 0);
            $this->db->bind(':accion', 1);
            $this->db->bind(':date_time', date('Y-m-d H:i:s'));
            $this->db->execute();

            $this->db->endTransaction(); // Finalizar la transacción
            return 1;
        } catch (Exception $e) {
            $this->db->cancelTransaction(); // Cancelar la transacción en caso de error
            return 0;
        }
    }

    public function modMatBod($id_bd)
    {
        $this->db->query("SELECT bd.id AS id_bd, bd.stock, item.id_material, 
            item.item_material, item.descripcion_material, item.unidad_material 
                FROM bodega_detalle as bd, materiales as item 
                    WHERE bd.id = :id_bd AND item.id_material = bd.id_item");
        $this->db->bind(':id_bd', $id_bd);
        return $this->db->single();
    }

    public function updMatBod($id_bd, $id_proy, $id_item, $stock)
    {
        $this->db->beginTransaction(); // Iniciar la transacción

        try {
            // AÑADIR STOCK
            $this->db->query('UPDATE bodega_detalle SET stock = stock + :stock WHERE id = :id_bd');
            $this->db->bind(':id_bd', $id_bd);
            $this->db->bind(':stock', $stock);
            $this->db->execute();

            // REGISTRO EN LOG
            $this->db->query('INSERT INTO bod_proy_log (id_bd, id_proy, id_item, stock, accion, date_time) 
                VALUES (:id_bd, :id_proy, :id_item, :stock, :accion, :date_time)');
            $this->db->bind(':id_bd', $id_bd);
            $this->db->bind(':id_proy', $id_proy);
            $this->db->bind(':id_item', $id_item);
            $this->db->bind(':stock', $stock);
            $this->db->bind(':accion', 1);
            $this->db->bind(':date_time', date('Y-m-d H:i:s'));
            $this->db->execute();

            $this->db->endTransaction(); // Finalizar la transacción
            return 1;
        } catch (Exception $e) {
            $this->db->cancelTransaction(); // Cancelar la transacción en caso de error
            return 0;
        }
    }

    public function getStockItemBod($id_bod, $id_item)
    {
        $this->db->query('SELECT stock 
            FROM bodega_detalle 
            WHERE id_bodega = :id_bod 
                AND id_item = :id_item');
        $this->db->bind(':id_bod', $id_bod);
        $this->db->bind(':id_item', $id_item);
        return $this->db->single();
    }

    public function bodegasALL()
    {
        $this->db->query("SELECT id, nombre_bodega, razon_social_empresa, rut_empresa FROM bodega AS b, proyectos AS p, empresas AS e WHERE b.id_proyecto = p.id_proyecto AND p.cliente_proyecto= e.id_empresa");
        return $this->db->resultSet();
    }

    public function materialAll()
    {
        $this->db->query("SELECT * FROM materiales");
        return $this->db->resultSet();
    }

    public function nuevoItem($post)
    {
        // print_r($post);
       // $ingreso = date("Y-m-d");
        $this->db->query('INSERT INTO materiales (item_material, descripcion_material, unidad_material)
                            VALUES (:item_material, :descripcion_material, :unidad_material)');

        $this->db->bind(':item_material', $post['item']);
        $this->db->bind(':descripcion_material', $post['descripcion']);
        $this->db->bind(':unidad_material', $post['medida'] == 0 ? '' : $post['medida']);

        return $this->db->execute();
        // return $this->db->lastInsertId();
    }

    public function modificarMaterial($id)
    {
        $this->db->query('SELECT * FROM materiales WHERE id_material = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateMaterial($post)
    {
        $this->db->query('UPDATE materiales SET item_material = :item_material,
                            descripcion_material = :descripcion_material,
                            unidad_material = :unidad_material
                            WHERE id_material = :id');

        $this->db->bind(':item_material', $post['item']);
        $this->db->bind(':descripcion_material', $post['descripcion']);
        $this->db->bind(':unidad_material', $post['medida'] == 0 ? '' : $post['medida']);


        $this->db->bind(':id', $post[ 'idMaterial' ]);

        return $this->db->execute();
    }

    public function eliminarMaterial($id)
    {
        $this->db->query('UPDATE materiales SET estado = 0 WHERE id_material = :id');
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }

    public function nuevaBodega($id, $nombre)
    {
        // print_r($post);
        $hoy = date("Y-m-d");
        $this->db->query('INSERT INTO bodega (nombre_bodega, fecha_creacion, id_proyecto)
                            VALUES (:nombre_bodega, :fecha_creacion, :id_proyecto)');

        $this->db->bind(':nombre_bodega', $nombre);
        $this->db->bind(':fecha_creacion', $hoy);
        $this->db->bind(':id_proyecto', $id);

        return $this->db->execute();
        // return $this->db->lastInsertId();
    }

    public function pedMat()
    {
        // print_r($post);
    }

    public function getItemBod($id_bod, $id_item)
    {
        $this->db->query('SELECT COUNT(*) AS count FROM bodega_detalle
            WHERE id_bodega = :id_bod AND id_item = :id_item');
        $this->db->bind(':id_bod', $id_bod);
        $this->db->bind(':id_item', $id_item);
        return $this->db->single();
    }
}