<?php


class ProyectosModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }


    public function proyectosAll()
    {
        $this->db->query("SELECT p.id_proyecto, e.rut_empresa, e.razon_social_empresa, p.nombre_proyecto, s.nombre_estado, p.fecha_inicio, p.fecha_termino, p.avance  FROM proyectos AS p, status_proyecto AS s, empresas AS e WHERE p.status_proyecto= s.id_estado AND p.cliente_proyecto = e.id_empresa ORDER BY p.id_proyecto, e.rut_empresa, e.razon_social_empresa, p.nombre_proyecto, s.nombre_estado, p.fecha_inicio, p.fecha_termino, p.avance ASC");
        return $this->db->resultSet();
    }

    public function estadosProyecto()
    {
        $this->db->query("SELECT * FROM status_proyecto");
        return $this->db->resultSet();
    }
    public function selectClientes()
    {
        $this->db->query("SELECT * FROM empresas");
        return $this->db->resultSet();
    }
    public function estadosProceso()
    {
        $this->db->query("SELECT * FROM estado_procesos");
        return $this->db->resultSet();
    }

    public function detalleProceso($id)
    {
        $this->db->query("SELECT * FROM proyecto_detalle AS pd, estado_procesos AS ep WHERE pd.estado = ep.id AND pd.id_proyecto = :id");
        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }

    public function liderProyecto()
    {
        $this->db->query("SELECT * FROM usuarios Where liderProyecto = :lider");
        $this->db->bind(':lider', 1);
        return $this->db->resultSet();
    }
    public function insertoProyecto($post)
    {

        //print_r($post);
        $this->db->query("INSERT INTO proyectos(nombre_proyecto,
                                                descripcion_proyecto,
                                                status_proyecto,
                                                cliente_proyecto,
                                                lider_proyecto,
                                                fecha_inicio,
                                                fecha_termino,
                                                ubicacion_proyecto,
                                                presupuesto_proyecto,
                                                notas_proyecto)
				                        VALUES (:nombre_proyecto,
                                                :descripcion_proyecto,
                                                :status_proyecto,
                                                :cliente_proyecto,
                                                :lider_proyecto,
                                                :fecha_inicio,
                                                :fecha_termino,
                                                :ubicacion_proyecto,
                                                :presupuesto_proyecto,
                                                :notas_proyecto)");

        $this->db->bind(':nombre_proyecto', $post[ 'proyecto' ]);
        $this->db->bind(':descripcion_proyecto', $post[ 'descripcion' ]);
        $this->db->bind(':status_proyecto', $post[ 'status' ]);
        $this->db->bind(':cliente_proyecto', $post[ 'cliente' ]);
        $this->db->bind(':lider_proyecto', $post[ 'lider' ]);
        $this->db->bind(':fecha_inicio', $post[ 'inicio' ]);
        $this->db->bind(':fecha_termino', $post[ 'fin' ]);
        $this->db->bind(':ubicacion_proyecto', $post[ 'ubicacion' ]);
        $this->db->bind(':presupuesto_proyecto', $post[ 'presupuesto' ]);
        $this->db->bind(':notas_proyecto', $post[ 'notas' ]);

        $this->db->execute();
        return $this->db->lastInsertId();

    }

    public function updateProyecto($post)
    {

        //print_r($post);
        $this->db->query("UPDATE proyectos SET nombre_proyecto=:nombre_proyecto,
                                                descripcion_proyecto=:descripcion_proyecto,
                                                status_proyecto=:status_proyecto,
                                                cliente_proyecto=:cliente_proyecto,
                                                lider_proyecto=:lider_proyecto,
                                                fecha_inicio=:fecha_inicio,
                                                fecha_termino=:fecha_termino,
                                                ubicacion_proyecto=:ubicacion_proyecto,
                                                presupuesto_proyecto=:presupuesto_proyecto,
                                                notas_proyecto=:notas_proyecto
                                                WHERE id_proyecto = :id");

        $this->db->bind(':nombre_proyecto', $post[ 'proyecto' ]);
        $this->db->bind(':descripcion_proyecto', $post[ 'descripcion' ]);
        $this->db->bind(':status_proyecto', $post[ 'status' ]);
        $this->db->bind(':cliente_proyecto', $post[ 'cliente' ]);
        $this->db->bind(':lider_proyecto', $post[ 'lider' ]);
        $this->db->bind(':fecha_inicio', $post[ 'inicio' ]);
        $this->db->bind(':fecha_termino', $post[ 'fin' ]);
        $this->db->bind(':ubicacion_proyecto', $post[ 'ubicacion' ]);
        $this->db->bind(':presupuesto_proyecto', $post[ 'presupuesto' ]);
        $this->db->bind(':notas_proyecto', $post[ 'notas' ]);
        $this->db->bind(':id', $post[ 'idProyecto' ]);

        return $this->db->execute();

    }

    public function proyectoId($post)
    {
        $condicion = $post[ 'id' ];
        $this->db->query("SELECT * FROM proyectos WHERE  id_proyecto=:id ");



        $this->db->bind(':id', $condicion);

        return $this->db->single();
    }

    public function proyectosIdFichal($id)
    {
        $this->db->query("SELECT * FROM proyectos AS p, status_proyecto AS s, usuarios AS u, empresas AS e WHERE p.status_proyecto= s.id_estado AND p.lider_proyecto = u.Id AND e.id_empresa= p.cliente_proyecto AND id_proyecto = :id ");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function gruposXProyecto($id)
    {
        $this->db->query("SELECT * FROM grupos AS gr, grupo_detalle AS gd, usuarios AS u Where gr.id_grupo = gd.id_grupo AND u.ID = gd.id_usuario AND id_proyecto = :proyecto");
        $this->db->bind(':proyecto', $id);

        return $this->db->resultSet();
    }

    public function selectGrupos($id)
    {
        $this->db->query("SELECT * FROM grupos WHERE  id_proyecto = :id_proyecto");
        $this->db->bind(':id_proyecto', $id);
        return $this->db->resultSet();
    }
    
    public function trabajadoresXGrupo($id)
    {
        $this->db->query("SELECT * FROM grupos_detalle WHERE  id_grupo = :grupo");
        $this->db->bind(':grupo', $id);

        return $this->db->resultSet();
    }
    
    public function nuevoGrupo($post)
    {

        //print_r($post);
        $this->db->query("INSERT INTO grupos(nombre_grupo, id_proyecto) VALUES (:nombre_grupo,:id_proyecto)");

        $this->db->bind(':nombre_grupo', $post[ 'nom' ]);
        $this->db->bind(':id_proyecto', $post[ 'proyecto' ]);
  

        $this->db->execute();
        //return $this->db->lastInsertId();

    }
    
    public function nuevaAsignacion($post)
    {

        //print_r($post);
        $this->db->query("INSERT INTO grupos_detalle(id_grupo, id_usuario, id_cargo) VALUES (:id_grupo,:id_usuario, :id_cargo)");

        $this->db->bind(':id_grupo', $post[ 'grupo' ]);
        $this->db->bind(':id_usuario', $post[ 'trabajador' ]);
         $this->db->bind(':id_cargo', $post[ 'funcion' ]);
  

        $this->db->execute();
        //return $this->db->lastInsertId();

    }

    public function addPro($post)
    {
        // print_r($post);
        $this->db->query('INSERT INTO `proyecto_detalle` 
            (id_proyecto, id_grupo, id_partida, des_pro, fecha_inicio, 
            fecha_termino, estado, avance_proceso, nota_proceso) VALUES 
            (:id_proy, :id_gr, :id_par, :des, :f_ini, 
            :f_ter, :est, :av_pro, :not)');

        $this->db->bind(':id_proy', $post['id_proy']);
        $this->db->bind(':id_gr', $post['id_gr']);
        $this->db->bind(':id_par', $post['id_par']);
        $this->db->bind(':des', $post['des']);
        $this->db->bind(':f_ini', $post['f_ini']);
        $this->db->bind(':f_ter', $post['f_ter']);
        $this->db->bind(':est', $post['est']);
        $this->db->bind(':av_pro', 10);
        $this->db->bind(':not', $post['not']);

        return $this->db->execute();
        //return $this->db->lastInsertId();
    }

    public function trabajadoresProyecto()
    {
        
        $this->db->query("SELECT * FROM trabajadores");


        return $this->db->resultSet();
    }
    
    
    public function gruposYTrabajadores($id)
    {
        
        $this->db->query("SELECT * FROM grupos AS g, grupos_detalle AS gd, trabajadores AS t WHERE 
                            g.id_proyecto = :id AND 
                            g.id_grupo = gd.id_grupo AND 
                            gd.id_usuario = t.id_trabajador 
                            ORDER BY g.id_grupo");

        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }

    public function getIdBod($id_proy)
    {
        $this->db->query('SELECT id FROM bodega WHERE id_proyecto = :id_proy'); // AND estado = 1');
        $this->db->bind(':id_proy', $id_proy);
        return $this->db->single();
    }

    // OBTIENE TODOS LOS ÍTEMS DEL PROCESO
    public function getItems($item, $id_bod)
    {
        $this->db->query('SELECT 
                i.id_material AS id_item, 
                i.item_material AS item, 
                i.descripcion_material AS des, 
                i.unidad_material AS uni, 
                bd.stock AS stock
            FROM materiales AS i, bodega_detalle AS bd WHERE estado = 1 
            AND i.id_material = bd.id_item AND bd.id_bodega = :id_bod 
            AND item_material LIKE :item');

        $this->db->bind(':item', '%'.$item.'%');
        $this->db->bind(':id_bod', $id_bod);
        $item_info = $this->db->resultSet();

        // print_r($item_info);
        return $item_info;
    }

    // OBTIENE LOS ÍTEMS DEL PROYECTO QUE NO ESTÁN EN EL PROCESO
    // public function getProItems($item, $id_bod, $id_pd)
    // {
    //     $this->db->query('SELECT bd.id_item, bp.*, i.item_material AS item, 
    //         i.descripcion_material AS des, i.unidad_material AS uni 
    //             FROM bodega_detalle AS bd, bod_pro AS bp, materiales AS i 
    //             WHERE bd.id_bodega = :id_bod AND bd.id = bp.id_bd AND bd.id_item = i.id_material
    //                 AND i.item_material LIKE :item');

    //     // $this->db->bind(':id_pd', $id_pd);
    //     $this->db->bind(':id_bod', $id_bod);
    //     $this->db->bind(':item', '%' . $item . '%');
    //     $item_info = $this->db->resultSet();

    //     return $item_info;
    // }

    // OBTIENE LOS ÍTEMS DEL PROYECTO QUE NO ESTÁN EN EL PROCESO
    // public function getProItems($item, $id_bod, $id_pd)
    // {
    //     $this->db->query('SELECT bd.id_item, bp.*, i.item_material AS item, 
    //         i.descripcion_material AS des, i.unidad_material AS uni 
    //             FROM bodega_detalle AS bd, bod_pro AS bp, materiales AS i 
    //             WHERE bd.id_bodega = :id_bod AND bd.id = bp.id_bd AND bp.id_pd != :id_pd AND bd.id_item = i.id_material
    //                 AND i.item_material LIKE :item');

    //     $this->db->bind(':id_pd', $id_pd);
    //     $this->db->bind(':id_bod', $id_bod);
    //     $this->db->bind(':item', '%' . $item . '%');
    //     $item_info = $this->db->resultSet();

    //     return $item_info;
    // }

    // OBTIENE LOS ÍTEMS DEL PROYECTO QUE NO ESTÁN EN EL PROCESO
    // public function getProItems($id_bod, $id_pd)
    // {
    //     $this->db->query('SELECT bp.id_bd, bp.id_pd FROM bod_pro bp, bodega_detalle bd 
    //         WHERE bp.id_bd = bd.id AND bd.id_bodega = :id_bod');
    //     $this->db->bind(':id_bod', $id_bod);
    //     $itsPro = $this->db->resultSet();
    //     $its = [];
    //     foreach ($itsPro as $key => $val) {
    //         if ($val['id_pd'] != $id_pd) {
    //             $its[$key] = $val['id_pd'];
    //         }
    //     }

    //     // $this->db->query('SELECT DISTINCT id_item FROM bod_pro AS bd WHERE id_pd IN (:its)');
    //     // $this->db->bind(':id_bod', implode(', ', $its));
    //     $this->db->query('SELECT DISTINCT id_item FROM bod_pro AS bd WHERE id_pd IN (' . implode(', ', $its) . ')');
    //     $idItems = $this->db->resultSet();
    //     $id_items = [];
    //     foreach ($idItems as $key => $val) {
    //         $id_items[$key] = $val['id_item'];
    //     }

    //     // $this->db->query('SELECT i.* FROM materiales i WHERE i.id_material IN (:id_items)');
    //     // $this->db->bind(':id_items', implode(', ', $idItems));
    //     $this->db->query('SELECT i.item_material AS item, i.descripcion_material AS des, i.unidad_material AS uni, bd.stock 
    //         FROM materiales i, bodega_detalle bd WHERE i.id_material IN (' . implode(', ', $id_items) . ') AND i.id_material = bd.id_item');
    //     $its_pro = $this->db->resultSet();

    //     // print_r($its_pro);
    //     return $its_pro;
    // }

    // OBTIENE LOS ÍTEMS DEL PROYECTO QUE NO ESTÁN EN EL PROCESO
    public function getProItems($id_bod, $id_pd, $item)
    {
        $this->db->query('SELECT id_item, stock FROM bodega_detalle WHERE id_bodega = :id_bod'); // ITEMS PROYECTO
        $this->db->bind(':id_bod', $id_bod);
        $itsProy = $this->db->resultSet();
        $its_proy = [];
        foreach ($itsProy as $key => $val) {
            $its_proy[$key] = $val['id_item'];
        }

        $this->db->query('SELECT id_item FROM bod_pro WHERE id_pd = :id_pd'); // ITEMS PROCESO
        $this->db->bind(':id_pd', $id_pd);
        $itsPro = $this->db->resultSet();
        $its_pro = [];
        foreach ($itsPro as $key => $val) {
            $its_pro[$key] = $val['id_item'];
        }

        $its = array_diff($its_proy, $its_pro);

        $this->db->query('SELECT m.id_material as id_item, 
                m.item_material AS item, 
                m.descripcion_material AS des, 
                m.unidad_material AS uni, bd.stock 
            FROM materiales m, bodega_detalle bd 
            WHERE id_material IN (' . implode(', ', $its) . ') 
                AND m.id_material = bd.id_item 
                AND bd.id_bodega = :id_bod 
                AND item_material LIKE :item');
        $this->db->bind(':id_bod', $id_bod);
        $this->db->bind(':item', '%'.$item.'%');
        $items = $this->db->resultSet();
        // print_r($item);

        // $this->db->query('SELECT stock FROM bodega_detalle
        //     WHERE id_bodega = :id_bod AND id_item = :id_item');
        // $this->db->bind(':id_item', $id_item);
        // $stock_items = $this->db->resultSet();
        // LÓGICA PARA AÑADIR EL STOCK A CADA ÍTEM

        // print_r($its_proy); print_r($its_pro); print_r($its); print_r($items);
        return $items;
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

    public function getStockItemBodPro($id_bp, $id_item)
    {
        $this->db->query('SELECT stock FROM bod_pro WHERE id = :id_bp AND id_item = :id_item');
        $this->db->bind(':id_bp', $id_bp);
        $this->db->bind(':id_item', $id_item);
        return $this->db->single();
    }

    public function imgProy($id_proy)
    {
        $this->db->query('SELECT * FROM gantt_img WHERE id_proy = :id_proy');
        $this->db->bind(':id_proy', $id_proy);
        return $this->db->single();
    }

    public function updImgProy($post, $route_file)
    {
        $this->db->query('UPDATE gantt_img
            SET file = :file WHERE id_proy = :id_proy');
        $this->db->bind(':id_proy', $post['id_proy_img']);
        $this->db->bind(':file', $route_file);
        return  $this->db->execute();
    }

    public function docsProy($id_proy)
    {
        $this->db->query('SELECT * FROM docs_proy WHERE id_proy = :id_proy');
        $this->db->bind(':id_proy', $id_proy);
        return $this->db->resultSet();
    }

    public function addDocProy($post, $route_file)
    {
        $this->db->query('INSERT INTO docs_proy (id_proy, file)
            VALUES (:id_proy, :file)');
        $this->db->bind(':id_proy', $post['id_proy_doc']);
        $this->db->bind(':file', $route_file);
        return  $this->db->execute();
    }

    public function showPros($id_proy)
    {
        $this->db->query('SELECT pd.*, par.id id_par, par.nombre nom_par FROM proyecto_detalle pd, itemizado par 
            WHERE pd.id_proyecto = :id_proy AND pd.id_partida = par.id');
        $this->db->bind(':id_proy', $id_proy);
        $pros = $this->db->resultSet();

        foreach ($pros as $key => $val) {

            $this->db->query('SELECT * FROM grupos WHERE id_proyecto = :id_proy');
            $this->db->bind(':id_proy', $id_proy);
            $pros[$key]['grupo'] = $this->db->single();

            $this->db->query('SELECT * FROM estado_procesos WHERE id = :id');
            $this->db->bind(':id', $val['estado']);
            $pros[$key]['estado'] = $this->db->single();

            $pros[$key]['prog_pro'] = $this->progPro(
                $val['fecha_inicio'], $val['fecha_termino']
            );
        }

        // print_r($pros[0]);
        return $pros;
    }

    // Verificar si se necesita solo el 'id_pd' o si también el 'id_proy'
    public function showPro($id_pd)
    {
        $this->db->query('SELECT pd.*, p.nombre_proyecto AS nom_proy, ep.nombre AS status, 
                pd.id_proyecto AS id_proy, i.id AS id_par, i.codigo AS cod_par, i.nombre AS nom_par 
            FROM proyecto_detalle AS pd, proyectos AS p, estado_procesos AS ep, itemizado AS i 
            WHERE pd.id = :id_pd AND p.id_proyecto = pd.id_proyecto AND ep.id = pd.estado AND i.id = pd.id_partida');
        $this->db->bind(':id_pd', $id_pd);
        $pro = $this->db->single();

        $this->db->query('SELECT bp.*, m.* 
            FROM bod_pro AS bp, materiales AS m 
            WHERE bp.id_pd = :id_pd AND m.id_material = bp.id_item');
        $this->db->bind(':id_pd', $id_pd);
        $pro['items'] = $this->db->resultSet();

        $this->db->query('SELECT * FROM grupos WHERE id_grupo = :id_grupo');
        $this->db->bind(':id_grupo', $pro['id_grupo']);
        $pro['grupo'] = $this->db->single();

        // ITEMS LOGS PROCESO
        $this->db->query('SELECT bpl.*, m.* 
            FROM bod_pro_log AS bpl, materiales AS m 
            WHERE bpl.id_pd = :id_pd AND m.id_material = bpl.id_item');
        $this->db->bind(':id_pd', $id_pd);
        $pro['items_logs'] = $this->db->resultSet();

        $pro['prog_pro'] = $this->progPro(
            $pro['fecha_inicio'], $pro['fecha_termino']
        );

        // print_r($pro);
        return $pro;
    }

    public function progPro($f_ini, $f_ter)
    {
        // Evita fatales por fechas vacias o invalidas.
        if (empty($f_ini) || empty($f_ter)) {
            return 0;
        }

        try {
            // Fecha de inicio del proyecto (puedes cambiarla a la fecha real)
            $fechaInicio = new DateTime($f_ini);

            // Fecha de término del proyecto (puedes cambiarla a la fecha real)
            $fechaTermino = new DateTime($f_ter);
        } catch (Exception $e) {
            return 0;
        }

        // Fecha actual
        $f_act = new DateTime();

        // Calcular el número total de días
        $intervaloTotal = $fechaInicio->diff($fechaTermino);
        $numeroTotalDias = $intervaloTotal->days;

        // Calcular el número de días transcurridos
        $intervaloTranscurrido = $fechaInicio->diff($f_act);
        $numeroDiasTranscurridos = $intervaloTranscurrido->days;

        // Si inicio y termino son el mismo dia, evitar division por cero.
        if ($numeroTotalDias <= 0) {
            return ($f_act >= $fechaTermino) ? 100 : 0;
        }

        // Calcular el porcentaje de avance
        $porcentajeAvance = ($numeroDiasTranscurridos / $numeroTotalDias) * 100;

        // Asegurarse de que el porcentaje esté en el rango de 0 a 100
        $porcentajeAvance = min(100, max(0, $porcentajeAvance));

        // echo "Porcentaje de avance: " . round($porcentajeAvance, 2) . "%";
        return round($porcentajeAvance, 2);
    }

    public function progProy($id_proy)
    {
        $this->db->query('SELECT * FROM proyecto_detalle 
            WHERE id_proyecto = :id_proy');
        $this->db->bind(':id_proy', $id_proy);
        $proy_det = $this->db->resultSet();

        // Inicializar variables para el cálculo del promedio ponderado
        $totalPeso = 0; // Suma de los porcentajes de cada proceso
        $progresoTotal = 0; // Progreso total del proyecto

        // Calcular el promedio ponderado
        foreach ($proy_det as $pd) {
            // $nombre = $pd["name"];
            $porcentaje = $pd["avance_proceso"];

            // Añadir el porcentaje al total ponderado
            $totalPeso += $porcentaje;

            // Calcular la contribución de este proceso al progreso total
            $contribucion = ($porcentaje / 100) * $porcentaje;
            $progresoTotal += $contribucion;
        }

        // Calcular el progreso total del proyecto
        if ($totalPeso > 0) {
            $progresoTotal = ($progresoTotal / $totalPeso) * 100;
        } else {
            $progresoTotal = 0;
        }

        $prog_proy = number_format($progresoTotal, 2);

        $this->db->query('UPDATE proyectos 
            SET avance = :prog_proy 
            WHERE id_proyecto = :id_proy');
        $this->db->bind(':id_proy', $id_proy);
        $this->db->bind(':prog_proy', $prog_proy);
        $this->db->execute();

        // print_r($pro_proy);
        return $prog_proy;
    }

    public function updAvPro($id_pd, $prog)
    {
        $this->db->query('UPDATE proyecto_detalle 
            SET avance_proceso = :prog 
            WHERE id = :id_pd');
        $this->db->bind(':id_pd', $id_pd);
        $this->db->bind(':prog', $prog);
        return $this->db->execute();
    }

    public function bodLogs($id_proy)
    {
        // ITEMS LOGS PROYECTO
        // FILTRAR POR PROYECTO
        $this->db->query('SELECT bpl.*, m.* 
            FROM bod_proy_log AS bpl, materiales AS m 
            WHERE bpl.id_proy = :id_proy AND m.id_material = bpl.id_item');
        $this->db->bind(':id_proy', $id_proy);
        $bod_logs = $this->db->resultSet();

        // print_r($items);
        return $bod_logs;
    }

    public function regPedMat($id_proy, $id_item)
    {
        // print_r($post);
        $this->db->query('INSERT INTO `ped_mat_log` 
            (id_proy, id_item, date_time) VALUES 
            (:id_proy, :id_item, :date_time)');

        $this->db->bind(':id_proy', $id_proy);
        $this->db->bind(':id_item', $id_item);
        $this->db->bind(':date_time', date('Y-m-d H:i:s'));

        return $this->db->execute();
        //return $this->db->lastInsertId();
    }

    public function pedMatLogs($id_proy)
    {
        $this->db->query('SELECT pml.*, 
                m.item_material AS item, 
                m.descripcion_material AS des, 
                m.unidad_material AS uni 
            FROM ped_mat_log pml, materiales m 
            WHERE pml.id_proy = :id_proy 
                AND m.id_material = pml.id_item');
        $this->db->bind(':id_proy', $id_proy);
        $ped_mat_logs = $this->db->resultSet();

        // print_r($ped_mat_logs);
        return $ped_mat_logs;
    }

    // public function addMatPro($id_bod, $id_pd, $id_item, $stock)
    // {
    //     $this->db->query('UPDATE bodega_detalle SET stock = stock - :stock_pro 
    //         WHERE id_bodega = :id_bod AND id_item = :id_item');
    //     $this->db->bind(':stock_pro', $stock);
    //     $this->db->bind(':id_bod', $id_bod);
    //     $this->db->bind(':id_item', $id_item);
    //     $this->db->execute();

    //     $this->db->query('INSERT INTO bod_pro (id_pd, id_item, stock) 
    //                         VALUES (:id_pro, :id_item, :stock)');
    //     $this->db->bind(':id_pd', $id_pro);
    //     $this->db->bind(':id_item', $id_item);
    //     $this->db->bind(':stock', $stock);
    //     return $this->db->execute();
    // }

    public function addMatPro($id_bod, $id_pd, $id_item, $stock)
    {
        $this->db->beginTransaction(); // Iniciar la transacción

        try {
            // Primera consulta
            $this->db->query('UPDATE bodega_detalle SET stock = stock - :stock_pro WHERE id_bodega = :id_bod AND id_item = :id_item');
            $this->db->bind(':stock_pro', $stock);
            $this->db->bind(':id_bod', $id_bod);
            $this->db->bind(':id_item', $id_item);
            $this->db->execute();

            // Segunda consulta
            $this->db->query('INSERT INTO bod_pro (id_pd, id_item, stock) VALUES (:id_pd, :id_item, :stock)');
            $this->db->bind(':id_pd', $id_pd);
            $this->db->bind(':id_item', $id_item);
            $this->db->bind(':stock', $stock);
            $this->db->execute();

            $id_bp = $this->db->lastInsertId();

            // Tercera consulta
            $this->db->query('INSERT INTO bod_pro_log (id_bp, id_pd, id_item, stock, accion, date_time) 
                VALUES (:id_bp, :id_pd, :id_item, :stock, :accion, :date_time)');
            $this->db->bind(':id_bp', $id_bp);
            $this->db->bind(':id_pd', $id_pd);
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

    public function modMatProBod($id_bp)
    {
        $this->db->query("SELECT bp.id AS id_bp, bp.stock, m.id_material AS id_item, 
                m.item_material AS item, m.descripcion_material AS des, m.unidad_material AS uni 
            FROM bod_pro as bp, materiales as m WHERE bp.id = :id_bp AND m.id_material = bp.id_item");
        $this->db->bind(':id_bp', $id_bp);
        $item = $this->db->single();
        // print_r($item);
        return $item;
    }

    public function conMatProBod($id_bp, $id_pd, $id_item, $stock)
    {
        $this->db->beginTransaction(); // Iniciar la transacción

        try {
            // AÑADIR STOCK
            $this->db->query('UPDATE bod_pro SET stock = stock - :stock WHERE id = :id_bp');
            $this->db->bind(':id_bp', $id_bp);
            $this->db->bind(':stock', $stock);
            $this->db->execute();

            // REGISTRO EN LOG
            $this->db->query('INSERT INTO bod_pro_log (id_bp, id_pd, id_item, stock, accion, date_time) 
                VALUES (:id_bp, :id_pd, :id_item, :stock, :accion, :date_time)');
            $this->db->bind(':id_bp', $id_bp);
            $this->db->bind(':id_pd', $id_pd);
            $this->db->bind(':id_item', $id_item);
            $this->db->bind(':stock', $stock);
            $this->db->bind(':accion', 0);
            $this->db->bind(':date_time', date('Y-m-d H:i:s'));
            $this->db->execute();

            $this->db->endTransaction(); // Finalizar la transacción
            return 1;
        } catch (Exception $e) {
            $this->db->cancelTransaction(); // Cancelar la transacción en caso de error
            return 0;
        }
    }


    public function misProyectos($id)
    {
        $this->db->query("SELECT * FROM proyectos AS p, status_proyecto AS s WHERE p.status_proyecto= s.id_estado AND p.cliente_proyecto = :cliente");
        $this->db->bind(':cliente', $id);
        return $this->db->resultSet();
    }

    public function partidas()
    {
        $this->db->query("SELECT * FROM itemizado");
        return $this->db->resultSet();
    }

    public function addPart($code, $name)
    {
        $this->db->query('INSERT INTO itemizado (codigo, nombre, estado) VALUES (:code, :name, :status)');
        $this->db->bind(':code', $code);
        $this->db->bind(':name', $name);
        $this->db->bind(':status', true);
        return $this->db->execute();
    }

    public function editPart($id_part)
    {
        $this->db->query('SELECT * FROM itemizado WHERE id = :id_part');
        $this->db->bind(':id_part', $id_part);
        return $this->db->single();
    }

    public function updPart($id_part, $code, $name)
    {
        $this->db->query('UPDATE itemizado 
            SET codigo = :code, nombre = :name 
            WHERE id = :id_part');
        $this->db->bind(':id_part', $id_part);
        $this->db->bind(':code', $code);
        $this->db->bind(':name', $name);
        return $this->db->execute();
    }

    public function delPart($id_part)
    {
        $this->db->query('UPDATE itemizado SET estado = :status 
            WHERE id = :id_part');
        $this->db->bind(':status', false);
        $this->db->bind(':id_part', $id_part);
        return $this->db->execute();
    }
}