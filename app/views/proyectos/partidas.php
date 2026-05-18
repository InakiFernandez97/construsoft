<?php $_SESSION['page'] = '/partidas' ?>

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
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Partidas</h5>
                        </div>

                        <span id="ErroresRegistro"></span>

                        <div class="card-body">
                            <!-- contenido de la vista -->

                                <!-- <div class="row" style="border:dotted ; border-color:#808080; padding:10px; border-width:2px; margin-bottom:20px;"> -->
                                <div class="p-3 mb-3 border-secondary" style="border:dotted 2px">

                                    <form id="form_part" class="" action="" method="post">

                                        <input type="hidden" name="accion" id="accion" value="add_part" />
                                        <input type="hidden" name="id_part" id="id_part" value="" />
                                        <!-- <input type="hidden" name="usuario" value="<?= $_SESSION["IdUser"] ?>" /> -->

                                        <div class="row">

                                            <div class="col-lg-3 mb-2">
                                                <label for="code" class="w-100">Código:</label>
                                                <input type="text" name="code" id="code"
                                                    class="form-control form-control-sm"
                                                        placeholder="Ingresar Código" required/>
                                            </div>

                                            <div class="col-lg-4 mb-2">
                                                <label for="name" class="w-100">Partida:</label>
                                                <input type="text" name="name" id="name" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Partida" required/>
                                            </div>

                                            <div class="col-lg-5 mb-2">
                                                <label class="w-100 invisible">space btn</label>
                                                <!-- <input type="text" name="partida" id="partida" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Partida" required/> -->
                                                <div class="text-right mt-2">
                                                    <!-- <span id="charge"></span> -->
                                                    <button type="submit" id="add_part" class="btn btn-dark btn-sm ">Registrar</button>
                                                    <button type="submit" id="upd_part" class="btn btn-dark btn-sm d-none">Guardar</button>
                                                    <button type="button" id="lim_form_part" class="btn btn-warning btn-sm">Limpiar</button>
                                                </div>
                                            </div>

                                        </div>

                                    </form>

                                </div>

                <table id="example1" class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th class="col-lg-2">Código</th>
                            <th class="col-lg-4">Nombre</th>
                            <th class="col-lg-2">Estado</th>
                            <th class="col-lg-2">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($partidas as $p) {?>
                        <tr>
                            <td><?= $p['codigo']; ?></td>
                            <td><?= $p['nombre']; ?></td>
                            <td><?php  if($p['estado']){echo "ACTIVO";}else if(!$p['estado']){echo "INACTIVO";} ?></td>
                            <!-- Botones de Acción -->
                            <td class="p-1">
                                <div class="row m-0 justify-content-center">
                                    <button type="button" class="btn-sm btn-warning m-1 edit_part"
                                        id="<?= $p['id'] ?>">Modificar</button>
                                    <button type="button" class="btn-sm btn-danger m-1 del_part" 
                                        id="<?= $p['id'] ?>">Eliminar</button>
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