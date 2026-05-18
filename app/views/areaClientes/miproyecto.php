<?php declare(strict_types=1) ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        Panel <small>
                            <?= $TipoPanel ?>
                        </small>
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/panel">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <?=$menuVal ?>
                        </li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->

                                                

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

                <input type="hidden" name="idProyecto" id="idProyecto" class="form-control" value="<?= $proye[ 'id_proyecto' ] ?>" />
            
            
            <div class="row">
                   <div class="col-12 col-sm-4">
                                            <div class="info-box bg-success">
                                                <span class="info-box-icon">
                                                    <i class="far fa-clock"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">FECHA INICIO</span>
                                                    <span class="info-box-number"><?= $proye[ 'fecha_inicio' ] ?></span>
                                                </div>
                                            </div>


                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="info-box bg-warning">
                                                <span class="info-box-icon">
                                                    <i class="far fa-clock"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">FECHA TERMINO</span>
                                                    <span class="info-box-number"><?= $proye[ 'fecha_termino' ] ?></span>
                                                </div>
                                            </div>


                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="info-box bg-<?php if($fech >= 0){echo 'info';}else{echo 'danger';} ?>">
                                                <span class="info-box-icon">
                                                    <i class="far fa-clock"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">ESTADO</span>
                                                  
                                                    <span class="info-box-number"><?= $fech ?> DIAS</span>
                                                </div>
                                            </div>


                                        </div>
                                     
                                     
                  
            </div>

            <div class="row justify-content-md-center">
                <div class="col col-lg-3">
                  <div class="row">
                       <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Proyecto</h5>
                        </div>
                        <div class="card-body">

                            <div class="row">
                           
                                    <div class="card-body box-profile">
                                        <div class="text-center">
                                            <a target="_blank" href="<?= 'http://'.$_SERVER['HTTP_HOST'].'/img/'.'gantt.jpg' ?>" style="color:white;"><img class="img-fluid" src="<?= 'http://' . $_SERVER[ 'HTTP_HOST' ] . '/img/' . 'gantt.jpg' ?>" width="550" /></a>
                                            
                                        </div>
                                        <h3 class="profile-username text-center"><?= $proye['nombre_proyecto']?></h3>
                                        <p class="text-muted text-center">Proyecto N- <?= $proye[ 'id_proyecto' ] ?> </p>
                                        <ul class="list-group list-group-unbordered mb-3">
                                            <li class="list-group-item">
                                                <div class="progress">
                                                    <div class="progress-bar bg-danger progress-bar-striped" role="progressbar"
                                                        aria-valuenow="<?= $proye[ 'avance' ] ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $proye[ 'avance' ] ?>%">
                                                        <span class="sr-only">40% Complete (success)</span>

                                                    </div>
                                                </div>
                                                <p>
                                                    <code>
                                                        <?= $proye[ 'avance' ] ?>%
                                                    </code>
                                                </p>
                                               
                                            </li>
                                            <li class="list-group-item">
                                                <b>Status</b><a class="float-right"><?= $proye[ 'nombre_estado' ] ?></a>
                                            </li>
                                            <li class="list-group-item">
                                          
                                                <b>Presupuesto</b><a class="float-right"><?= $proye[ 'presupuesto_proyecto' ] ?></a>
                                                </li>
                                            <li class="list-group-item">

                                                <b>Lider Proyecto</b><a class="float-right">
                                                                         <?= $proye[ 'nombre' ] . ' '.$proye[ 'apellido' ] ?>
                                                </a>
                                            </li>
                                            
                                             </ul>
                                                  <div class="col-12">
                                                   <div class="card card-widget widget-user-2 shadow-sm">

                                                            <div class="widget-user-header bg-warning">
                                                            <div class="widget-user-image">
                                                            <img class="img-circle elevation-2" src="<?= 'http://' . $_SERVER[ 'HTTP_HOST' ] . '/img/' . 'lider.png' ?>" alt="User Avatar">
                                                            </div>

                                                                <h5 class="widget-user-username" style="font-size:19px;"><b>Asignacion</b></h5>
                                                            <h5 class="widget-user-desc">de Trabajadores</h5>
                                                            </div>
                                                            <div class="card-footer p-0">
                                                            <ul class="nav flex-column">
                                                           <?php  foreach ($gruposYTrabajadores as $gt) {?>    
                                                            <li class="nav-item">
                                                            <a href="#" class="nav-link">
                                                            <?= $gt["nombre_trabajador"].' '.$gt["apellido_trabajador"].' <span style="color:#000000;">('.$gt['nombre_grupo' ].')</span>'?> <span class="float-right badge bg-primary"><?php if($gt["id_cargo"] ==1){echo 'LIDER';}else if($gt["id_cargo"] ==2){echo 'SUBLIDER';}else if($gt["id_cargo"] ==3){echo 'TRABAJADOR';}?></span>
                                                            </a>
                                                            </li>
                                                           <?php } ?>
                                                            </ul>
                                                            </div>
                                                            </div>   
                                                      
                                                  <div class="card card-widget widget-user-2 shadow-sm">

                                                            <div class="widget-user-header bg-gray">
                                                            <div class="widget-user-image">
                                                            <img class="img-circle elevation-2" src="<?= 'http://' . $_SERVER[ 'HTTP_HOST' ] . '/img/' . 'equipo.png' ?>" >
                                                            </div>

                                                                <h5 class="widget-user-username" style="font-size:19px;"><b>Gupos de Trabajadores</b></h5>
                                                            <h5 class="widget-user-desc"><?= $proye['nombre_proyecto']?></h5>
                                                            </div>
                                                            <div class="card-footer p-0">
                                                            <ul class="nav flex-column">
                                                        <?php foreach($selectGrupos as $gr){?>        
                                                            <li class="nav-item">
                                                            <a href="#" class="nav-link">
                                                            <?= $gr['nombre_grupo'] ?> 
                                                            </a>
                                                            </li>
                                                            
                                                            <?php } ?>
                                                          
                                                            </ul>
                                                            </div>
                                                            </div>   
                                                   
                                                         <div class="card card-widget widget-user-2 shadow-sm">

                                                            <div class="widget-user-header bg-gray">
                                                            <div class="widget-user-image">
                                                            <img class="img-circle elevation-2" src="<?= 'http://' . $_SERVER[ 'HTTP_HOST' ] . '/img/' . 'documento.png' ?>" alt="User Avatar">
                                                            </div>

                                                                <h5 class="widget-user-username" style="font-size:19px;"><b>Documentos del Proyecto</b></h5>
                                                            <h5 class="widget-user-desc"><?= $proye['nombre_proyecto']?></h5>
                                                            </div>
                                                            <div class="card-footer p-0">
                                                            <ul class="nav flex-column">
                                                            <li class="nav-item">
                                                                
                                               
                                                        <?php foreach($selectGrupos as $gr){?>          
                                                                
                                                            <a href="#" class="nav-link">
                                                              <i class="far fa-fw fa-file-word"></i> Functional-requirements.docx
                                                            </a>
                                                            </li>
                                                           
                                                           <?php } ?> 
                                                        
                                                            </ul>
                                                            </div>
                                                            </div>   
                                                      
                                                      
                                       
                                        
                                        </div>
                                                                                      

                                       
                                           
                                     
                                      
                                  
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
    
            <div class="col col-lg-9">
              

                    <!-- Proceso -->
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="card card-dark card-outline">

                                <div class="card-header">
                                    <h5 class="card-title m-0" style="color:black; font-weight: bold;">Procesos</h5>
                                </div>

                                <div class="card-body" style="backgroud-color:#000;">

                                    <!-- contenido de la vista -->
                                    <div class="row">

                                                <div class="col-12">
                                                    <table id="proceCliente" class="table table-bordered table-striped">

                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Grupo</th>
                                                                    <th>Partida</th>
                                                                    <th>Fecha Inicio</th>
                                                                    <th>Fecha Término</th>
                                                                    <th>Descripción</th>
                                                                    <th>Status</th>
                                                                    <th>Nota</th>
                                                                    <th>Avance</th>
                                                                    <th>*</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                
                                                                <?php foreach($pros as $pro) {?>
                                                                <tr>
                                                                    <td><?= $pro['id']; ?></td>
                                                                    <td><?= $pro['grupo']['nombre_grupo']; ?></td>
                                                                    <td><?= $pro['nom_par']; ?></td>
                                                                    <td><?= $pro['fecha_inicio']; ?></td>
                                                                    <td><?= $pro['fecha_termino']; ?></td>
                                                                    <td><?= $pro['des_pro']; ?></td>
                                                                    <td><?= $pro['estado']['nombre']; ?></td>
                                                                    <td><?= $pro['nota_proceso']; ?></td>
                                                                    <td class="project_progress"> 
                                                                        <div class="progress progress-sm">
                                                                            <div class="progress-bar bg-green" role="progressbar" aria-valuenow="<?= $pro['avance_proceso']; ?>" aria-valuemin="0" aria-valuemax="100" style="width: 57%"></div>
                                                                        </div>
                                                                        <small>
                                                                        <?= $pro['avance_proceso']; ?>% Hoy
                                                                        </small>
                                                                        <div class="progress progress-sm">
                                                                            <div class="progress-bar bg-danger" role="progressbar" aria-valuenow="<?= $pro['avance_proceso']; ?>" aria-valuemin="0" aria-valuemax="100" style="width: 57%"></div>
                                                                        </div>
                                                                        <small>
                                                                        <?= $pro['avance_proceso']; ?>% Real
                                                                        </small>
                                                                    </td>
                                                                    <td>
                                                                        <button type="button" class="btn-sm btn-info show_pro" id="<?= $pro['id'] ?>">Ingresar</button>
                                                                        <!-- <button type="button" class="btn-sm btn-danger del_pro" id="<?= $pro['id'] ?>">Eliminar</button> -->
                                                                    </td>
                                                                </tr>
                                                                <?php } ?>

                                                            </tbody>

                                                    </table>              
                                                

                                                    <!--fin de contenido de la vista-->
                                                </div>
                                    </div>                  
                                    <!-- -->
                             
                                </div>
                                            <!---->
                            </div>
                        </div>
                    </div>

                    <!-- Pedir Material -->
                    <div class="col-lg-12">

                        <div class="card card-dark card-outline">

                            <div class="card-header">
                                <h5 class="card-title m-0" style="color:black; font-weight: bold;">Bodega</h5>
                                <span class="badge badge-primary ml-3" style="color:white;">
                                    <a href="/bodega/<?= $id_bod ?>" 
                                        class="text-white">Ver Materiales</a>
                                </span>
                            </div>

                            <div class="card-body">

                                <div class="card card-gray">

                                    <div class="card-header">
                                        <h3 class="card-title">Pedir Material</h3>
                                    </div>
                                    <!-- /.card-header -->

                                    <div class="card-body">
                                            
                                        <form name="pedMat" id="pedMat" role="form">

                                            <div class="row">
                                                    
                                                <input type="hidden" id="id_bod" name="id_bod" value="<?= $id_bod ?>">
                                                <input type="hidden" id="id_item" name="id_item" value="">

                                                <div class="col-lg-2">
                                                    <div class="form-group" id="">
                                                        <label>Ítem:</label>
                                                        <input type="hidden" name="search_ped_item" id="search_ped_item">
                                                        <input type="text" name="bus_ped_item_mat" id="bus_ped_item_mat"
                                                            class="form-control form-control-sm"
                                                                placeholder="Ingresar Ítem" value="" required/>
                                                        <ul id="list_item_proy" class="list-group bg-white"></ul>
                                                    </div>
                                                </div>

                                                <div class="col-lg-5">
                                                    <div class="form-group">
                                                        <label>Descripción:</label>
                                                        <input type="text" name="des_mat" id="des_mat" 
                                                            class="form-control form-control-sm border-0" 
                                                                placeholder="Descripción Material" 
                                                                    value="" readonly/>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Unidad:</label>
                                                        <input type="text" name="uni" id="uni" 
                                                            class="form-control form-control-sm border-0" 
                                                                placeholder="Unidad Material" 
                                                                    value="" readonly/>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Stock:</label>
                                                        <input type="text" name="stock" id="stock" 
                                                            class="form-control form-control-sm border-0" 
                                                                placeholder="Stock Material" 
                                                                    value="" readonly/>
                                                    </div>
                                                </div>
                                            
                                                <div class="col-lg-1">
                                                    <div class="form-group">
                                                        <label class="invisible">Label</label>
                                                        <button type="submit" id="" class="btn btn-dark btn-sm">Pedir</button>
                                                    </div>
                                                </div>
                                            
                                            </div>

                                        </form>

                                    </div>
                                    <!-- /.card-body -->

                                </div>
                                <!-- /.card -->

                            </div>

                        </div>
                        
                    </div>

                    <!-- LOG DE ENTRADA Y SALIDA DE MATERIALES DEL PROYECTO -->
                    <div class="card card-dark card-outline">
    
                        <div class="card-header">
    
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Registro Materiales Proyecto</h5>
    
                        </div>
    
                        <div class="card-body w-100">
                            <!-- general form elements -->
    
                            <div class="card mb-0">

                                <!-- <div class="p-2 mb-3 border-secondary" style="border:dotted; border-width:2px;"> -->
                                <div class="p-3">
    
                                    <!-- <span style="font-size:18px;"> -->
                                        <!-- <b>Añadir Material</b> -->
                                        <h3 class="profile-username text-center pb-2">Entradas</h3>
                                    <!-- </span> -->

                                    <table id="tab_logs" class="table table-bordered table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th class="col-1">ID</th>
                                                <th class="col-1">Id Reg.</th>
                                                <th class="col-2">Item</th>
                                                <th class="col-1">Stock</th>
                                                <th class="col-2">Acción</th>
                                                <th class="col-2">Fecha</th>
                                                <!-- <th class="col-2">*</th> -->
                                            </tr>
                                        </thead>

                                        <tbody>

                                        <?php foreach($bod_logs as $item) {?>
                                            <tr>
                                                <td><?= $item['id']; ?></td>
                                                <td><?= $item['id_bd']; ?></td>
                                                <td><?= $item['item_material']; ?></td>
                                                <td><?= $item['stock']; ?></td>
                                                <td><?php  if($item['accion'] == 1){echo "ENTRADA";}else if($item['accion'] == 0){echo "SALIDA";} ?></td>
                                                <td><?= $item['date_time']; ?></td>
                                                <!-- <td>
                                                    <button type="button" class="btn-sm btn-success mod_material" id="<?= $item[ 'id_material' ] ?>">Modificar</button>
                                                    <button type="button" class="btn-sm btn-danger eliminar_material" id="<?= $item[ 'id_material' ] ?>">Eliminar</button>
                                                </td> -->
        
                                            </tr>
                                        <?php } ?>
        
                                        </tbody>

                                    </table>
                                        
                                </div>

                            </div>

                            <!-- /.card -->
                        </div>

                    </div>

                </div>
            </div>

            </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
