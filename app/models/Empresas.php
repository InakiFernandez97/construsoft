<?php

class EmpresasModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }

    /**	  Reporte Disponibles **/
    public function empresasALL()
    {
        $this->db->query('SELECT * FROM empresas WHERE estado_empresa = 1');

        return $this->db->resultSet();
    }

    // Variables SQL
    /* 
        id_empresa

        rut_empresa
        razon_social_empresa
        giro_empresa
        direccion_empresa
        comuna_empresa
        region_empresa
        email_empresa
        fono_empresa
        encargado_empresa
        fono_encargado_empresa
        email_encargado_empresa

        estado_empresa
    */

    // Variables Nombres
    /* 
        id

        rut
        razon_social
        giro
        direccion
        comuna
        region
        email
        fono
        encargado
        fono_encargado
        email_encargado
        
        estado
    */

    public function nuevaEmpresa($post)
    {
        // print_r($post);
        $this->db->query('INSERT INTO empresas (rut_empresa, razon_social_empresa, giro_empresa, 
            direccion_empresa, comuna_empresa, region_empresa, email_empresa, fono_empresa, 
            encargado_empresa, fono_encargado_empresa, email_encargado_empresa) 
				VALUES (:rut, :razon_social, :giro, :direccion, :comuna, :region, :email, 
                    :fono, :encargado, :fono_encargado, :email_encargado)');

        $this->db->bind(':rut', $post['rut']);
        $this->db->bind(':razon_social', $post['razon_social']);
        $this->db->bind(':giro', $post['giro']);
        $this->db->bind(':direccion', $post['direccion']);
        $this->db->bind(':comuna', $post['comuna']);
        $this->db->bind(':region', $post['region']);
        $this->db->bind(':email', $post['email']);
        $this->db->bind(':fono', $post['fono']);
        $this->db->bind(':encargado', $post['encargado']);
        $this->db->bind(':fono_encargado', $post['fono_encargado']);
        $this->db->bind(':email_encargado', $post['email_encargado']);

        return  $this->db->execute();
        // return $this->db->lastInsertId();
    }

    public function modificarEmpresa($id)
    {
        $this->db->query('SELECT * FROM empresas WHERE id_empresa = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateEmpresa($post)
    {
        $this->db->query('UPDATE empresas SET rut_empresa = :rut, razon_social_empresa = :razon_social, 
            giro_empresa = :giro, direccion_empresa = :direccion, comuna_empresa = :comuna, region_empresa = :region, 
            email_empresa = :email, fono_empresa = :fono, encargado_empresa = :encargado, 
            fono_encargado_empresa = :fono_encargado, email_encargado_empresa = :email_encargado 
            WHERE id_empresa = :id');

        $this->db->bind(':id', $post['id']);
        $this->db->bind(':rut', $post['rut']);
        $this->db->bind(':razon_social', $post['razon_social']);
        $this->db->bind(':giro', $post['giro']);
        $this->db->bind(':direccion', $post['direccion']);
        $this->db->bind(':comuna', $post['comuna']);
        $this->db->bind(':region', $post['region']);
        $this->db->bind(':email', $post['email']);
        $this->db->bind(':fono', $post['fono']);
        $this->db->bind(':encargado', $post['encargado']);
        $this->db->bind(':fono_encargado', $post['fono_encargado']);
        $this->db->bind(':email_encargado', $post['email_encargado']);

        return $this->db->execute();
    }
    
    public function eliminarEmpresa($id)
    {
        $this->db->query('UPDATE empresas SET estado_empresa = 0 
            WHERE id_empresa = :id');
        $this->db->bind(':id', $id);
        
        return $this->db->execute();
    }

}