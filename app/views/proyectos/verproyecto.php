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
            
            <!-- Panel Superior Proyecto -->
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

            <!-- Información Proyecto -->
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

                                        <!-- GANTT IMAGE -->
                                        <div class="text-center">

                                            <a style="color:white;">

                                                <?php
                                                    // Ruta de la imagen
                                                    $imagePath = 'http://' . $_SERVER['HTTP_HOST'] . '/img/projects/' . $img_proy['file'];

                                                    // Verificar si la imagen se puede cargar
                                                    if (@getimagesize($imagePath)) {
                                                        // Mostrar la imagen y el enlace
                                                        echo '<a style="color:white;">
                                                                <img id="upd_img_gantt" title="Click en Imagen para Cambiar" class="img-fluid" 
                                                                    src="' . $imagePath . '" width="550" />
                                                            </a>';
                                                    } else {
                                                        // Si la imagen no se puede cargar, mostrar un botón en su lugar
                                                        echo '<button type="button" id="upd_img_gantt" class="btn-sm btn-primary pt-0 pb-0">Subir Imagen</button>';
                                                    }
                                                ?>

                                            </a>

                                            <form id="form_upd_img_proy" class="d-none" action="" method="POST" enctype="multipart/formdata">
                                                <input type="hidden" id="id_proy_img" name="id_proy_img" value="<?= $id_proy; ?>">
                                                <input type="hidden" id="accion" name="accion" value="upd_img_proy">
                                                <!-- <input type="file" id="img_gantt" name="img_gantt" accept="image/*"> -->
                                                <input type="file" id="img_gantt" name="img_gantt" accept=".jpg, .png, .jpeg, .giff, .wepb">
                                                <button id="btn_upd_img_proy" type="submit">Actualizar Imagen</button>
                                            </form>

                                        </div>

                                        <h3 class="profile-username text-center"><?= $proye['nombre_proyecto']?></h3>
                                        <p class="text-muted text-center">Proyecto N - <?= $proye[ 'id_proyecto' ] ?> </p>

                                        <ul class="list-group list-group-unbordered mb-3">
                                            <li class="list-group-item">
                                                <div class="progress">
                                                    <div class="progress-bar bg-danger progress-bar-striped" role="progressbar"
                                                        aria-valuenow="<?= $proye[ 'avance' ] ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $proye[ 'avance' ] ?>%">
                                                        <span class="sr-only">40% Complete (success)</span>

                                                        <!-- % PROGESO PROYECTO -->
                                                        <!-- <?= $prog_proy; ?> -->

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
                                                            <a href="/ficha_tra/<?= $gt["id_trabajador"] ?>" class="nav-link">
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
                                            <!-- <li> -->
                                                <button type="button" id="add_doc_proy" class="btn-sm btn-primary pt-0 pb-0">
                                                    Subir Documento
                                                </button>
                                            <!-- </li> -->
                                            <li class="nav-item">

                                                <?php foreach($docs_proy as $doc){?>

                                                    <a target="_blank" href="<?= 'http://'.$_SERVER['HTTP_HOST'].'/docs/projects/'.$doc['file'] ?>" 
                                                        class="nav-link">
                                                        <i class="far fa-fw fa-file"></i>
                                                            <?= $doc['file'] ?>
                                                    </a>

                                                <?php } ?>

                                            </li>
                                        </ul>

                                        <form id="form_add_doc_proy" class="d-none" action="" method="POST" enctype="multipart/formdata">
                                            <input type="hidden" id="id_proy_doc" name="id_proy_doc" value="<?= $id_proy; ?>">
                                            <input type="hidden" id="accion" name="accion" value="add_doc_proy">
                                            <!-- <input type="file" id="img_gantt" name="img_gantt" accept="image/*"> -->
                                            <input type="file" id="doc_proy" name="doc_proy" accept=".doc, .docx, .pdf, .txt, .rtf, .pages">
                                            <button id="btn_add_doc_proy" type="submit">Subir Documento</button>
                                        </form>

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
                <div class="row">

                    <!-- Empresa -->
                    <div class="col-lg-12">
                        <div class="card card-dark card-outline">
                            <div class="card-header">
                                <h5 class="card-title m-0" style="color:black; font-weight: bold;">Empresa</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="card card-gray">
                                            <div class="card-header">
                                                <h3 class="card-title">Datos Empresa</h3>
                                            </div>
                                            <!-- /.card-header -->
                                            <div class="card-body">
                                            

                                                <strong><i class="fas fa-pencil-alt mr-1"></i> Info Principal</strong>

                                                <p class="text-muted">
                                                <span class="tag tag-success"><?= 'Nombre: '.$proye[ 'razon_social_empresa' ] ?> - </span>
                                                <span class="tag tag-success"><?= 'Rut: '.$proye[ 'rut_empresa' ] ?> - </span>

                                                </p>

                                                <hr>
                                                <strong><i class="fas fa-pencil-alt mr-1"></i> Dirección</strong>
                                                <p class="text-muted">
                                            
                                                    <span class="tag tag-success"><?= $proye[ 'direccion_empresa' ] ?></span>
                                                
                                                </p>

                                                <hr>
                                                <strong><i class="fas fa-pencil-alt mr-1"></i> Contacto Encargado</strong>

                                                <p class="text-muted">
                                                    <span class="tag tag-success"><?= $proye[ 'encargado_empresa' ] ?> - </span>
                                                    <span class="tag tag-success"><?= $proye[ 'email_encargado_empresa' ] ?> - </span>
                                                    <span class="tag tag-success"><?= $proye[ 'fono_encargado_empresa' ] ?></span>
                                                
                                                </p>

                                                <hr>
                                                
                                            </div>
                                            <!-- /.card-body -->
                                        </div>
                                        <!-- /.card -->
                                    </div>

                                    <!---->
                                    <div class="col-lg-9">
                                        <div class="card card-gray">
                                            <div class="card-header">
                                                <h3 class="card-title">Grupos y Asignacion de Trabajadores</h3>
                                            </div>
                                        <!-- /.card-header -->
                                        <div class="card-body">

                                    <form name="nuevoGrupo" id="nuevoGrupo" role="form">
                                            <div class="row">
                                                
                                            <div class="col-lg-8">
                                                        <div class="form-group">
                                                            <label for="nombreProyecto">Nombre del Grupo:</label>
                                                            <input type="text" class="form-control form-control-sm" id="nom" name="nom" required>
                                                    </div>
                                            </div>
                                        
                                            <div class="col-lg-4">
                                                    <div class="form-group">
                                                
                                                            <button type="submit" id="cremo" class="btn btn-dark btn-sm" style="margin-top:30px;">Crear Grupo</button>
                                                    </div>
                                            </div>
                                        
                                                    
                                            </div>
                                    </form>

                                    <hr>
                                        
                                    <form name="nuevaAsignacion" id="nuevaAsignacion" role="form">
                                            <div class="row">
                                                
                                            <div class="col-lg-3">
                                                    <div class="form-group">
                                                    <label for="status">Grupo:</label>
                                                        <select id="grupo" name="grupo" class="form-control form-control-sm">
                                                            <?php foreach($selectGrupos as $gr){?>                                                             
                                                                <option value="<?= $gr['id_grupo']?>"><?= $gr[ 'nombre_grupo' ] ?></option>
                                                            <?php }?>
                                                        </select>
                                                    </div>
                                            </div>
                                                <div class="col-lg-3">
                                                    <div class="form-group">
                                                    <label for="status">Trabajador:</label>
                                                        <select id="trabajador" name="trabajador" class="form-control form-control-sm">
                                                            <?php foreach($trabajadores as $tr){ ?>                                                        
                                                                <option value="<?= $tr['id_trabajador']?>"><?= $tr[ 'nombre_trabajador' ].' '.$tr[ 'apellido_trabajador' ] ?></option>
                                                            <?php }?>
                                                        </select>
                                                    </div>
                                            </div>    
                                                    <div class="col-lg-3">
                                                    <div class="form-group">
                                                    <label for="status">Funcion:</label>
                                                        <select id="funcion" name="funcion" class="form-control form-control-sm">
                                                            <option value="1">LIDER</option>
                                                            <option value="2">SUB LIDER</option>
                                                            <option value="3">TRABAJADOR</option>
                                                            
                                                        </select>
                                                    </div>
                                                    </div>
                                        
                                            <div class="col-lg-3">
                                                    <div class="form-group">
                                                
                                                            <button type="submit" id="cremo" class="btn btn-dark btn-sm" style="margin-top:30px;">Asignar a Grupo</button>
                                                    </div>
                                            </div>
                                        
                                                    
                                            </div>
                                    </form>

                                    <hr>

                                            
                                        </div>
                                        <!-- /.card-body -->
                                        </div>
                                        <!-- /.card -->
                                    </div>
                                    <!---->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Procesos -->
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="card card-dark card-outline">

                                <div class="card-header">
                                    <h5 class="card-title m-0" style="color:black; font-weight: bold;">Procesos</h5>
                                </div>

                                <div class="card-body">

                                    <!-- contenido de la vista -->
                                    <div class="row">

                                        <!-- <div class="col-12 col-md-12 col-lg-12 order-2 order-md-1">

                                        </div> -->

                                        <div class="col-12 col-md-12 col-lg-12 order-1 order-md-2">

                                            <form name="form_add_pro" id="form_add_pro" role="form">
                                                <div class="row" style="border:dotted ; border-color:#808080; padding:10px; border-width:2px; margin-bottom:20px;">

                                                    <input type="hidden" name="accion" id="accion" value="crear" />
                                                    <input type="hidden" name="id_proy" id="id_proy" value="<?= $id_proy ?>" />

                                                    <!-- <div class="col-lg-6"> -->

                                                        <!-- <div class="row"> -->

                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <label for="id_gr">Grupo:</label>
                                                                    <select id="id_gr" name="id_gr" class="form-control form-control-sm" required>
                                                                        <option value="" selected disabled>Seleccionar Grupo</option>
                                                                        <?php foreach($selectGrupos as $gru){ ?>
                                                                            <option value="<?= $gru['id_grupo']?>"><?= $gru['nombre_grupo'] ?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-3">
                                                                <div class="form-group">
                                                                    <label for="id_par">Partida:</label>
                                                                    <select id="id_par" name="id_par" class="form-control form-control-sm" required>
                                                                        <option value="" selected disabled>Seleccionar Partida</option>
                                                                        <?php foreach($partidas as $par){ ?>
                                                                            <option value="<?= $par['id']?>">
                                                                                <?= $par['codigo'].' - '.$par['nombre'] ?>
                                                                            </option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <label for="f_ini">Fecha Inicio:</label>
                                                                    <div class="input-group date" id="inicio" data-target-input="nearest">
                                                                        <input type="text" class="datetimepicker-input pl-2" data-target="#inicio" 
                                                                            placeholder="Ingresar Inicio" 
                                                                                name="f_ini" id="f_ini" style="width:76%; font-size:14px;"  required />
                                                                        <div class="input-group-append" data-target="#inicio" data-toggle="datetimepicker" style="">
                                                                            <div class="input-group-text" >
                                                                                <i class="fa fa-calendar"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                    
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <label for="f_ter">Fecha Término:</label>
                                                                    <div class="input-group date" id="fin" data-target-input="nearest">
                                                                        <input type="text" class="datetimepicker-input pl-2" data-target="#fin" 
                                                                            placeholder="Ingresar Término" 
                                                                                name="f_ter" id="f_ter" style="width:76%; font-size:14px;" required />
                                                                        <div class="input-group-append" data-target="#fin" data-toggle="datetimepicker" style="">
                                                                            <div class="input-group-text">
                                                                                <i class="fa fa-calendar"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                    
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <label for="est">Status:</label>
                                                                    <select id="est" name="est" class="form-control form-control-sm" required>
                                                                        <option value="" selected disabled>Seleccionar Status</option>
                                                                        <?php foreach($proceso as $pro){ ?>
                                                                            <option value="<?= $pro['id']?>"><?= $pro['nombre'] ?></option>
                                                                        <?php }?>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="des">Descripción:</label>
                                                                    <input type="text" id="des" name="des" 
                                                                        placeholder="Ingresar Descripción" 
                                                                            class="form-control form-control-sm" required />
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="not">Nota:</label>
                                                                    <input type="text" id="not" name="not"
                                                                        placeholder="Ingresar Nota" 
                                                                            class="form-control form-control-sm" 
                                                                                rows="1" required/>
                                                                </div>
                                                            </div>

                                                        <!-- </div> -->
                                                        
                                                    <!-- </div> -->

                                                    <div class="col-lg-12" style="text-align:right;">
                                                        <button type="submit" id="cremo" class="btn btn-dark btn-sm">Crear Proceso</button>
                                                        <button type="submit" id="modificarproyecto" class="btn btn-danger btn-sm">Modificar Proceso</button>
                                                        <button type="button" id="limpiarproyecto" class="btn btn-warning btn-sm">Limpiar</button>
                                                    </div>

                                                    <div class="col-lg-12" id="ErroresRegistro" style="margin-top:10px;"></div>

                                                    <div class="col-lg-12 loader" style="margin-top:10px; text-align:center;">
                                                        <img src='/img/loader.gif' />
                                                    </div>

                                                </div>
                                            </form>

                                            <table id="example1" class="table table-bordered table-striped">

                                                <thead>
                                                    <tr>
                                                        <th>N°</th>
                                                        <!-- <th>ID</th> -->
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
                                                    
                                                    <?php $count = 1; foreach($pros as $pro) {?>
                                                    <tr>
                                                        <td><?= $count++; ?></td>
                                                        <!-- <td><?= $pro['id']; ?></td> -->
                                                        <td><?= $pro['grupo']['nombre_grupo']; ?></td>
                                                        <td><?= $pro['nom_par']; ?></td>
                                                        <td><?= $pro['fecha_inicio']; ?></td>
                                                        <td><?= $pro['fecha_termino']; ?></td>
                                                        <td><?= $pro['des_pro']; ?></td>
                                                        <td><?= $pro['estado']['nombre']; ?></td>
                                                        <td><?= $pro['nota_proceso']; ?></td>
                                                        <td class="project_progress"> 
                                                            <div class="progress progress-sm">
                                                                <div class="progress-bar bg-green" role="progressbar" aria-valuenow="<?= $pro['prog_pro']; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $pro['prog_pro']; ?>%"></div>
                                                            </div>
                                                            <small>
                                                            Hoy: <b><?= $pro['prog_pro']; ?>%</b>
                                                            </small>
                                                            <div class="progress progress-sm">
                                                                <div class="progress-bar bg-danger" role="progressbar" aria-valuenow="<?= $pro['avance_proceso']; ?>" aria-valuemin="0" aria-valuemax="100" style="width: <?= $pro['avance_proceso']; ?>%"></div>
                                                            </div>
                                                            <small>
                                                            Real: <b><?= $pro['avance_proceso']; ?>%</b>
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
                                </div>
                                            <!---->
                            </div>
                        </div>
                    </div>

                    <!-- LOG DE ENTRADA Y SALIDA DE MATERIALES DEL PROYECTO -->
                    <div class="card card-dark card-outline">
    
                        <div class="card-header">
    
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Registro Entrada Materiales</h5>
    
                        </div>
    
                        <div class="card-body w-100">
                            <!-- general form elements -->
    
                            <!-- <div class="card mb-0"> -->

                                <!-- <div class="p-2 mb-3 border-secondary" style="border:dotted; border-width:2px;"> -->
                                <div class="">
                                <!-- <div class="p-3"> -->
    
                                    <!-- <span style="font-size:18px;"> -->
                                        <!-- <b>Añadir Material</b> -->
                                        <!-- <h3 class="profile-username text-center pb-2">Entradas</h3> -->
                                    <!-- </span> -->

                                    <table id="tab_logs" class="table table-bordered table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th class="col-1">N°</th>
                                                <!-- <th class="col-1">ID</th> -->
                                                <th class="col-1">Id Reg.</th>
                                                <th class="col-2">Ítem</th>
                                                <th class="col-1">Stock</th>
                                                <th class="col-2">Acción</th>
                                                <th class="col-2">Fecha y Hora</th>
                                                <!-- <th class="col-2">*</th> -->
                                            </tr>
                                        </thead>

                                        <tbody>

                                        <?php $count = 1; foreach($bod_logs as $item) {?>
                                            <tr>
                                                <td><?= $count++; ?></td>
                                                <!-- <td><?= $item['id']; ?></td> -->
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

                            <!-- </div> -->

                            <!-- /.card -->
                        </div>

                    </div>

                    <!-- Pedir Material -->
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
                                        
                                    <form name="form_ped_mat" id="form_ped_mat" role="form">

                                        <div class="row">
                                                
                                            <input type="hidden" id="id_proy" name="id_proy" value="<?= $id_proy ?>">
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
                                                    <button type="submit" id="<?= $id_proy; ?>" class="btn btn-dark btn-sm">Pedir</button>
                                                </div>
                                            </div>
                                        
                                        </div>

                                    </form>

                                </div>
                                <!-- /.card-body -->

                            </div>
                            <!-- /.card -->

                            <div class="card card-gray mb-0">

                                <div class="card-header">
                                    <h3 class="card-title">Log Pedido Material</h3>
                                </div>
                                <!-- /.card-header -->

                                <div class="card-body">
                                        
                                <table id="tab_logs2" class="table table-bordered table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th class="col-1">N°</th>
                                            <!-- <th class="col-1">ID</th> -->
                                            <th class="col-2">Ítem</th>
                                            <th class="col-5">Descripción</th>
                                            <th class="col-2">Unidad</th>
                                            <th class="col-2">Fecha y Hora</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php $count = 1; foreach($ped_mat_logs as $pml) {?>
                                            <tr>
                                                <td><?= $count++; ?></td>
                                                <!-- <td><?= $pml['id']; ?></td> -->
                                                <td><?= $pml['item']; ?></td>
                                                <td><?= $pml['des']; ?></td>
                                                <td><?= $pml['uni']; ?></td>
                                                <td><?= $pml['date_time']; ?></td>
                                            </tr>
                                        <?php } ?>
    
                                    </tbody>

                                </table>

                                </div>
                                <!-- /.card-body -->

                            </div>
                            <!-- /.card -->

                        </div>

                    </div>

                </div>
            </div>

            <!-- </div>

                    </div>
                </div>

            </div> -->
        </div>
    </div>

</div>
