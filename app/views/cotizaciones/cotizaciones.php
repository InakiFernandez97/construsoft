<?php $_SESSION['page'] = '/cotizaciones'; ?>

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

                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Cotizaciones</h5>

                            &nbsp;

                            <button type="button" id="<?= $_SESSION["IdUser"] ?>" 
                                class="btn-sm btn-dark pt-0 pb-0 ml-sm-5 add_coti">
                                    Nueva Cotización</button>

                        </div>

                        <span id="ErroresRegistro"></span>

                        <div class="card-body">
                            <!-- contenido de la vista -->
                              
                                <!-- <div class="row" style="border:dotted ; border-color:#808080; padding:10px; border-width:2px; margin-bottom:20px;"> -->
                                <!-- <div class="p-3 mb-3 border-secondary" style="border:dotted 2px">
                                    
                                    <form id="form_emp" class="" action="" method="post">

                                        <input type="hidden" name="accion" id="accion" value="" />
                                        <input type="hidden" name="id" id="id" value="" />
                                        <input type="hidden" name="usuario" value="<?= $_SESSION["IdUser"] ?>" />

                                        <div class="row">

                                            <div class="col-lg-1 mb-2">
                                                <input type="text" name="rut" id="rut" 
                                                    data-inputmask='"mask": "99999999-9"' data-mask
                                                        class="form-control form-control-sm" 
                                                            placeholder="Rut Empresa" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <input type="text" name="razon_social" id="razon_social" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Razón Social Empresa" required/>
                                            </div>
                                            
                                            <div class="col-lg-2 mb-2">
                                                <input type="text" name="giro" id="giro" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Giro Empresa" required/>
                                            </div>

                                            <div class="col-lg-3 mb-2">
                                                <input type="text" name="direccion" id="direccion" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Dirección Empresa" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <input type="text" name="comuna" id="comuna" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Comuna Empresa" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <input type="text" name="region" id="region" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Región Empresa" required/>
                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="col-lg-3 mb-2">
                                                <input type="text" name="email" id="email" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Correo Empresa" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <input type="text" name="fono" id="fono" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Teléfono Empresa" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <input type="text" name="encargado" id="encargado" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Encargado Empresa" required/>
                                            </div>

                                            <div class="col-lg-2 mb-2">
                                                <input type="text" name="fono_encargado" id="fono_encargado" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Teléfono Encargado" required/>
                                            </div>

                                            <div class="col-lg-3 mb-2">
                                                <input type="text" name="email_encargado" id="email_encargado" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Correo Encargado" required/>
                                            </div>

                                        </div>

                                        <div class="col-lg-12 text-right mt-2">
                                            <span id="charge"></span>
                                            <button type="button" id="reg_emp" class="btn btn-dark btn-sm ">Registrar</button>
                                            <button type="button" id="upd_emp" class="btn btn-dark btn-sm d-none">Guardar</button>
                                            <button type="button" id="lim_form_emp" class="btn btn-warning btn-sm">Limpiar</button>
                                        </div>

                                    </form>

                                </div> -->

                <table id="tab" class="table table-bordered table-hover table-striped">
                  <thead>
                    <tr>
                        <!-- <th class="col-lg-1">ID</th> -->
                        <th class="col-lg-1">N°</th>
                        <th class="col-lg-2">Nombre Cliente</th>
                        <th class="col-lg-1">Tel. Cliente</th>
                        <th class="col-lg-2">Correo Cliente</th>
                        <th class="col-lg-1">Subtotal</th>
                        <th class="col-lg-1">Iva (19%)</th>
                        <th class="col-lg-2">Total</th>
                        <th class="col-lg-1">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $count = 1; foreach($cotisALL as $coti) {?>
                        <tr>
                            <!-- <td><?= $coti['id']; ?></td> -->
                            <td><?= $count++; ?></td>
                            <td><?= $coti['name'] . ' ' . $coti['surname'] ?></td>
                            <td><?= $coti['phone']; ?></td>
                            <td><?= $coti['email']; ?></td>
                            <td class="prices">$ <?= $coti['subtotal']; ?></td>
                            <td class="prices">$ <?= $coti['iva']; ?></td>
                            <td class="prices">$ <?= $coti['total']; ?></td>
                            <td class="text-center">
                                <button type="button" class="btn-sm btn-primary pt-0 pb-0 coti_det"
                                    id="<?= $coti[ 'id' ] ?>">Ver Detalles</button>
                            </td>
                            <!-- Botones de Acción -->
                            <!-- <td class="p-1">
                                <div class="row m-0 justify-content-center">
                                    <button type="button" class="btn-sm btn-warning m-1 mod_emp"
                                        id="<?= $coti[ 'id' ] ?>">Modificar</button>
                                    <button type="button" class="btn-sm btn-danger m-1 eli_emp" 
                                        id="<?= $coti[ 'id' ] ?>">Eliminar</button>
                                </div>
                            </td> -->
                        </tr>
                    <?php } ?>
                 
                  </tbody>
                
                </table>

                <style>
                    /* Aplicar estilo de hover personalizado a los precios */
                    .prices:hover {
                        /*background-color: #f8f9fa;*/ /* Igual a 'bg-light' Cambiar el color de fondo */
                        font-weight: bold; /* Hacer que el texto sea negrita */
                        /* color: #212529; */ /* Color oscuro similar al negro */
                        background-color: rgba(0,0,0,.075); /* Igual a 'table-hover' */
                    }
                </style>

                            <!--fin de contenido de la vista-->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>