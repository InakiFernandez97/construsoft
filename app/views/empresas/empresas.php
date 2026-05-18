<?php $_SESSION['page'] = '/empresas' ?>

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
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Empresas</h5>
                        </div>

                        <span id="ErroresRegistro"></span>

                        <div class="card-body">
                            <!-- contenido de la vista -->
                              
                                <!-- <div class="row" style="border:dotted ; border-color:#808080; padding:10px; border-width:2px; margin-bottom:20px;"> -->
                                <div class="p-3 mb-3 border-secondary" style="border:dotted 2px">
                                    
                                    <form id="form_emp" class="" action="" method="post">

                                        <input type="hidden" name="accion" id="accion" value="" />
                                        <input type="hidden" name="id" id="id" value="" />
                                        <input type="hidden" name="usuario" value="<?= $_SESSION["IdUser"] ?>" />

                                        <div class="row">

                                            <!-- data-inputmask='"mask": "99999999-9"' data-mask  -->
                                            <div class="col-lg-1 mb-2">
                                                <label for="rut" class="w-100">Rut:</label>
                                                <input type="text" name="rut" id="rut"
                                                    class="form-control form-control-sm"
                                                    data-inputmask='"mask": "99999999-*"' data-mask placeholder="Rut" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <label for="razon_social" class="w-100">Razón Social:</label>
                                                <input type="text" name="razon_social" id="razon_social" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Razón Social" required/>
                                            </div>
                                            
                                            <div class="col-lg-2 mb-2">
                                                <label for="giro" class="w-100">Giro:</label>
                                                <input type="text" name="giro" id="giro" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Giro" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <label for="comuna" class="w-100">Comuna:</label>
                                                <input type="text" name="comuna" id="comuna" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Comuna" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <label for="region" class="w-100">Región:</label>
                                                <input type="text" name="region" id="region" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Región" required/>
                                            </div>

                                            <div class="col-lg-3 mb-2">
                                                <label for="direccion" class="w-100">Dirección:</label>
                                                <input type="text" name="direccion" id="direccion" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Dirección" required/>
                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="col-lg-3 mb-2">
                                                <label for="email" class="w-100">Correo:</label>
                                                <input type="text" name="email" id="email" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Correo" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <label for="fono" class="w-100">Teléfono:</label>
                                                <input type="text" name="fono" id="fono"
                                                    class="form-control form-control-sm"
                                                    data-inputmask='"mask": "+56999999999"' data-mask placeholder="Ingresar Teléfono" required/ />
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <label for="encargado" class="w-100">Encargado:</label>
                                                <input type="text" name="encargado" id="encargado" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Encargado" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <label for="fono_encargado" class="w-100">Teléfono Encargado:</label>
                                                <input type="text" name="fono_encargado" id="fono_encargado"
                                                    class="form-control form-control-sm"
                                                    data-inputmask='"mask": "+56999999999"' data-mask placeholder="Ingresar Teléfono Encargado" required/ />
                                            </div>

                                            <div class="col-lg-3 mb-2">
                                                <label for="email_encargado" class="w-100">Correo Encargado:</label>
                                                <input type="text" name="email_encargado" id="email_encargado" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Correo Encargado" required/>
                                            </div>

                                        </div>

                                        <div class="col-lg-12 text-right mt-2">
                                            <span id="charge"></span>
                                            <button type="button" id="reg_emp" class="btn btn-dark btn-sm ">Registrar</button>
                                            <button type="button" id="upd_emp" class="btn btn-dark btn-sm d-none">Guardar</button>
                                            <button type="button" id="lim_form_emp" class="btn btn-warning btn-sm">Limpiar</button>
                                        </div>

                                    </form>

                                </div>

                <table id="example1" class="table table-bordered table-hover table-striped">
                  <thead>
                    <tr>
                        <th class="col-lg-1">Rut</th>
                        <th class="col-lg-1">Razón Social</th>
                        <th class="col-lg-1">Giro</th>
                        <th class="col-lg-1">Dirección</th>
                        <th class="col-lg-1">Comuna</th>
                        <th class="col-lg-1">Región</th>
                        <th class="col-lg-1">Correo</th>
                        <th class="col-lg-1">Teléfono</th>
                        <th class="col-lg-1">Encargado</th>
                        <th class="col-lg-1">Teléfono Encargado</th>
                        <th class="col-lg-1">Correo Encargado</th>
                        <th class="col-lg-1">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($empresasAll as $emp) {?>
                        <tr>
                            <td><?= $emp['rut_empresa']; ?></td>
                            <td><?= $emp['razon_social_empresa']; ?></td>
                            <td><?= $emp['giro_empresa']; ?></td>
                            <td><?= $emp['direccion_empresa']; ?></td>
                            <td><?= $emp['comuna_empresa']; ?></td>
                            <td><?= $emp['region_empresa']; ?></td>
                            <td><?= $emp['email_empresa']; ?></td>
                            <td><?= $emp['fono_empresa']; ?></td>
                            <td><?= $emp['encargado_empresa']; ?></td>
                            <td><?= $emp['fono_encargado_empresa']; ?></td>
                            <td><?= $emp['email_encargado_empresa']; ?></td>
                            <!-- Botones de Acción -->
                            <td class="p-1">
                                <div class="row m-0 justify-content-center">
                                    <button type="button" class="btn-sm btn-warning m-1 mod_emp"
                                        id="<?= $emp[ 'id_empresa' ] ?>">Modificar</button>
                                    <button type="button" class="btn-sm btn-danger m-1 eli_emp" 
                                        id="<?= $emp[ 'id_empresa' ] ?>">Eliminar</button>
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