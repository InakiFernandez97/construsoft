<?php $_SESSION['page'] = '/materiales'; ?>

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

                <!-- /.col-md-12 -->

                <div class="col-lg-12">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Maestro Materiales</h5><span id="#ErroresRegistro'"></span>

                        </div>
                        <div class="card-body">
                            <!-- contenido de la vista -->

                            <form name="formMaterial" id="formMaterial" role="form" class="p-2">
                                <div class="row pt-3 pb-1" style="border:dotted ; border-color:#808080; border-width:2px;">

                                    <input type="hidden" id="tipo" name="tipo" value="registrar">
                                    <input type="hidden" id="idMaterial" name="idMaterial" value="">

                                    <div class="col-lg-1"></div>

                                    <div class="col-lg-2 p-1">
                                        <label for="item">Ítem Material</label>
                                        <input type="text" name="item" id="item" class="form-control form-control-sm" placeholder="Ingresar Ítem" value="" required/>
                                    </div>

                                    <div class="col-lg-5 p-1">
                                        <label for="descripcion">Descripción Material:</label>
                                        <input type="text" name="descripcion" id="descripcion" class="form-control form-control-sm" placeholder="Ingresar Descripción" value="" required/>
                                    </div>

                                    <div class="col-lg-1 p-1">
                                        <label for="medida">Unidad:</label>
                                        <select class="form-control form-control-sm" id="medida" name="medida" required>
                                            <option value="0">UNIDAD</option>
                                            <option value="MI">MI</option>
                                            <option value="GL">GL</option>
                                            <option value="MES">MES</option>
                                            <option value="UN">UN</option>
                                            <option value="M3">M3</option>
                                            <option value="M3">M2</option>
                                            <option value="KG">KG</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-2 p-1 text-right">
                                        <label for="" class="invisible">space btn space btn</label>
                                        <button type="submit" id="nuevoMaterial" class="btn btn-dark btn-sm">Guardar Material</button>
                                        <button type="submit" id="modificarmaterial" class="btn btn-danger btn-sm">Modificar Material</button>
                                        <button type="button" id="limpiarmaterial" class="btn btn-warning btn-sm">Limpiar</button>
                                    </div>

                                    <div class="col-lg-1"></div>

                                    <div class="col-lg-12" id="ErroresRegistro" style="margin-top:10px;"> </div>
                                    <div class="col-lg-12 loader" style="margin-top:10px; text-align:center;"> <img src='/img/loader.gif' /></div>

                                </div>
                            </form>

                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="col-1">ID</th>
                                        <th class="col-2">Item</th>
                                        <th class="col-5">Descripción</th>
                                        <th class="col-1">Unidad</th>
                                        <th class="col-1">Estado</th>
                                        <th class="col-2">*</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach($material as $pro) {?>
                                    <tr>
                                        <td><?= $pro['id_material']; ?></td>
                                        <td><?= $pro['item_material']; ?></td>
                                        <td><?= $pro['descripcion_material']; ?></td>
                                        <td><?= $pro['unidad_material']; ?></td>
                                        <td><?php  if($pro['estado'] == 1){echo "ACTIVO";}else if($pro['estado'] == 0){echo "INACTIVO";} ?></td>

                                        <td>
                                            <button type="button" class="btn-sm btn-success edit_mat" id="<?= $pro[ 'id_material' ] ?>">Modificar</button>
                                            <button type="button" class="btn-sm btn-danger del_mat" id="<?= $pro[ 'id_material' ] ?>">Eliminar</button>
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