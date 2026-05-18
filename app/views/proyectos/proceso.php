<?php $_SESSION['page'] = '/proceso' ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        Panel <small>Proceso</small>
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/panel">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <?= $menuVal ?>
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

                <!-- /.col-md-6 -->

                <!-- PROCESO -->
                <div class="col-lg-4">

                    <!-- ACTUALIZACIÓN DEL PROCESO -->
                    <div class="card card-dark card-outline">

                        <div class="card-header">

                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Progreso Proceso</h5>

                        </div>

                        <div class="card-body w-100">
                            <!-- general form elements -->

                            <!-- <div class="card mb-0"> -->

                                <!-- <div class="p-2 mb-3 border-secondary" style="border:dotted; border-width:2px;"> -->
                                <!-- <div class="p-3"> -->
                                <div class="">

                                    
                                    <div class="text-center mb-3">

                                        <!-- <h5 class="card-title col-1 m-0" style="color:black; font-weight: bold;">Bodega</h5><span id="#ErroresRegistro'"></span> -->
                                        <h3 class="profile-username">Actualizar Avance</h3>

                                    </div>

                                    <!-- FORMULARIO DE ACTUALIZACIÓN DE AVANCE DEL PROCESO -->
                                    <form name="form_av_pro" id="form_av_pro" role="form" 
                                        class="border p-3">

                                        <div class="row">
                                                
                                            <input type="hidden" id="id_pd" name="id_pd" value="<?= $id_pd; ?>">
                                            <input type="hidden" id="accion" name="accion" value="upd_av_pro">

                                            <input type="number" id="av_pro" name="av_pro" class="d-none" value="<?= $pro['avance_proceso']; ?>">
                                            <input type="number" id="prog_pro" name="prog_pro" class="d-none" value="<?= $pro['prog_pro']; ?>">

                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label>Porcentaje:</label>
                                                </div>
                                            </div>
                                            
                                            <div class="col-3">
                                                <div class="form-group">
                                                    <input type="number" name="prog" id="prog" 
                                                        class="form-control form-control-sm" 
                                                            placeholder="Avance Real" value="<?= $pro['avance_proceso'] < 100 ? $pro['avance_proceso'] + 1 : $pro['avance_proceso']; ?>" step="1" 
                                                                min="<?= $pro['avance_proceso'] < 100 ? $pro['avance_proceso'] + 1 : $pro['avance_proceso']; ?>" max="100" <?= $pro['avance_proceso'] >= 100 ? 'disabled' : ''; ?>/>
                                                    <div>
                                                        <ul id="list_prog" 
                                                            class="list-group position-absolute 
                                                                bg-white w-100 rounded-0 d-none">
                                                            <!-- <li class="list-group-item"
                                                                id="stock_test">
                                                            </li> -->
                                                            <!-- <span id="stock_test"></span> -->
                                                            <li class="list-group-item">10</li>
                                                            <li class="list-group-item">20</li>
                                                            <li class="list-group-item">30</li>
                                                            <li class="list-group-item">40</li>
                                                            <li class="list-group-item">50</li>
                                                            <li class="list-group-item">60</li>
                                                            <li class="list-group-item">70</li>
                                                            <li class="list-group-item">80</li>
                                                            <li class="list-group-item">90</li>
                                                            <li class="list-group-item">100</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-1">
                                                <div class="form-group">
                                                    %
                                                </div>
                                            </div>

                                            <div class="col-4 text-right">
                                                <div class="form-group">
                                                    <!-- <button type="submit" id="btn_con_mat_pro" class="btn btn-dark btn-sm" <?= $pro['prog_pro'] == 100 ? 'disabled' : ''; ?>>Actualizar</button> -->
                                                    <button type="submit" id="" class="btn btn-dark btn-sm" <?= $pro['avance_proceso'] == 100 ? 'disabled' : ''; ?>>Actualizar</button>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-group mb-0">
                                                    <label>Avance Real:</label>
                                                    <a class="float-right"><?= $pro['avance_proceso']; ?> %</a>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12">
                                                <div class="form-group mb-0">
                                                    <div class="progress progress-sm">
                                                        <div class="progress-bar bg-secondary" role="progressbar" aria-valuenow="<?= $pro['avance_proceso']; ?>" 
                                                            aria-valuemin="0" aria-valuemax="100" style="width: <?= $pro['avance_proceso']; ?>%"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-group mb-0">
                                                    <label>Progreso:</label>
                                                    <a class="float-right"><?= $pro['prog_pro']; ?> %</a>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12">
                                                <div class="form-group mb-0">
                                                    <div class="progress progress-sm">
                                                        <div class="progress-bar" role="progressbar" aria-valuenow="<?= $pro['prog_pro']; ?>" 
                                                            aria-valuemin="0" aria-valuemax="100" style="width: <?= $pro['prog_pro']; ?>%"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        
                                        </div>

                                    </form>

                                </div>

                            <!-- </div> -->

                            <!-- /.card -->
                        </div>

                    </div>

                    <!-- INFORMACIÓN DEL PROCESO -->
                    <div class="card card-dark card-outline">

                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Información Proceso</h5>
                        </div>

                        <div class="card-body">
                            <!-- general form elements -->
                            <div class="card card-primary mb-0">
                                <!-- -->
                                <div class="card-body box-profile">

                                    <!-- <div class="text-center">
                                        <b class="">Proceso <?= $pro['id']; ?></b>
                                    </div> -->

                                    <h3 class="profile-username text-center mt-0">Proceso</h3>

                                    <ul class="list-group list-group-unbordered mb-3">

                                        <li class="list-group-item">
                                            <b>ID</b> <a class="float-right"><?= $pro['id']; ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Descripción</b> <a class="float-right"><?= $pro['des_pro']; ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Proyecto</b> <a class="float-right"><?= $pro['nom_proy']; ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Grupo</b> <a class="float-right"><?= $pro['grupo']['nombre_grupo']; ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Cód. Partida</b> <a class="float-right"><?= $pro['cod_par']; ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Partida</b> <a class="float-right"><?= $pro['nom_par']; ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Inicio</b> <a class="float-right"><?= $pro['fecha_inicio']; ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Término</b> <a class="float-right"><?= $pro['fecha_termino']; ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Estado</b> <a class="float-right"><?= $pro['status']; ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Avance</b> <a class="float-right"><?= $pro['prog_pro']; ?> %</a>
                                            <div class="progress progress-sm">
                                                <div class="progress-bar" role="progressbar" aria-valuenow="<?= $pro['prog_pro']; ?>" 
                                                    aria-valuemin="0" aria-valuemax="100" style="width: <?= $pro['prog_pro']; ?>%"></div>
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Nota</b> <a class="float-right"><?= $pro['nota_proceso']; ?></a>
                                        </li>

                                    </ul>

                                </div>
                                <!-- -->

                            </div>
                            <!-- /.card -->
                        </div>
                    </div>

                </div>

                <!-- SUB BODEGA DEL PROCESO -->
                <div class="col-lg-8">

                    <!-- MATERIALES DEL PROCESO -->
                    <div class="card card-dark card-outline">

                        <div class="card-header">

                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Bodega Proceso</h5>

                        </div>

                        <div class="card-body w-100">
                            <!-- general form elements -->

                            <!-- <div class="card mb-0"> -->

                                <!-- <div class="p-2 mb-3 border-secondary" style="border:dotted; border-width:2px;"> -->
                                <!-- <div class="p-3"> -->
                                <div class="">

                                    <div class="row justify-content-center mb-3">
                                        
                                        <!-- <h5 class="card-title col-1 m-0" style="color:black; font-weight: bold;">Bodega</h5><span id="#ErroresRegistro'"></span> -->
                                        <!-- <h3 class="profile-username col-2">Añadir Material</h3> -->

                                        <div class="list-group col-2 text-center" id="list-tab" role="tablist">

                                            <button class="list-group-item list-group-item-action p-0 active" id="btn_con_pro_stock" 
                                                data-toggle="list" href="#list-home" role="tab" aria-controls="home">Consumir Stock</button>

                                            <button class="list-group-item list-group-item-action p-0" id="btn_add_pro_mat" 
                                                data-toggle="list" href="#list-profile" role="tab" aria-controls="profile">Añadir Material</button>

                                        </div>

                                        <div class="col-1"></div>

                                        <div id="" class="col-5 border border-info rounded text-center row" role="alert" 
                                            style="background-color: rgb(24,164,188, 0.1);">
                                            <!-- <ion-icon class="information-circle-outline"></ion-icon> -->
                                            <i class="ion-ios-information p-2"></i>
                                            <span class="col-1"></span>
                                            <div id="des_bod_pro_action" class="p-2"></div>
                                        </div>

                                    </div>

                                    <div class="tab-content" id="nav-tabContent">

                                        <div class="tab-pane fade show active" id="list-home" role="tabpanel" aria-labelledby="btn_add_pro_mat">

                                            <!-- CONSUMIR MATERIAL DEL PROCESO -->
                                            <form name="form_con_mat_pro" id="form_con_mat_pro" role="form" 
                                                class="border mb-3">

                                                <div class="row mt-2">
                                                        
                                                    <input type="hidden" id="id_pd" name="id_pd" value="<?= $id_pd; ?>">
                                                    <input type="hidden" id="id_bp" name="id_bp" value="">
                                                    <input type="hidden" id="id_item" name="id_item" value="">

                                                    <div class="col-1"></div>

                                                    <div class="col-2 pl-0">
                                                        <div class="form-group">
                                                            <label>Ítem:</label>
                                                            <input type="text" name="item" id="item"
                                                                class="form-control form-control-sm border-0" 
                                                                    placeholder="Ingresar Ítem" 
                                                                        title="Ítem Material" 
                                                                            value="" readonly required/>
                                                        </div>
                                                    </div>

                                                    <div class="col-5 pl-0">
                                                        <div class="form-group">
                                                            <label>Descripción:</label>
                                                            <input type="text" name="des" id="des" 
                                                                class="form-control form-control-sm border-0" 
                                                                    placeholder="Descripción Material" 
                                                                        value="" readonly required/>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 pl-0">
                                                        <div class="form-group">
                                                            <label>Unidad:</label>
                                                            <input type="text" name="uni" id="uni" 
                                                                class="form-control form-control-sm border-0" 
                                                                    placeholder="Unidad" 
                                                                        value="" readonly required/>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 pl-0">
                                                        <div class="form-group">
                                                            <label>Stock:</label>
                                                            <input type="number" name="stock" id="stock" 
                                                                class="form-control form-control-sm" 
                                                                    placeholder="Stock" value="1" step="1" 
                                                                        min="1" max="10" required/>
                                                            <div>
                                                                <ul id="list_stock_con_mat_pro" 
                                                                    class="list-group position-absolute 
                                                                        bg-white w-100 rounded-0 d-none">
                                                                    <!-- <li class="list-group-item"
                                                                        id="stock_test">
                                                                    </li> -->
                                                                    <!-- <span id="stock_test"></span> -->
                                                                    <li class="list-group-item">1</li>
                                                                    <li class="list-group-item">2</li>
                                                                    <li class="list-group-item">3</li>
                                                                    <li class="list-group-item">4</li>
                                                                    <li class="list-group-item">5</li>
                                                                    <li class="list-group-item">6</li>
                                                                    <li class="list-group-item">7</li>
                                                                    <li class="list-group-item">8</li>
                                                                    <li class="list-group-item">9</li>
                                                                    <li class="list-group-item">10</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 text-right">
                                                        <div class="form-group">
                                                            <label class="invisible">space</label>
                                                            <button type="submit" id="btn_con_mat_pro" class="btn btn-dark btn-sm">Consumir</button>
                                                        </div>
                                                    </div>

                                                    <div class="col-1"></div>
                                                
                                                </div>

                                            </form>

                                        </div>

                                        <div class="tab-pane fade" id="list-profile" role="tabpanel" aria-labelledby="btn_con_pro_stock">
                                            
                                            <!-- AÑADIR MATERIAL AL PROCESO -->
                                            <form name="form_add_mat_pro" id="form_add_mat_pro" role="form" 
                                                class="border mb-3">

                                                <div class="row mt-2">
                                                        
                                                    <input type="hidden" id="id_bod" name="id_bod" value="<?= $id_bod; ?>">
                                                    <input type="hidden" id="id_pd" name="id_pd" value="<?= $id_pd; ?>">
                                                    <input type="hidden" id="id_item" name="id_item" value="">

                                                    <div class="col-1"></div>

                                                    <div class="col-2 pl-0">
                                                        <div class="form-group">
                                                            <label>Ítem:</label>
                                                            <input type="hidden" name="search_item_pro" id="search_item_pro">
                                                            <input type="text" name="bus_item_mat_pro" id="bus_item_mat_pro"
                                                                class="form-control form-control-sm" 
                                                                    placeholder="Ingresar Ítem" 
                                                                        title="Ingresar Ítem" 
                                                                            value="" required/>
                                                            <ul id="list_item_pro" class="list-group bg-white"></ul>
                                                        </div>
                                                    </div>

                                                    <div class="col-5 pl-0">
                                                        <div class="form-group">
                                                            <label>Descripción:</label>
                                                            <input type="text" name="des" id="des" 
                                                                class="form-control form-control-sm border-0" 
                                                                    placeholder="Descripción Material" 
                                                                        value="" readonly required/>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 pl-0">
                                                        <div class="form-group">
                                                            <label>Unidad:</label>
                                                            <input type="text" name="uni" id="uni" 
                                                                class="form-control form-control-sm border-0" 
                                                                    placeholder="Unidad" 
                                                                        value="" readonly required/>
                                                        </div>
                                                    </div>

                                                    <div class="col-1 pl-0">
                                                        <div class="form-group">
                                                            <label>Stock:</label>
                                                            <input type="number" name="stock" id="stock" 
                                                                class="form-control form-control-sm" 
                                                                    placeholder="Stock" value="1" step="1" 
                                                                        min="1" max="10" required/>
                                                            <div>
                                                                <ul id="list_stock_mat_pro" 
                                                                    class="list-group position-absolute 
                                                                        bg-white w-100 rounded-0 d-none">
                                                                    <!-- <li class="list-group-item"
                                                                        id="stock_test">
                                                                    </li> -->
                                                                    <!-- <span id="stock_test"></span> -->
                                                                    <li class="list-group-item">1</li>
                                                                    <li class="list-group-item">2</li>
                                                                    <li class="list-group-item">3</li>
                                                                    <li class="list-group-item">4</li>
                                                                    <li class="list-group-item">5</li>
                                                                    <li class="list-group-item">6</li>
                                                                    <li class="list-group-item">7</li>
                                                                    <li class="list-group-item">8</li>
                                                                    <li class="list-group-item">9</li>
                                                                    <li class="list-group-item">10</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                
                                                    <div class="col-1 text-right">
                                                        <div class="form-group">
                                                            <label class="invisible">Button</label>
                                                            <button type="submit" id="btn_add_mat_pro" class="btn btn-dark btn-sm">Añadir</button>
                                                        </div>
                                                    </div>

                                                    <div class="col-1"></div>
                                                
                                                </div>

                                            </form>

                                        </div>

                                    </div>

                                    <table id="example1" class="table table-bordered table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th class="col-1">N°</th>
                                                <!-- <th class="col-1">ID</th> -->
                                                <th class="col-2">Item</th>
                                                <th class="col-5">Descripción</th>
                                                <th class="col-1">Unidad</th>
                                                <th class="col-1">Stock</th>
                                                <th class="col-1">Estado</th>
                                                <th class="col-1">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php $count = 1; foreach($pro['items'] as $item) {?>
                                            <tr>
                                                <td><?= $count++; ?></td>
                                                <!-- <td><?= $item['id']; ?></td> -->
                                                <td><?= $item['item_material']; ?></td>
                                                <td><?= $item['descripcion_material']; ?></td>
                                                <td><?= $item['unidad_material']; ?></td>
                                                <td><?= $item['stock']; ?></td>
                                                <td><?php  if($item['estado'] == 1){echo "ACTIVO";}else if($item['estado'] == 0){echo "INACTIVO";} ?></td>
                                                <td>
                                                    <button type="button" class="btn-sm btn-primary pt-0 pb-0 mod_mat_pro_bod"
                                                        id="<?= $item['id'] ?>">Selccionar</button>
                                                    <!-- <button type="button" class="btn-sm btn-danger eli_mat_bod" id="<?= $item['id'] ?>">Eliminar</button> -->
                                                </td>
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

                    <!-- LOG DE ENTRADA Y SALIDA DE MATERIALES DEL PROCESO -->
                    <div class="card card-dark card-outline">

                        <div class="card-header">

                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Registro Entrada Materiales</h5>

                        </div>

                        <div class="card-body w-100">
                            <!-- general form elements -->

                            <!-- <div class="card mb-0"> -->

                                <!-- <div class="p-2 mb-3 border-secondary" style="border:dotted; border-width:2px;"> -->
                                <!-- <div class="p-3"> -->
                                <div class="">

                                    <!-- <span style="font-size:18px;"> -->
                                        <!-- <b>Añadir Material</b> -->
                                        <!-- <h3 class="profile-username text-center pb-2">Entradas</h3> -->
                                    <!-- </span> -->

                                    <table id="tab_logs" class="table table-bordered table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th class="col-1">N°</th>
                                                <!-- <th class="col-1">ID</th> -->
                                                <th class="col-1">IdReg.</th>
                                                <th class="col-1">Item</th>
                                                <th class="col-4">Descripción</th>
                                                <th class="col-1">Stock</th>
                                                <th class="col-1">Acción</th>
                                                <th class="col-3">Fecha y Hora</th>
                                                <!-- <th class="col-2">*</th> -->
                                            </tr>
                                        </thead>

                                        <tbody>

                                        <?php $count = 1; foreach($pro['items_logs'] as $item) {?>
                                            <tr>
                                                <td><?= $count++; ?></td>
                                                <!-- <td><?= $item['id']; ?></td> -->
                                                <td><?= $item['id_bp']; ?></td>
                                                <td><?= $item['item_material']; ?></td>
                                                <td><?= $item['descripcion_material']; ?></td>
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

                </div>

                <!-- /.col-md-6 -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>