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
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Usuarios Sistema</h5><span id="#ErroresRegistro'"></span>

                        </div>
                        <div class="card-body">
                            <!-- contenido de la vista -->

                            <form name="formUsuarios" id="formUsuarios" role="form">
                                <div class="row" style="border:dotted ; border-color:#808080; padding:10px; border-width:2px; margin-bottom:20px;">
                                    <input type="hidden" id="tipo" name="tipo" value="registrar">
                                    <input type="hidden" id="userMod" name="userMod" value="">


                                    <div class="col-lg-2">

                                        <select class="form-control form-control-sm" id="privilegio" name="privilegio" required>
                                            <option value="0">Selecciona Privilegio</option>
                                            <option value="1">COMERCIAL</option>
                                            <option value="2">TECNICO</option>
                                            <option value="3">ADMINISTRATIVO</option>
                                            <option value="4">ADMIN</option>

                                        </select>
                                    </div>

                                    <div class="col-lg-2">

                                        <select class="form-control form-control-sm" id="lider" name="lider" required>
                                            <option value="0">Lider de Proyecto</option>
                                            <option value="1">SI</option>
                                            <option value="2">NO</option>

                                        </select>
                                    </div>
                                    <div class="col-lg-2">

                                        <select class="form-control form-control-sm" id="activo" name="activo" required>
                                            <option value="0">Activo</option>
                                            <option value="1">SI</option>
                                            <option value="2">NO</option>

                                        </select>
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="text" name="rut" id="rut" class="form-control form-control-sm" data-inputmask='"mask": "99999999-*"' data-mask placeholder="Rut :00000000-1" required />
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="text" name="nombre" id="nombre" class="form-control form-control-sm" placeholder="Nombre" value="" required/>
                                    </div>
                                    <div class="col-lg-2">
                                        <input type="text" name="apellido" id="apellido" class="form-control form-control-sm" placeholder="Apellido" value="" required/>
                                    </div>
                                    <div class="col-lg-2" style="margin-top: 10px;">
                                        <input type="email" name="correo" id="correo" class="form-control form-control-sm" placeholder="hola@hola.cl " value="" required/>
                                    </div>
                                    <div class="col-lg-2" style="margin-top: 10px;">
                                        <input type="text" name="telefono" id="telefono" class="form-control form-control-sm" placeholder="+56912345678" data-inputmask='"mask": "+56999999999"' data-mask  required/>
                                    </div>
                                    <div class="col-lg-2" style="margin-top: 10px;">
                                        <input type="text" name="direccion" id="direccion" class="form-control form-control-sm" placeholder="Av. ejemplo"  required/>
                                    </div>
                                    <div class="col-lg-2" style="margin-top: 10px;">
                                        <input type="text" name="profesion" id="profesion" class="form-control form-control-sm" placeholder="Profesion:Ingeniero"  required/>
                                    </div>
                                    <div class="col-lg-2" style="margin-top: 10px;">
                                        <input type="text" name="user" id="user" class="form-control form-control-sm" placeholder="Usuario sistema"  required/>
                                    </div>
                                    <div class="col-lg-2" style="margin-top: 10px;">
                                        <input type="text" name="password" id="password" class="form-control form-control-sm" placeholder="Password ingreso"  required/>
                                    </div>
                                    <div class="col-lg-12" style="margin-top:10px; text-align:right;">
                                        <button type="submit" id="nuevoUsuario" class="btn btn-dark btn-sm">Guardar Usuario</button>
                                        <button type="submit" id="modificaruser" class="btn btn-danger btn-sm">Modificar Usuario</button>
                                        <button type="button" id="limpiaruser" class="btn btn-warning btn-sm">Limpiar</button>
                                    </div>

                                    <div class="col-lg-12" id="ErroresRegistro" style="margin-top:10px;"> </div>
                                    <div class="col-lg-12 loader" style="margin-top:10px; text-align:center;"> <img src='/img/loader.gif' /></div>

                                </div>
                            </form>



                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Rut</th>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Correo</th>
                                    <th>Fono</th>
                                    <th>Privilegio</th>
                                    <th>direccion</th>
                                    <th>user</th>
                                    <th>profesion</th>
                                    <th>Lider  Proyecto</th>
                                    <th>Fecha Ingreso</th>
                                    <th>Estado</th>



                                    <th>*</th>

                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach($usuarios as $pro) {?>
                                    <tr>
                                        <td><?php echo $pro['Id']; ?></td>
                                        <td><?php echo $pro['rut']; ?></td>
                                        <td><?php echo $pro['nombre']; ?></td>

                                        <td><?php echo $pro['apellido']; ?></td>
                                        <td><?php echo $pro['correo']; ?></td>
                                        <td><?php echo $pro['fono']; ?></td>

                                        <td><?php  if($pro['privilegio'] == 1){echo "COMERCIAL";}else if($pro['privilegio'] == 2){echo "TECNICO";}else if($pro['privilegio'] == 3){echo "ADMINISTRATIVO";}else if($pro['privilegio'] == 4){echo "ADMINISTRADOR";} ?></td>
                                        <td><?php echo $pro['direccion']; ?></td>
                                        <td><?php echo $pro['user']; ?></td>
                                        <td><?php echo $pro['profesion']; ?></td>
                                        <td><?php  if($pro['liderProyecto'] == 1){echo "SI";}else if($pro['liderProyecto'] == 2){echo "NO";}else {echo "NO DEFINIDO";} ?></td>
                                        <td><?php echo $pro['fechaIngreso']; ?></td>
                                        <td><?php  if($pro['activo'] == 1){echo "ACTIVO";}else if($pro['activo'] == 2){echo "DESACTIVADO";}else {echo "SIN CATEGORIA";} ?></td>



                                        <td>


                                            <button type="button" class="btn-sm btn-success modusers" id="<?php echo $pro[ 'Id' ] ?>">Modificar</button>
                                            <button type="button" class="btn-sm btn-danger eliminar_user" id="<?php echo $pro[ 'Id' ] ?>">Eliminar</button>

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