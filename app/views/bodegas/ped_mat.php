<?php $_SESSION['page'] = '/ped_mat'; ?>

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

            <div class="card card-dark card-outline">
                <div class="card-header">
                    <h5 class="card-title m-0" style="color:black; font-weight: bold;">Pedido de Material</h5><span id="#ErroresRegistro'"></span>

                </div>
                <div class="card-body row pb-2">
                    <!-- contenido de la vista -->

                    <div class="col-lg-3"></div>

                    <div class="col-lg-6">

                        <form name="formMaterial" id="formMaterial" class="p-2">

                            <div class="card p-3" style="border:dotted ; border-color:#808080; border-width:2px;">

                                <input type="hidden" id="tipo" name="tipo" value="registrar">
                                <input type="hidden" id="idMaterial" name="idMaterial" value="">

                                <div class="p-1">
                                    <input type="text" name="item" id="item" class="form-control form-control-sm" placeholder="Ingrese ITEM A565658" value="" style="text-transform:uppercase;" required/>
                                </div>

                                <div class="p-1"> 
                                    <textarea class="form-control form-control-sm" 
                                        name="descripcion" id="descripcion" rows="3" value="" 
                                            style="text-transform:uppercase;" 
                                                placeholder="Descripcion del material" required></textarea>
                                </div>

                                <div class="p-1">
                                    <select class="form-control form-control-sm" id="medida" name="medida" required>
                                        <option value="0">Selecciona Medida</option>
                                        <option value="MI">MI</option>
                                        <option value="GL">GL</option>
                                        <option value="MES">MES</option>
                                        <option value="UN">UN</option>
                                        <option value="M3">M3</option>
                                        <option value="M3">M2</option>
                                        <option value="KG">KG</option>
                                    </select>
                                </div>

                                <div class="pt-3 text-center">
                                    <button type="submit" id="nuevoMaterial" class="btn btn-dark btn-sm">Pedir Material</button>
                                    <button type="button" id="limpiarmaterial" class="btn btn-warning btn-sm">Limpiar</button>
                                </div>

                                <div class="" id="ErroresRegistro" style="margin-top:10px;"> </div>
                                <div class="loader" style="margin-top:10px; text-align:center;"> <img src='/img/loader.gif' /></div>

                            </div>

                        </form>
                        
                    </div>
                        
                    <div class="col-lg-3"></div>

                    <!-- <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="col-1">ID</th>
                                <th class="col-2">Item</th>
                                <th class="col-5">Descripci�n</th>
                                <th class="col-1">Unidad</th>
                                <th class="col-1">Estado</th>
                                <th class="col-2">*</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($material as $pro) {?>
                            <tr>
                                <td><?php echo $pro['id_material']; ?></td>
                                <td><?php echo $pro['item_material']; ?></td>
                                <td><?php echo $pro['descripcion_material']; ?></td>
                                <td><?php echo $pro['unidad_material']; ?></td>
                                <td><?php  if($pro['estado'] == 1){echo "ACTIVO";}else if($pro['estado'] == 2){echo "INACTIVO";} ?></td>

                                <td>
                                    <button type="button" class="btn-sm btn-success mod_material" id="<?php echo $pro[ 'id_material' ] ?>">Modificar</button>
                                    <button type="button" class="btn-sm btn-danger eliminar_material" id="<?php echo $pro[ 'id_material' ] ?>">Eliminar</button>
                                </td>

                            </tr>
                        <?php } ?>

                        </tbody>

                    </table> -->

                    <!--fin de contenido de la vista-->
                </div>
            </div>

        </div>
    </div>

</div>