<?php

class AgendaModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }

    /**	  Reporte Disponibles **/
    public function citasALL($id_usr)
    {
        $this->db->query('SELECT * FROM citas WHERE id_usuario = :id_usr AND estado_cita = 1');
        $this->db->bind(':id_usr', $id_usr);
        $citas = $this->db->resultSet();

        // Para formatear datos de insert con acentuaciones, como 'reunión'
        // de este modo se visualizarán los eventos en el calendario (fullcalendar)
        // foreach ($citas as &$c) { // Usamos "&" para hacer referencia a la variable original
        //     $c['desc_cita'] = utf8_decode($c['desc_cita']);
        // }
        // unset($c); // Liberar la referencia

        // Ahora $citas contiene los valores decodificados
        return $citas;
    }

    // Variables SQL
    /* 
        id_cita

        id_usuario
        fecha_cita
        hora_cita
        email_cita
        link_cita

        estado_cita
    */

    // Variables Nombres
    /* 
        id

        id_usr
        fecha
        hora
        email
        link

        estado
    */

    public function nuevaCita($post)
    {
        $this->db->query('INSERT INTO citas (id_usuario, fecha_cita, hora_cita, email_cita, link_cita, desc_cita) 
				VALUES (:id_usr, :fecha, :hora, :correo, :link, :desc)');

        $this->db->bind(':id_usr', $post['id_usr']);
        $this->db->bind(':fecha', $post['fecha']);
        $this->db->bind(':hora', $post['hora']);
        $this->db->bind(':correo', $post['correo']);
        $this->db->bind(':link', $post['link']);
        $this->db->bind(':desc', $post['desc']);

        return  $this->db->execute();
    }

    public function eliCita($id)
    {
        $this->db->query('UPDATE citas SET estado_cita = 0 
            WHERE id_cita = :id');
        $this->db->bind(':id', $id);
        
        return $this->db->execute();
    }

}