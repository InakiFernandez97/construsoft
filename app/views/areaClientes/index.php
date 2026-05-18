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
            <div class="row">

                <!-- /.col-md-6 -->

                <div class="col-lg-4">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">General</h5>
                        </div>
                        <div class="card-body">
                            <!-- contenido de la vista -->
                            <strong><i class="fas fa-pencil-alt mr-1"></i> Empresa</strong>

                                <p class="text-muted">
                                <span class="tag tag-success"><?= $empresa[ 'razon_social_empresa' ] ?>  </span><br>
                          
                                </p>

                                <hr>
                                <strong><i class="fas fa-pencil-alt mr-1"></i> Rut</strong>

                                <p class="text-muted">
                                <span class="tag tag-success"><?= $empresa[ 'rut_empresa' ] ?>  </span><br>
              
                                </p>

                                <hr>
                                <strong><i class="fas fa-pencil-alt mr-1"></i> Dirección</strong>
                                <p class="text-muted">

                                    <span class="tag tag-success"><?= $empresa[ 'direccion_empresa' ] ?></span>

                                </p>
                                <hr>
                                                <strong><i class="fas fa-pencil-alt mr-1"></i> Contacto Encargado</strong>

                                                <p class="text-muted">
                                                    <span class="tag tag-success"><?= $empresa[ 'encargado_empresa' ] ?>  </span><br>
                                                    <span class="tag tag-success"><?= $empresa[ 'email_encargado_empresa' ] ?>  </span><br>
                                                    <span class="tag tag-success"><?= $empresa[ 'fono_encargado_empresa' ] ?></span>
                                                
                                                </p>



                            <!--fin de contenido de la vista-->
                        </div>
                    </div>
                </div>



                <div class="col-lg-8">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Mis Proyectos</h5>
                        </div>
                        <div class="card-body">
                            <!-- contenido de la vista -->
                            <table id="tab_pro" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                      <th>Num. Proyecto</th>
                    <th>Nombre Proyecto</th>
                    <th>Status</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Termin.</th>
                       <th>Avance</th>
                    <th>Status</th>

                    <th>*</th>
                  
                  </tr>
                  </thead>
                  <tbody>
                  <?php foreach($proye as $pro) {?>
                  <tr>
                    <td><?= $pro['id_proyecto']; ?></td>
                    <td><?= $pro['nombre_proyecto']; ?></td>
                    <td><?= $pro['nombre_estado']; ?></td>
                    <td> <?= $pro['fecha_inicio']; ?></td>
                    <td><?= $pro['fecha_termino']; ?></td>
                        <td><?= $pro['avance'].'%'; ?></td>
                    <td><?php  if($pro['status_proyecto'] == 1){echo '<span class="badge badge-success" >ACTIVA</span>';}else{echo '<span class="badge badge-DANGER" >INACTIVA</span>';} ?></td>
                
                    <td>

                   
                        <button type="button" class="btn-sm btn-danger miproye" id="<?= $pro[ 'id_proyecto' ] ?>">Entrar a Proyecto</button>
         
                  </td>
                  
                  </tr>
                  <?php } ?>
                 
                 
               
                 
                  
                  </tbody>
                
                </table>




                            <!--fin de contenido de la vista-->
                        </div>
                    </div>
                </div>




            </div>
        </div>
    </div>



</div>
