
<?php


class TrabajadoresModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }


    /**	  Reporte Disponibles **/
    public function trabajadoresALL()
    {
        $this->db->query('SELECT * FROM trabajadores WHERE estado_trabajador = 1');
        return $this->db->resultSet();
    }

    // Variables SQL
    /* 
        id_trabajador

        rut_trabajador
        nombre_trabajador
        apellido_trabajador
        edad_trabajador
        domicilio_trabajador
        nacionalidad_trabajador
        profesion_trabajador
        experiencia_trabajador
        tipo_contrato_trabajador
        
        estado_trabajador
    */

    // Variables Nombres
    /* 
        id

        rut
        nombre
        apellido
        edad
        domicilio
        nacionalidad
        profesion
        experiencia
        tipo_contrato
        
        estado
    */

    public function nuevoTrabajador($post)
    {
        $this->db->query('INSERT INTO trabajadores (rut_trabajador, nombre_trabajador, apellido_trabajador, edad_trabajador, 
            domicilio_trabajador, nacionalidad_trabajador, profesion_trabajador, experiencia_trabajador, tipo_contrato_trabajador)
				VALUES (:rut, :nombre, :apellido, :edad, :domicilio, :nacionalidad, :profesion, :experiencia, :tipo_contrato)');

        $this->db->bind(':rut', $post['rut']);
        $this->db->bind(':nombre', $post['nombre']);
        $this->db->bind(':apellido', $post['apellido']);
        $this->db->bind(':edad', $post['edad']);
        $this->db->bind(':domicilio', $post['domicilio']);
        $this->db->bind(':nacionalidad', $post['nacionalidad']);
        $this->db->bind(':profesion', $post['profesion']);
        $this->db->bind(':experiencia', $post['experiencia']);
        $this->db->bind(':tipo_contrato', $post['tipo_contrato']);

        return  $this->db->execute();
    }

    public function infoTra($id)
    {
        $this->db->query('SELECT * FROM trabajadores WHERE id_trabajador = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateTrabajador($post)
    {
        $this->db->query('UPDATE trabajadores SET rut_trabajador = :rut, nombre_trabajador = :nombre, 
            apellido_trabajador = :apellido, edad_trabajador = :edad, domicilio_trabajador = :domicilio, 
            nacionalidad_trabajador = :nacionalidad, profesion_trabajador = :profesion, 
            experiencia_trabajador = :experiencia, tipo_contrato_trabajador = :tipo_contrato
            WHERE id_trabajador = :id');

        $this->db->bind(':id', $post['id']);
        $this->db->bind(':rut', $post['rut']);
        $this->db->bind(':nombre', $post['nombre']);
        $this->db->bind(':apellido', $post['apellido']);
        $this->db->bind(':edad', $post['edad']);
        $this->db->bind(':domicilio', $post['domicilio']);
        $this->db->bind(':nacionalidad', $post['nacionalidad']);
        $this->db->bind(':profesion', $post['profesion']);
        $this->db->bind(':experiencia', $post['experiencia']);
        $this->db->bind(':tipo_contrato', $post['tipo_contrato']);

        return $this->db->execute();
    }
    
    public function eliminarTrabajador($id)
    {
        $this->db->query('UPDATE trabajadores SET estado_trabajador = 0 
            WHERE id_trabajador = :id');
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }

    public function traDocs($id)
    {
        $this->db->query('SELECT * FROM trabajador_detalle WHERE id_trabajador = :id AND estado = 1');
        $this->db->bind(':id', $id);
        return $this->db->resultSet();
    }

    public function newDoc($post, $ruta_doc)
    {
        $this->db->query('INSERT INTO trabajador_detalle 
            (id_trabajador, item_detalle, item_obs, item_documento)
				VALUES (:id_tra, :det, :obs, :doc)');

        $this->db->bind(':id_tra', $post['id_tra']);
        $this->db->bind(':det', $post['det']);
        $this->db->bind(':obs', $post['obs']);
        $this->db->bind(':doc', $ruta_doc);

        return  $this->db->execute();
    }

}