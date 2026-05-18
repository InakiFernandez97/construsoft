<?php $_SESSION['page'] = '/trabajadores' ?>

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
    <div class="content">
        <div class="container-fluid">
            <div class="row">
            <div class="loader"></div>
                <!-- /.col-md-12 -->
              
                <div class="col-lg-12">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Trabajadores</h5>
                        </div>

                        <span id="ErroresRegistro"></span>

                        <div class="card-body">
                            <!-- contenido de la vista -->
                              
                                <!-- <div class="row" style="border:dotted ; border-color:#808080; padding:10px; border-width:2px; margin-bottom:20px;"> -->
                                <div class="p-3 mb-3 border-secondary" style="border:dotted 2px">
                                    
                                    <form id="form_tra" class="" action="" method="post">

                                        <input type="hidden" name="accion" id="accion" value="" />
                                        <input type="hidden" name="id" id="id" value="" />
                                        <input type="hidden" name="usuario" value="<?= $_SESSION["IdUser"] ?>" />

                                        <div class="row">

                                            <div class="col-lg-2 mb-2">
                                                <label for="rut" class="w-100">Rut:</label>
                                                <input type="text" name="rut" id="rut" 
                                                    class="form-control form-control-sm" 
                                                    data-inputmask='"mask": "99999999-*"' data-mask placeholder="Ingresar Rut" required/>
                                            </div>

                                            <div class="col-lg-3 mb-2">
                                                <label for="nombre" class="w-100">Nombre(s):</label>
                                                <input type="text" name="nombre" id="nombre" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Nombre(s)" required/>
                                            </div>

                                            <div class="col-lg-3 mb-2">
                                                <label for="apellido" class="w-100">Apellido(s):</label>
                                                <input type="text" name="apellido" id="apellido" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Apellido(s)" required/>
                                            </div>

                                            <div class="col-lg-1 mb-2">
                                                <label for="edad" class="w-100">Edad:</label>
                                                <input type="number" name="edad" id="edad" min="18" max="75" step="1" value="18"
                                                    class="form-control form-control-sm" 
                                                        placeholder="Edad" required/>
                                            </div>

                                            <div class="col-lg-3 mb-2">
                                                <label for="domicilio" class="w-100">Domicilio:</label>
                                                <input type="text" name="domicilio" id="domicilio" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Domicilio" required/>
                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="col-lg-2 mb-2">
                                                <label for="nacionalidad" class="w-100">Nacionalidad:</label>
                                                <input type="text" name="nacionalidad" id="nacionalidad" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Nacionalidad" required/>
                                            </div>

                                            <div class="col-lg-3 mb-2">
                                                <label for="profesion" class="w-100">Profesión:</label>
                                                <input type="text" name="profesion" id="profesion" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Profesión" required/>
                                            </div>

                                            <div class="col-lg-4 mb-2">
                                                <label for="experiencia" class="w-100">Experiencia:</label>
                                                <input type="text" name="experiencia" id="experiencia" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Experiencia" required/>
                                            </div>

                                            <div class="col-lg-3 mb-2">
                                                <label for="tipo_contrato" class="w-100">Tipo Contrato:</label>
                                                <input type="text" name="tipo_contrato" id="tipo_contrato" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Tipo Contrato" required/>
                                            </div>

                                        </div>

                                        <div class="col-lg-12 text-right mt-2">
                                            <span id="charge"></span>
                                            <button type="button" id="reg_tra" class="btn btn-dark btn-sm ">Registrar</button>
                                            <button type="button" id="upd_tra" class="btn btn-dark btn-sm d-none">Guardar</button>
                                            <button type="button" id="lim_form_tra" class="btn btn-warning btn-sm">Limpiar</button>
                                        </div>

                                    </form>

                            </div>

                <table id="example1" class="table table-bordered table-hover table-striped">
                  <thead>
                    <tr>
                        <th class="col-lg-1">Rut</th>
                        <th class="col-lg-1">Nombre</th>
                        <th class="col-lg-1">Apellido</th>
                        <th class="col-lg-1">Edad</th>
                        <th class="col-lg-2">Domicilio</th>
                        <th class="col-lg-1">Nacionalidad</th>
                        <th class="col-lg-1">Profesión</th>
                        <th class="col-lg-1">Experiencia</th>
                        <th class="col-lg-1">Contrato</th>
                        <th class="col-lg-1">Ficha</th>
                        <th class="col-lg-1">Acción</th>
                        <!-- <th class="col-lg-2 d-none d-sm-table-cell">Acción</th> -->
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($trabajadoresAll as $tra) {?>
                        <tr>
                            <td><?= $tra['rut_trabajador']; ?></td>
                            <td><?= $tra['nombre_trabajador']; ?></td>
                            <td><?= $tra['apellido_trabajador']; ?></td>
                            <td><?= $tra['edad_trabajador']; ?></td>
                            <td><?= $tra['domicilio_trabajador']; ?></td>
                            <td><?= $tra['nacionalidad_trabajador']; ?></td>
                            <td><?= $tra['profesion_trabajador']; ?></td>
                            <td><?= $tra['experiencia_trabajador']; ?></td>
                            <td><?= $tra['tipo_contrato_trabajador']; ?></td>
                            <td class="text-center">
                                <button type="button" class="btn-sm btn-primary pt-0 pb-0 ficha_tra"
                                    id="<?= $tra[ 'id_trabajador' ] ?>">Ver Ficha</button>
                            </td>
                            <!-- Botones de Acción -->
                            <!-- <td class="d-none d-sm-table-cell p-1"> -->
                            <td class="p-1">
                                <div class="row m-0 justify-content-center">
                                    <button type="button" class="btn-sm btn-warning m-1 mod_tra"
                                        id="<?= $tra[ 'id_trabajador' ] ?>">Modificar</button>
                                    <button type="button" class="btn-sm btn-danger m-1 eli_tra" 
                                        id="<?= $tra[ 'id_trabajador' ] ?>">Eliminar</button>
                                </div>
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