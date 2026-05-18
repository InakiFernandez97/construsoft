<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        Panel <small>Principal</small>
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

        <div class="col-lg-4">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Datos Clientes</h5>
                        </div>
          <div class="card-body">
                            <!-- general form elements -->
            <div class="card card-primary">
                                <!-- -->
              <div class="card-body box-profile">
 
                <h3 class="profile-username text-center"><?php echo $dataCliente[ 'nombrec' ];?></h3>
                <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item">
                    <b>Rut</b> <a class="float-right"><?php echo $dataCliente[ 'rut' ];?></a>
                  </li>
                    <li class="list-group-item">
                        <b>Cargo</b> <a class="float-right"><?php echo $dataCliente[ 'cargo' ];?></a>
                    </li>
                  <li class="list-group-item">
                    <b>Sexo</b> <a class="float-right"><?php echo $dataCliente[ 'sucursal' ];?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Email:</b> <a class="float-right"><?php echo $dataCliente[ 'correo' ];?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Fono</b> <a class="float-right"><?php echo $dataCliente[ 'telefono' ];?></a>
                  </li>
                  <li class="list-group-item">
                    <b>F Ingreso</b> <a class="float-right"><?php echo $dataCliente[ 'fecha_ingreso' ];?></a>
                  </li>
                </ul>
                  <div class="row"> 
                <div class="col-lg-12"> 
                    
                 <form name="EncClienteNueva" id="EncClienteNueva" role="form">
                      <input type="hidden" id="id_cliente" name="id_cliente" value="<?php echo $dataCliente['id_cliente'];?>">
                         <input type="hidden" id="accion" name="accion" value="nuevaEncuesta">
                     <div class="col-lg-12">
                                  <div class="form-group">
                                      <label for="exampleInputEmail1"> Asignar Encuesta </label>
                                            <div class="input-group date" id="reservationdate" data-target-input="nearest">
                                                <input type="text" class="form-control-sm datetimepicker-input" data-target="#reservationdate" name="fecha" required />
                                                <div class="input-group-append" data-target="#reservationdate" data-toggle="datetimepicker">
                                                    <div class="input-group-text">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                    </div>
                    <div class="col-lg-12"> 
                        <div class="form-group">
                                <label for="exampleInputEmail1"> Asignar Encuesta </label>
                                <select class="custom-select rounded-0" id="encuesta" name="encuesta">

                                 <?php foreach($encuestas as $en) {?>
                                                  <option value="<?= $en['id_encuesta']?>"><?= $en[ 'nombre' ] ?></option>
                                       <?php }?>
     
                                </select>
                         </div>

                        <div class="form-group">
                            <label for="exampleInputEmail1"> Dirigida a:</label>
                        <select class="form-control form-control-sm" id="tipo" name="tipo" required>
                            <option value="0">Selecciona Categoria</option>
                            <option value="1">MECANICOS</option>
                            <option value="2">ELECTROMECANICOS</option>
                        </select>
                    </div>



                    
                    </div>
              <div class="col-lg-12" style="margin-top:10px; text-align:right;">
                                           <button type="submit" id="nuevoCliente" class="btn btn-dark btn-sm">Asignar Encuesta</button>
                                           <button type="button" id="limpiar" class="btn btn-warning btn-sm">Limpiar</button>
                                    </div>

                                    
                                          <div class="col-lg-12" id="ErroresRegistro" style="margin-top:10px;"> </div>
                                          <div class="col-lg-12 loader" style="margin-top:10px; text-align:center;"> <img src='/img/loader.gif' /></div>
                    </form>
                    </div>
                </div>

       
              </div>

                                <!-- -->

                            </div>
                            <!-- /.card -->
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Encuestas</h5>
                        </div>
                        <div class="card-body">
                            <!-- general form elements -->
                            <div class="card card-primary">

                                <!-- ---->

                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                       <th>ID Proceso</th>
                       <th>Nombre Encuesta</th>
                       <th>Fecha</th>
                       <th>Malas</th>
                       <th>Buenas</th>
                       <th>Puntaje</th>
                      <th>*</th>
                      
                  
                  
                  </tr>
                  </thead>
                  <tbody>
                  <?php foreach($procesos as $p) {?>
                  <tr>
                    <td><?php echo $p[ 'id_proceso' ]; ?></td>
                      <td><?php echo $p[ 'nombre' ]; ?></td>
                      <td><?php echo $p[ 'fechaEncuesta' ]; ?></td>
                      <td><?php echo $p[ 'puntajeMalas' ]; ?></td>
                      <td><?php echo $p[ 'puntajeBuenas' ]; ?></td>
                      <td><?php echo $p[ 'puntajeTotal' ]; ?></td>
                      <td>  <button type="button" id="<?php echo $p[ 'id_proceso' ]; ?>" class="btn btn-warning btn-sm">Ver Encuesta</button></td>

                 
        
                  </tr>
                  <?php } ?>
                 
                 
               
                 
                  
                  </tbody>
                
                </table>
                                <!-- -->

                            </div>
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