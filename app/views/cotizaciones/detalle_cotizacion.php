<?php $_SESSION['page'] = '/detalle_cotizacion'; ?>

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
                        <li class="breadcrumb-item">
                            <a href="/cotizaciones">Cotizaciones</a>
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

                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Detalle Cotización</h5>

                            <!-- <span class="badge badge-dark ml-3" style="color:white;"> -->
                                <!-- <button id="<?= $id_coti ?>" class="btn-sm btn-dark ml-3 pt-0 pb-0 btn_pdf_fact">
                                    Factura PDF
                                </button> -->
                            <!-- </span> -->

                            <button id="<?= $id_coti ?>" class="btn-sm btn-dark ml-3 pt-0 pb-0 btn_pdf_fact">
                                Ver Factura
                            </button>

                        </div>

                        <span id="ErroresRegistro"></span>

                        <div class="card-body">
                            <!-- contenido de la vista -->

                                <!-- <div class="row" style="border:dotted ; border-color:#808080; padding:10px; border-width:2px; margin-bottom:20px;"> -->
                                <!-- <div class="p-3 mb-3 border-secondary" style="border:dotted 2px"> -->

                                    <form id="form_cli_coti" class="mb-3 p-3 shadow" action="" method="POST">

                                        <!-- <input type="hidden" name="accion" id="accion" value="add_item" /> -->
                                        <input type="hidden" name="id_coti" id="id_coti" value="<?= $id_coti; ?>" />
                                        <!-- <input type="hidden" name="id_item" id="id_item" value="" /> -->
                                        <!-- <input type="hidden" name="id_usr" id="id_usr" value="<?= isset($_SESSION["IdUser"]) ?>" /> -->

                                        <div class="row m-0">

                                            <div class="col-md-3 mb-2">
                                                <label for="name">Nombre Cliente:</label>
                                                <input type="text" name="name" id="name" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Nombre Cliente" value="<?= $cli['name'] ?>" required/>
                                            </div>

                                            <div class="col-md-3 mb-2">
                                                <label for="surname">Apellido Cliente:</label>
                                                <input type="text" name="surname" id="surname" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Apellido Cliente" value="<?= $cli['surname'] ?>" required/>
                                            </div>

                                            <div class="col-md-2 mb-2">
                                                <label for="phone">Teléfono Cliente:</label>
                                                <input type="number" name="phone" id="phone" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Teléfono Cliente" value="<?= $cli['phone'] ?>" required/>
                                            </div>

                                            <div class="col-md-3 mb-2">
                                                <label for="email">Correo Cliente:</label>
                                                <input type="email" name="email" id="email" 
                                                    class="form-control form-control-sm " 
                                                        placeholder="Correo Cliente" value="<?= $cli['email'] ?>" required/>
                                            </div>

                                            <div class="col-md-1 mb-2 p-0 text-center">
                                                <!-- <span id="charge"></span> -->
                                                <label class="invisible">Datos Cliente:</label>
                                                <button type="submit" id="" 
                                                    class="btn-sm btn-primary pt-0 pb-0 m-0 btn_save_cli_coti">Guardar Cliente</button>
                                                <!-- <button type="button" id="lim_form_coti" 
                                                    class="btn btn-warning btn-sm">Limpiar</button> -->
                                            </div>

                                        </div>

                                    </form>

                                    <form id="form_coti" class="mb-3 p-3 shadow" action="" method="POST">

                                        <input type="hidden" name="accion" id="accion" value="add_item" />
                                        <input type="hidden" name="id_coti" id="id_coti" value="<?= $id_coti; ?>" />
                                        <input type="hidden" name="id_item" id="id_item" value="" />
                                        <input type="hidden" name="id_usr" id="id_usr" value="<?= isset($_SESSION["IdUser"]) ?>" />

                                        <div class="row m-0">

                                            <!-- <div class="col-md-1 mb-2 p-0">
                                                <input type="number" name="id_item" id="id_item" 
                                                        class="form-control form-control-sm rounded-0 border-0" 
                                                            placeholder="ID Material" value="" readonly required/>
                                            </div> -->

                                            <!-- <div class="col-md-2 mb-2 p-0">
                                                <input type="text" name="item_mat" id="item_mat" 
                                                        class="form-control form-control-sm rounded-0 tab_coti_btn_tooltip" 
                                                            placeholder="Item Material" value="" required
                                                                title="Ingresa el Ítem del Material"/>
                                            </div> -->

                                            <div class="col-md-2 form-group mb-2 p-0">
                                                <label for="item_mat">Buscar Ítem Material:</label>
                                                <input type="hidden" name="search_item" id="search_item">
                                                <input type="text" name="item_mat" id="item_mat"
                                                    class="form-control form-control-sm rounded-0"
                                                        placeholder="Ingresar Ítem" value="" required/>
                                                <ul id="list_item" class="list-group position-absolute bg-white"></ul>
                                            </div>

                                            <div class="col-md-4 mb-2 p-0">
                                                <label for="des">Descripción Material:</label>
                                                <input type="text" name="des" id="des" 
                                                    class="form-control form-control-sm rounded-0 border-0" 
                                                        placeholder="Descripción Material" value="" disabled/>
                                            </div>

                                            <div class="col-md-2 mb-2 p-0">
                                                <label for="uni">Unidad Material:</label>
                                                <input type="text" name="uni" id="uni" 
                                                    class="form-control form-control-sm rounded-0 border-0 " 
                                                        placeholder="Unidad Material" value="" disabled/>
                                            </div>

                                            <div class="col-md-1 mb-2 p-0">
                                                <label for="pre">Precio:</label>
                                                <input type="number" name="pre" id="pre" min="0" max="10000000" value="10000" step="1000" 
                                                        class="form-control form-control-sm rounded-0 " 
                                                            placeholder="Ingresar Precio" value="" required/>
                                            </div>

                                            <div class="col-md-1 mb-2 p-0">
                                                <label for="can">Cantidad:</label>
                                                <input type="number" name="can" id="can" min="1" max="10000" value="1" step="1" 
                                                        class="form-control form-control-sm rounded-0 " 
                                                            placeholder="Ingresar Cant." value="" required/>
                                            </div>

                                            <div class="col-md-1 mb-2 p-0 text-center">
                                                <!-- <span id="charge"></span> -->
                                                <label class="invisible">space btn</label>
                                                <button type="button" id="<?= isset($_SESSION["IdUser"]) ?>" 
                                                    class="btn-sm btn-success pt-0 pb-0 add_item_coti">Añadir Material</button>
                                                <!-- <button type="button" id="lim_form_coti" 
                                                    class="btn btn-warning btn-sm">Limpiar</button> -->
                                            </div>

                                        </div>

                                    </form>

                                <!-- </div> -->

            <!-- <div class="tabla_coti"> -->

                <table id="tab_coti" class="table table-hover">

                    <thead class="">
                        <tr>
                            <!-- <th class="">ID</th> -->
                            <!-- <th class="col-1">ID Item</th> -->
                            <th class="col-2">Ítem</th>
                            <th class="col-4">Descripción</th>
                            <th class="col-2">Unidad</th>
                            <th class="col-1">Precio c/u</th>
                            <th class="col-1">Cantidad</th>
                            <th class="col-1">Suma</th>
                            <th class="">Acción</th>
                        </tr>
                    </thead>

                    <tbody class="">
                        <?php foreach($det_coti as $det) { ?>
                            <tr>
                                <!-- <td><?= $det['id']; ?></td> -->
                                <!-- <td class="col-lg-1"><?= $det['id_item'] ?></td> -->
                                <td class="col-lg-2"><?= $det['item_material'] ?></td>
                                <td class="col-lg-4"><?= $det['descripcion_material'] ?></td>
                                <td class="col-lg-2"><?= $det['unidad_material'] ?></td>
                                <td class="col-lg-1">$ <?= $det['precio']; ?></td>
                                <td class="col-lg-1"><?= $det['cantidad']; ?></td>
                                <td class="col-lg-1">$ <?= $det['precio'] * $det['cantidad']; ?></td>
                                <!-- Botones de Acción -->
                                <td class="">
                                    <div class="">
                                        <!-- <button type="button" class="btn-sm btn-warning m-1 mod_emp"
                                            id="<?= $det[ 'id' ] ?>">Modificar</button> -->
                                        <!-- <button type="button" class="btn-sm btn-danger m-1 eli_emp" 
                                            id="<?= $det[ 'id' ] ?>">Eliminar</button> -->
                                        <button type="button" class="btn-sm btn-danger pt-0 pb-0 eli_item_coti" 
                                                id="<?= $det['id'] ?>">
                                                Quitar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>

                    <tfoot class="">
                        <tr>
                            <td class="border-bottom bg-light"><b>SUBTOTAL</b></td>
                            <td class="border-bottom">$ <?= $subtotal; ?></td>
                            <td class="border-bottom bg-light"><b>IVA (19%)</b></td>
                            <td class="border-bottom">$ <?= $iva; ?></td>
                            <td class="border-bottom bg-light"><b>TOTAL</b></td>
                            <td class="border-bottom">$ <?= $total; ?></td>
                            <td class="" colspan=""></td>
                        </tr>
                    </tfoot>

                </table>

                <style>
                    /* Aplicar estilo de hover personalizado al tfoot */
                    .table-hover tfoot tr:hover {
                        /*background-color: #f8f9fa;*/ /* Igual a 'bg-light' Cambiar el color de fondo */
                        font-weight: bold; /* Hacer que el texto sea negrita */
                        /* color: #212529; */ /* Color oscuro similar al negro */
                        background-color: rgba(0,0,0,.075); /* Igual a 'table-hover' */
                    }
                </style>

                <div class="col-md-12 row">
                    <div id="tab_coti_btns" class="col-8"></div>
                    <div class="col-4 text-right">
                        <!-- <button id="<?= $id_coti ?>" class="btn-sm btn-dark btn_pdf_fact">
                            Factura PDF
                        </button> -->
                    </div>
                </div>


            <!-- </div> -->

                            <!--fin de contenido de la vista-->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>