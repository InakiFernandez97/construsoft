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
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Encuestas Fecha de Creacion: <?= date('Y-m-d') ?></h5><span id="#ErroresRegistro'"></span>
                        </div>
                        <div class="card-body">
                            <!-- contenido de la vista -->

                            <form name="formulario_contacto" id="formulario_contacto" role="form" enctype="multipart/formdata">
                                <div class="row" style="border:dotted ; border-color:#808080; padding:10px; border-width:2px; margin-bottom:20px;">

                                    <input type="hidden" name="accion" id="accion" class="form-control" value="crear" />
                                    <input type="hidden" name="idrespuesta" id="idrespuesta" class="form-control" value="" />

                                    <input type="hidden" name="idpregunta" id="idpregunta" class="form-control" value="" />
                                    <input type="hidden" name="usuario" class="form-control" value="<?= $_SESSION[ "IdUser" ] ?>" />

                                    <div class="col-lg-2">

                                        <select class="form-control form-control-sm" id="categoria" name="categoria" required>
                                            <option value="0">Selecciona Categoria</option>
                                            <option value="1">MECANICOS</option>
                                            <option value="2">ELECTROMECANICOS</option>
                                        </select>
                                    </div>


                                    <div class="col-lg-6">
                                        <input type="text" name="nombre" id="nombre" class="form-control form-control-sm" placeholder="Escribe tu pregunta" required/>
                                    </div>
                                    <div class="col-lg-2">

                                        <select class="form-control form-control-sm" id="requerida" name="requerida" required>
                                            <option value="2">Pregunta Requerida</option>
                                            <option value="1">SI</option>
                                            <option value="0">NO</option>
                                        </select>

                                    </div>
                                    <div class="col-lg-2">

                                        <input type="file" class="form-control-sm" name="archivo" id="archivo" placeholder="imagen" />
                                    </div>
                                    <div class="col-lg-12"  style="margin-top:10px;">
                                        <input type="text" name="descripcion" id="descripcion" class="form-control form-control-sm" placeholder="Escribe una descripcion de la pregunta" required/>
                                    </div>

                                    <div class="col-lg-6" style="margin-top:10px;"><input type="text" name="res1" id="res1" class="form-control form-control-sm" placeholder="Escribe tu opcion 1 " value="" required/></div>
                                    <div class="col-lg-6" style="margin-top:10px;"><input type="text" name="res2" id="res2" class="form-control form-control-sm" placeholder="Escribe tu opcion 2" required/></div>
                                    <div class="col-lg-6" style="margin-top:10px;"><input type="text" name="res3" id="res3" class="form-control form-control-sm" placeholder="Escribe tu opcion 3 " required/></div>
                                    <div class="col-lg-6" style="margin-top:10px;"><input type="text" name="res4" id="res4" class="form-control form-control-sm" placeholder="Escribe tu opcion 4 "required/></div>
                                    <div class="col-lg-12" style="margin-top:10px;">
                                        <select class="form-control form-control-sm" id="correcta" name="correcta" required>
                                            <option value="2">Respuesta Correcta</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                        </select>
                                    </div>


                                    <div class="col-lg-12" id="ErroresRegistro" style="margin-top:10px;"> </div>
                                    <div class="col-lg-12 loader" style="margin-top:10px; text-align:center;"> <img src='/img/loader.gif' /></div>




                                    <div class="col-lg-12" style="margin-top:10px; text-align:right;">
                                        <button type="submit" id="guardo" class="btn btn-dark btn-sm">Guardar Pregunta</button>
                                        <button type="button" id="limpiar" class="btn btn-warning btn-sm">Limpiar</button>
                                    </div>

                                </div>
                            </form>



                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>ID</th>

                                    <th>Pregunta</th>
                                    <th>Obligatorio</th>
                                    <th>Respuesta 1</th>
                                    <th>Respuesta 2</th>
                                    <th>Respuesta 3</th>
                                    <th>Respuesta4</th>
                                    <th>Correcta</th>
                                    <th>Dirigida a:</th>
                                    <th>*</th>

                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach($preguntasAll as $pro) {?>
                                    <tr>
                                        <td><?php echo $pro['id']; ?></td>
                                        <td><?php echo $pro['pregunta']; ?></td>
                                        <td><?php  if($pro['obligatoria'] == 1){echo '<span class="badge badge-success" > SI </span>';}else{echo '<span class="badge badge-danger" > NO </span>';} ?></td>
                                        <td><button type="button" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="<?php echo $pro[ 'respuesta1' ]; ?>">Respuesta 1</button>
                                        </td>
                                        <td><button type="button" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="<?php echo $pro[ 'respuesta2' ]; ?>">
                                                Respuesta 2
                                            </button>
                                        </td>
                                        <td><button type="button" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="<?php echo $pro[ 'respuesta3' ]; ?>">
                                                Respuesta 3
                                            </button>
                                        </td>
                                        <td><button type="button" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="<?php echo $pro[ 'respuesta4' ]; ?>">
                                                Respuesta 4
                                            </button>
                                        </td>
                                        <td>
                                            <?php echo $pro[ 'correcta' ]; ?>

                                        </td>
                                        <td>
                                            <?php if($pro[ 'id_categoria' ] == 1){echo 'MECANICO';}else if($pro[ 'id_categoria' ] == 2){echo 'ELECTROMECANICO';}?>

                                        </td>
                                        <td>
                                            <button type="button" class="btn-sm btn-warning modificar" id="<?php echo $pro[ 'id' ] ?>">Modificar</button>

                                            <!-- <button type="button" class="btn-sm btn-danger eliminar" id="<?php echo $pro[ 'id' ] ?>">Eliminar</button>-->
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