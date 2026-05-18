<?php


class ClientesModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }

    public function clientesAll()
    {
        $this->db->query("SELECT * FROM clientes");

        return $this->db->resultSet();
    }

    /**
     * Función que crea nuevo cliente
     */
    public function crearCliente($nombre, $descripcion){
        $this->db->query("INSERT INTO empresas (nombre_cliente, 
            descripcion_cliente) VALUES (:nombre, :descripcion)");

        /**
         * Se unen los valores asignados a la query y se limpian
         */
        $this->db->bind(':nombre', $nombre);
        $this->db->bind(':descripcion', $descripcion);

        /**
         * Se ejecuta la query preparada
         */
        $this->db->execute();
    }

    public function clientesId($id)
    {
        $this->db->query("SELECT * FROM empresas WHERE id_empresa=:id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

}