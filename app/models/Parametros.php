<?php


class ParametrosModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }

    public function usuariosAll()
    {
        $this->db->query("SELECT * FROM usuarios");

        return $this->db->resultSet();
    }

    public function nuevaUsuario($post)
    {
        // print_r($post);
        $ingreso = date("Y-m-d");
        $this->db->query('INSERT INTO usuarios (rut,nombre,apellido,correo,fono,privilegio,password,direccion,user,profesion,liderProyecto,fechaIngreso,activo) 
				                             VALUES (:rut,
				                                     :nombre,
				                                     :apellido,
				                                     :correo,
				                                     :fono,
				                                     :privilegio,
				                                     :password,
				                                     :direccion,
				                                     :user,
				                                     :profesion,
				                                     :liderProyecto,
				                                     :fechaIngreso,
				                                     :activo)');

        $this->db->bind(':rut', $post['rut']);
        $this->db->bind(':nombre', $post['nombre']);
        $this->db->bind(':apellido', $post['apellido']);
        $this->db->bind(':correo', $post['correo']);
        $this->db->bind(':fono', $post['telefono']);
        $this->db->bind(':privilegio', $post['privilegio']);
        $this->db->bind(':password', $post['password']);
        $this->db->bind(':direccion', $post['direccion']);
        $this->db->bind(':user', $post['user']);
        $this->db->bind(':profesion', $post['profesion']);
        $this->db->bind(':liderProyecto', $post['lider']);
        $this->db->bind(':fechaIngreso', $ingreso);
        $this->db->bind(':activo', $post['activo']);

        return  $this->db->execute();
        // return $this->db->lastInsertId();
    }

    public function modificarUsuario($id)
    {
        $this->db->query('SELECT * FROM usuarios WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateUsuario($post)
    {
        $this->db->query('UPDATE usuarios SET rut=:rut,
                                                    nombre=:nombre,
                                                    apellido=:apellido,
                                                    correo=:correo,
                                                    fono=:fono,
                                                    privilegio=:privilegio,
                                                    password=:password,
                                                    direccion=:direccion,
                                                    user=:user,
                                                    profesion=:profesion,
                                                    liderProyecto=:liderProyecto,
                                                    activo=:activo WHERE Id=:id');
        $this->db->bind(':id', $post['userMod']);
        $this->db->bind(':rut', $post['rut']);
        $this->db->bind(':nombre', $post['nombre']);
        $this->db->bind(':apellido', $post['apellido']);
        $this->db->bind(':correo', $post['correo']);
        $this->db->bind(':fono', $post['telefono']);
        $this->db->bind(':privilegio', $post['privilegio']);
        $this->db->bind(':password', $post['password']);
        $this->db->bind(':direccion', $post['direccion']);
        $this->db->bind(':user', $post['user']);
        $this->db->bind(':profesion', $post['profesion']);
        $this->db->bind(':liderProyecto', $post['lider']);

        $this->db->bind(':activo', $post['activo']);

        return $this->db->execute();
    }

    public function eliminarUsuario($id)
    {
        $this->db->query('UPDATE usuarios SET activo = 2 
            WHERE id = :id');
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }
}