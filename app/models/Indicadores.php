<?php


class IndicadoresModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }



    public function viewUtilizacionFisica()
    {
        $this->db->query("Select * From V_SKY_UtilizacionFisica");

        return $this->db->single();
    }

    //reserva sin ot abierta
    public function resertvaSinOtAbierta()
    {
        $this->db->query("Select num=COUNT(*) From FLOTA WHERE  FLO_ESTADO IN(8) and flo_negocio=1 and FLO_PROPIETARIO=53 and flo_patente not in(select ot_patente from OT where OT_Estado=1) ");

        return $this->db->single();
    }


    //disponibles
    public function disponibles()
    {
        $this->db->query("Select num=COUNT(*) From FLOTA WHERE  FLO_ESTADO IN(1) and flo_negocio=1 and FLO_PROPIETARIO=53  and flo_patente not in(select ot_patente from OT where OT_Estado=1)");

        return $this->db->single();
    }


    //st
    public function st()
    {
        $this->db->query("Select num=COUNT(*) From FLOTA WHERE  FLO_ESTADO IN(3) and flo_propietario=53 and flo_negocio=1 and flo_patente in(select ot_patente from ot where ot_estado in(1,6))");

        return $this->db->single();
    }

    //reserva con OT abierta
    public function reservaOTAbierta()
    {
        $this->db->query("Select num=COUNT(*) From FLOTA WHERE  FLO_ESTADO IN(8) and flo_negocio=1 and flo_propietario=53 and flo_patente in(select ot_patente from OT where OT_Estado in(1))");

        return $this->db->single();
    }


    //taller externo
    public function tallerExterno()
    {
        $this->db->query("Select num=COUNT(*) From ot ot, flota f WHERE  ot.ot_patente=f.flo_patente and OT_Estado=1 and ot_tipotaller=4  and flo_negocio=1 ");

        return $this->db->single();
    }


    //en venta sin ot
    public function ventaSinOt()
    {
        $this->db->query("Select num=COUNT(*) From FLOTA WHERE  FLO_ESTADO =5 and flo_patente not in(select ot_patente from OT where OT_Estado=1)");

        return $this->db->single();
    }

    //en venta con ot
    public function ventaConOt()
    {
        $this->db->query("Select num=COUNT(*) From FLOTA WHERE  FLO_ESTADO IN(5) and flo_patente in(select ot_patente from OT where OT_Estado=1)");

        return $this->db->single();
    }

    public function subArriendo()
    {
        $this->db->query("Select num=COUNT(*) From FLOTA WHERE FLO_PROPIETARIO<>53 AND FLO_ESTADO IN(2,13)");

        return $this->db->single();
    }




}