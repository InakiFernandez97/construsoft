<?php $_SESSION['page'] = '/bodega'; ?>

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

                            <div class="row">

                                <h5 class="card-title col-1 m-0" style="color:black; font-weight: bold;">Bodega</h5><span id="#ErroresRegistro'"></span>

                                <div class="list-group col-1 text-center" id="list-tab" role="tablist">

                                    <button class="list-group-item list-group-item-action p-0 active" id="btn_add_stock" 
                                        data-toggle="list" href="#list-home" role="tab" aria-controls="home">Cargar Stock</button>

                                    <button class="list-group-item list-group-item-action p-0" id="btn_add_mat" 
                                        data-toggle="list" href="#list-profile" role="tab" aria-controls="profile">Añadir Material</button>
                                        
                                </div>

                                <div class="col-1"></div>

                                <div id="" class="col-3 border border-info rounded text-center row" role="alert" 
                                    style="background-color: rgb(24,164,188, 0.1);">
                                    <!-- <ion-icon class="information-circle-outline"></ion-icon> -->
                                    <i class="ion-ios-information p-2"></i>
                                    <span class="col-1"></span>
                                    <div id="des_bod_action" class="p-2"></div>
                                </div>

                            </div>

                        </div>

                        <div class="card-body">
                            <!-- contenido de la vista -->

                            <div class="tab-content" id="nav-tabContent">

                                <div class="tab-pane fade show active" id="list-home" role="tabpanel" aria-labelledby="btn_add_stock">

                                    <!-- Cargar Stock -->
                                    <form name="form_add_stock" id="form_add_stock" role="form" class="p-2" method="POST">
                                        <div class="row pt-2 pb-2" style="border:dotted ; border-color:#808080; border-width:2px;">

                                            <input type="hidden" id="accion" name="accion" value="">
                                            <input type="hidden" id="id_proy" name="id_proy" value="<?= $bodega['id_proy']; ?>">
                                            <input type="hidden" id="id_bod" name="id_bod" value="<?= $id_bod; ?>">
                                            <input type="hidden" id="id_bd" name="id_bd" value="">
                                            <input type="hidden" id="id_item" name="id_item" value="">

                                            <div class="col-lg-1"></div>

                                            <div class="col-lg-2 p-1">
                                                <label>Ítem Material:</label>
                                                <input type="text" name="item" id="item" 
                                                    class="form-control form-control-sm border-0" 
                                                        placeholder="Ítem Material" 
                                                            value="" readonly/>
                                            </div>

                                            <div class="col-lg-4 p-1"> 
                                                <label>Descripción Material:</label>
                                                <input type="text" name="des" id="des" 
                                                    class="form-control form-control-sm border-0" 
                                                        placeholder="Descripción Material" 
                                                            value="" readonly/>
                                            </div>

                                            <div class="col-lg-2 p-1">
                                                <label>Unidad Material:</label>
                                                <input type="text" name="uni" id="uni" 
                                                    class="form-control form-control-sm border-0" 
                                                        placeholder="Unidad Material" 
                                                            value="" readonly/>
                                            </div>

                                            <div class="col-lg-1 p-0 pt-1 pb-1 ">
                                                <label>Stock Material:</label>
                                                <input type="number" name="stock" id="stock" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Stock Material" 
                                                            value="1" min="1" step="1" required/>
                                                <div>
                                                    <ul id="list_stock" 
                                                        class="list-group position-absolute 
                                                            bg-white w-100 rounded-0 d-none">
                                                        <li class="list-group-item">5</li>
                                                        <li class="list-group-item">10</li>
                                                        <li class="list-group-item">15</li>
                                                        <li class="list-group-item">20</li>
                                                        <li class="list-group-item">50</li>
                                                        <li class="list-group-item">100</li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="col-lg-1 p-1 text-right">
                                                <label class="invisible">space btn</label>
                                                <button type="submit" id="upd_mat_bod" class="btn btn-dark btn-sm">Cargar</button>
                                            </div>

                                            <div class="col-lg-1"></div>

                                            <!-- <div class="col-lg-12" id="ErroresRegistro" style="margin-top:10px;"> </div>
                                            <div class="col-lg-12 loader" style="margin-top:10px; text-align:center;"> <img src='/img/loader.gif' /></div> -->

                                        </div>
                                    </form>

                                </div>

                                <div class="tab-pane fade" id="list-profile" role="tabpanel" aria-labelledby="btn_add_mat">
                                    
                                    <!-- Añadir Material -->
                                    <form name="form_add_mat" id="form_add_mat" role="form" class="p-2">
                                        <div class="row pt-2" style="border:dotted ; border-color:#808080; border-width:2px;">

                                            <input type="hidden" id="tipo" name="tipo" value="add_mat_bod">
                                            <!-- <input type="hidden" id="tipo" name="tipo" value="registrar"> -->
                                            <input type="hidden" id="id_proy" name="id_proy" value="<?= $bodega['id_proy']; ?>">
                                            <input type="hidden" id="id_bod" name="id_bod" value="<?= $id_bod; ?>">
                                            <input type="hidden" id="idMaterial" name="idMaterial" value="">

                                            <div class="col-lg-1"></div>

                                            <div class="col-lg-2 p-1">
                                                <label>Ítem Material:</label>
                                                <input type="hidden" name="search_item" id="search_item">
                                                <input type="text" name="buscar_item_mat" id="buscar_item_mat"
                                                    class="form-control form-control-sm"
                                                        placeholder="Ingresar Ítem" value="" required/>
                                                <ul id="list_item" class="list-group bg-white"></ul>
                                            </div>

                                            <div class="col-lg-4 p-1">
                                                <label>Descripción Material:</label>
                                                <input type="text" name="descripcion" id="descripcion" 
                                                    class="form-control form-control-sm border-0" 
                                                        placeholder="Descripción Material" 
                                                            value="" readonly/>
                                            </div>

                                            <div class="col-lg-2 p-1">
                                                <label>Unidad Material:</label>
                                                <input type="text" name="medida" id="medida" 
                                                    class="form-control form-control-sm border-0" 
                                                        placeholder="Unidad Material" 
                                                            value="" readonly/>
                                            </div>

                                            <div class="col-lg-2 p-1 text-right">
                                                <label class="invisible">space btn space btn space</label>
                                                <button type="submit" id="add_mat_bod" class="btn btn-dark btn-sm">Añadir</button>
                                                <button type="button" id="limpiarmaterial" class="btn btn-warning btn-sm">Limpiar</button>
                                            </div>

                                            <div class="col-lg-1"></div>

                                            <div class="col-lg-12" id="ErroresRegistro" style="margin-top:10px;"> </div>
                                            <div class="col-lg-12 loader" style="margin-top:10px; text-align:center;"> <img src='/img/loader.gif' /></div>

                                        </div>
                                    </form>

                                </div>

                            </div>

                            <table id="example1" class="table table-bordered table-striped">

                                <thead>
                                    <tr>
                                        <th class="col-1">N°</th>
                                        <!-- <th class="col-1">ID</th> -->
                                        <th class="col-2">Item</th>
                                        <th class="col-4">Descripción</th>
                                        <th class="col-2">Unidad</th>
                                        <th class="col-1">Stock</th>
                                        <th class="col-2">Acción</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php $count = 1; foreach($bodega['items'] as $bod) {?>
                                    <tr>
                                        <td><?= $count++; ?></td>
                                        <!-- <td><?= $bod['id']; ?></td> -->
                                        <td><?= $bod['item_material']; ?></td>
                                        <td><?= $bod['descripcion_material']; ?></td>
                                        <td><?= $bod['unidad_material']; ?></td>
                                        <td><?= $bod['stock']; ?></td>
                                        <td class="td_btn_sel_mat">
                                            <button type="button" class="btn-sm btn-primary pt-0 pb-0 mod_mat_bod"
                                                id="<?= $bod['id'] ?>">Seleccionar</button>
                                            <!-- <button type="button" class="btn-sm btn-danger eli_mat_bod" id="<?= $bod['id'] ?>">Eliminar</button> -->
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