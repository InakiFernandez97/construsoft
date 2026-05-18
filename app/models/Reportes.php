<?php


class ReporteModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }


    /**	  Reporte Disponibles **/
    public function disponible()
    {
        $this->db->query("SELECT flo_Negocio,f.flo_estado, f.catflo_codigo,Flo_fechaingreso,flo_Prereseva,FecUltCto=(select max(con_fechaCierre)
                          FROM contratos c
                          WHERE c.con_patente=f.flo_patente and
                                ec_codigo in(2,4)),
                                flo_propietario,
                                Propietario=prop_nombre,
                                preRes=(select nombre_usuario from usuarios u  where u.id_usuario=f.flo_preReseva),
                                su.suc_Nombre,
                                flo_numchasis,
                                tipflo_tipo,
                                f.suc_codigo,
                                loc_codigo,flo_patente,f.catFlo_codigo,MarMod_marca,est_nombre,MarMod_Modelo,flo_ano,colFlo_codigo , Flo_HMActual,  est_nombre,
           NUMOT=(select top 1 ot_numero from OT where ot_estado in(1,6) and ot_patente=f.flo_patente order by ot_numero desc),
           FechaCto=(select top 1 con_fechacierre from contratos where ec_codigo in(2) and con_patente=f.flo_patente order by con_numero desc),
            FechaAP_OT=(select top 1 OT_fechaAP from OT where ot_estado in(1,6) and ot_patente=f.flo_patente order by ot_numero desc),
            FechaCie_OT=(select top 1 Ot_fechaCie OT_FechaCieEst from OT where ot_estado in(2) and ot_patente=f.flo_patente order by ot_numero desc)
           From flota f, Marca_Modelo mm, estados_flota ef, tipo_flota tf, sucursales su, propietarios_flota pf
           Where f.flo_propietario=pf.prop_codigo and f.flo_estado in (1,3,4) and flo_negocio in(1,5) and mm.tipflo_codigo=tf.tipflo_codigo and
           f.MarMod_codigo = mm.MarMod_codigo And f.flo_estado = ef.est_codigo and f.suc_codigo=su.suc_codigo  and 2=2  and 2=2  order by tipflo_tipo asc");

        return $this->db->resultSet();
    }


    /**	  Reporte reservas **/
    public function reservas()
    {
        $this->db->query("SELECT diahoy=getdate(),Resp=case when respalda=1 then 'Si' else 'No' end, con_faena=replace(con_faena,'Ñ','N'),Ejecutivo=u.nombre_usuario,C.EC_CODIGO, CA.ESTADO,SucSal= case when f.suc_codigo ='001'
		then 'Antofagasta' when f.suc_codigo ='002' then 'Santiago' when f.suc_codigo ='003' then 'PozoAlmonte' when f.suc_codigo ='005' then 'Copiapo' end,
		f.suc_codigo, FecEstimEnt=FechaEstimEntrega, Patente=rf.Patente , Tipo=tipflo_tipo, Marca=MarMod_Marca, Modelo=MarMod_Modelo, NumCotizacion=RF.NumCotiz,
	   fechaReserva=RF.FechaReserva, Cliente=replace(Con_RazonSocial,'�','N'),  linea = CA.ID, NUMOT=(select top 1(ot_numero)
	   from OT where ot_patente=rf.patente order by ot_numero desc),
	   FechaCie_OT=(select top 1 (Ot_fechaCie) from OT where ot_patente=rf.patente  order by ot_numero desc ), flo_propietario
	   FROM Reserva_Flota rf, flota f, Tipo_Flota tf, Cotizaciones_Aditamentos ca, COTIZACIONES C, Marca_Modelo MM, USUARIOS U
	   where rf.estado=0 and  rf.patente=f.flo_patente and f.tipflo_codigo=tf.tipflo_codigo  and
	   rf.idLinea=ca.id And c.idusuario = u.ID_Usuario AND CA.NumCotiz=C.Con_Numero AND F.MarMod_Codigo=MM.MarMod_Codigo
	   and 1=1 and 2=2 and 3=3 and 4=4 and 4=4 order by Flo_Propietario asc,FechaCie_OT ,
	   FechaEstimEntrega,NUMOT desc");

        return $this->db->resultSet();
    }

    /**	  Reporte equipos venta **/
    public function equiposVenta()
    {
        $this->db->query("select Patente=Flo_patente,Tipo=tipflo_tipo,Marca=marmod_marca,Modelo=marmod_modelo,Anio=flo_ano,HM=Flo_HMActual,
							KM=Flo_KMActual,Ubicacion=flo_ubicacion,PrecioNeto=flo_vtamaxesperada from flota f, tipo_flota tf,marca_modelo mm
							where flo_estado=5 and f.Tipflo_Codigo=tf.tipflo_codigo and f.marmod_codigo=mm.marmod_codigo");

        return $this->db->resultSet();
    }


    /**	  Reporte Flota**/
    public function detalleFlota()
    {
        $this->db->query("select tipo_flota.TipFlo_Tipo as tipo, count(*) as cantidad from flota, Tipo_Flota
						where flota.tipflo_codigo=tipo_flota.TipFlo_Codigo
  							and tipo_flota.tipflo_codigo not in (66,92,99,129,130,137)
  							and Flo_Propietario=53
  							and Flo_Negocio in (1,3,4)
  							and Flo_Estado  in (1,2,3,8,12,13)
						group by tipo_flota.TipFlo_Tipo");

        return $this->db->resultSet();
    }


    /**	  Reporte Flota **/
    public function totalFlota()
    {
        $this->db->query("select count(*) as total from flota, Tipo_Flota
						where flota.tipflo_codigo=tipo_flota.TipFlo_Codigo
  							and tipo_flota.tipflo_codigo not in (66,92,99,107,129,130,137)
  							and Flo_Propietario=53
  							and Flo_Negocio in (1,3,4)
  							and Flo_Estado  in (1,2,3,8,12,13)");

        return $this->db->resultSet();
    }

    /**	  Reporte promedio mensual **/
    public function promedioMensual()
    {
        $this->db->query("SELECT SUBSTRING(Periodo_Sem, 1, 6) AS Periodo, SUM(Total) / COUNT(*) AS PromTotal, SUM(Arrendado) / COUNT(*) AS PromArrendado, SUM(PorcArrendado) / COUNT(*) AS PromPorcArrendado, SUM(ST) / COUNT(*) AS PromST, SUM(PorcST) / COUNT(*) AS PromPorcST, SUM(ResconOT) / COUNT(*) AS PromResOT, SUM(PorcResconOT) / COUNT(*) AS PromPorcResOT, SUM(Arrpanne) / COUNT(*) AS PromAP, SUM(PorcArrpanne) / COUNT(*) AS PromPorcAP, (SUM(ST) + SUM(ResconOT) + SUM(Arrpanne)) / COUNT(*) AS PromTotalST, (SUM(PorcST) + SUM(PorcResconOT) + SUM(PorcArrpanne)) / COUNT(*) AS PromTotalPorcST
	                        FROM     dbo.Utilizacion_Semanal
	                        WHERE  (Periodo_Sem >= '20210101')
	                        GROUP BY SUBSTRING(Periodo_Sem, 1, 6)");

        return $this->db->resultSet();
    }

    public function promedioAntofagasta()
    {
        $this->db->query("SELECT Sucursal, Periodo, PromTotal, PromArrendado, PromPorcArrendado,
			PromST, PromPorcST, PromResOT, PromPorcResOT, PromAP, PromPorcAP,
			PromTotalST, PromTotalPorcST FROM V_promedios_Ocupacion_mensual_Trek_Suc
			WHERE Sucursal like 'Antofagasta' order by Periodo asc");

        return $this->db->resultSet();
    }

    public function promedioLampa()
    {
        $this->db->query("SELECT Sucursal, Periodo, PromTotal, PromArrendado, PromPorcArrendado,
			PromST, PromPorcST, PromResOT, PromPorcResOT, PromAP, PromPorcAP,
			PromTotalST, PromTotalPorcST FROM V_promedios_Ocupacion_mensual_Trek_Suc
			WHERE Sucursal like 'Lampa' order by Periodo asc");

        return $this->db->resultSet();
    }

    public function promedioPozo()
    {
        $this->db->query("SELECT Sucursal, Periodo, PromTotal, PromArrendado, PromPorcArrendado,
			PromST, PromPorcST, PromResOT, PromPorcResOT, PromAP, PromPorcAP,
			PromTotalST, PromTotalPorcST FROM V_promedios_Ocupacion_mensual_Trek_Suc
			WHERE Sucursal like 'PozoAlmonte' order by Periodo asc");

        return $this->db->resultSet();
    }

    public function promedioCopiapo()
    {
        $this->db->query("SELECT Sucursal, Periodo, PromTotal, PromArrendado, PromPorcArrendado,
			PromST, PromPorcST, PromResOT, PromPorcResOT, PromAP, PromPorcAP,
			PromTotalST, PromTotalPorcST FROM V_promedios_Ocupacion_mensual_Trek_Suc
			WHERE Sucursal like 'Copiapo' order by Periodo asc");

        return $this->db->resultSet();
    }


    public function ventasMensuales()
    {
        $this->db->query("select Anio=Año,Mes,VentaMensual from Ventas_Mensuales_trek order by Año,Mes");

        return $this->db->resultSet();
    }

    public function clienteDiasPago()
    {
        $this->db->query("select rut,Razonsocial, Qfacturas=count(*) ,PromDiasPago=sum(datediff(day,
							fechaemision,Fechapago)) / count(*)
							from ventas where estado=2  and
							tipodocumento = 'fv' and rut<>'77545580-2'  and 1=1

							group by  rut,Razonsocial
							order by sum(datediff(day, fechaemision,Fechapago)) / count(*) desc");

        return $this->db->resultSet();
    }

    public function desviacionReservas()
    {
        $this->db->query("SELECT Patente=rf.Patente,
						SucSal= case when f.suc_codigo ='001' then 'ANF' when f.suc_codigo ='002' then 'SCL' when f.suc_codigo ='003' then 'IQQ' when f.suc_codigo ='005'
						then 'COP' end,
						Tipo=tipflo_tipo,
						Modelo=MarMod_Modelo,
						fechaReserva=RF.FechaReserva,
						NUMOT=(select top 1(ot_numero) from OT where ot_patente=rf.patente order by ot_numero desc),
						FechaCie_OT=(select top 1 (Ot_fechaCie) from OT where ot_patente=rf.patente  order by ot_numero desc ),
						Resp=case when respalda=1 then 'Si' else 'No' end,
						con_faena,Ejecutivo=u.nombre_usuario,C.EC_CODIGO, CA.ESTADO,
						 f.suc_codigo, FecEstimEnt=FechaEstimEntrega,   Marca=MarMod_Marca,
						 NumCotizacion=RF.NumCotiz,  Cliente=Con_RazonSocial,  linea = CA.ID,
						flo_propietario
						FROM Reserva_Flota rf, flota f, Tipo_Flota tf, Cotizaciones_Aditamentos ca, COTIZACIONES C, Marca_Modelo MM, USUARIOS U
						where flo_propietario=53 and rf.estado=0 and rf.patente=f.flo_patente and f.tipflo_codigo=tf.tipflo_codigo  and rf.idLinea=ca.id And c.idusuario = u.ID_Usuario AND
						CA.NumCotiz=C.Con_Numero AND F.MarMod_Codigo=MM.MarMod_Codigo  and 1=1 and 2=2 and 3=3 and 4=4 and 4=4 and
						(select top 1 (Ot_fechaCie) from OT where OT_patente=rf.patente order by ot_numero desc) IS NULL
						order by  Flo_Propietario asc,FechaCie_OT,FecEstimEnt, NUMOT desc");

        return $this->db->resultSet();
    }

    public function tarifas()
    {
        $this->db->query("Select tipoequipo, tarifa from tarifas_Ejecutivo  where ejecutivo=1 Order By TipoEquipo asc");

        return $this->db->resultSet();
    }

    public function ordenes()
    {
        $this->db->query("select OT_AreaResponsable,OT_FechaCieEst,ot_contrato,neg_nombre,EstEquipo=est_nombre,flo_ubicacion,Suc_nombre,
						 mec=(select top 1 mec_nombre from trabajosOT a, mecanicos m Where a.tot_mecanico=mec_id and tot_numot=ot.OT_Numero),
				         flo_cliente,flo_faena,OT_Numero,OT_Patente, flo_numchasis,f.catflo_codigo,tipflo_tipo,marmod_marca, marmod_modelo,
				         SUC_Flota, OT_FechaAP,  OT_FechaCIE,ot_kmsAP, ot_estado, OT_Neto, OT_Dias, TO_Nombre, TT_nombre, eo_nombre,OT_Faena
				         from ot ot,
						 TIPO_OT tot,
						 tipo_taller tt,
						 Estados_OT EO,
						 flota f,
						 marca_modelo mm,
						 tipo_flota tf,
						 sucursales su,
						 Estados_Flota ef,
						 Negocios ne
				         where ot_sucurAp=su.suc_codigo and
						 ot.ot_tipoot=to_codigo and
						 ot.ot_patente=f.flo_patente and
						 f.flo_estado=ef.est_codigo and
						 f.marmod_codigo=mm.marmod_codigo and
				         mm.tipflo_codigo = tf.tipflo_codigo And
						 ot.ot_tipotaller = tt.tt_codigo And
						 ot.ot_estado = eo_codigo  and
						 f.flo_negocio=ne.neg_codigo and
						 ot_estado in (1,6)
				         and 0=0 order by OT_FechaCieEst asc");

        return $this->db->resultSet();
    }

}