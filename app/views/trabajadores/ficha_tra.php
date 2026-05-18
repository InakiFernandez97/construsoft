<?php $_SESSION['page'] = '/ficha_tra' ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        Panel <small>Ficha Trabajador</small>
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
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Datos Trabajador</h5>
                        </div>

                        <div class="card-body">
                            <!-- general form elements -->
                            <div class="card card-primary">
                                <!-- -->
                                <div class="card-body box-profile">

                                    <!-- <div class="text-center">
                                        <b class="">Trabajador</b>
                                    </div> -->
 
                                    <h3 class="profile-username text-center"><?= $info_tra[ 'nombre' ];?></h3>

                                    <ul class="list-group list-group-unbordered mb-3">

                                        <li class="list-group-item">
                                            <b>Rut</b> <a class="float-right"><?= $info_tra[ 'rut' ];?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Nombre</b> <a class="float-right"><?= $info_tra[ 'nombre' ];?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Apellido</b> <a class="float-right"><?= $info_tra[ 'apellido' ];?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Edad</b> <a class="float-right"><?= $info_tra[ 'edad' ];?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Domicilio</b> <a class="float-right"><?= $info_tra[ 'domicilio' ];?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Nacionalidad</b> <a class="float-right"><?= $info_tra[ 'nacionalidad' ];?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Profesión</b> <a class="float-right"><?= $info_tra[ 'profesion' ];?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Experiencia</b> <a class="float-right"><?= $info_tra[ 'experiencia' ];?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Tipo Contrato</b> <a class="float-right"><?= $info_tra[ 'tipo_contrato' ];?></a>
                                        </li>

                                    </ul>
       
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
    
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Documentos Trabajador</h5>
    
                        </div>
    
                        <div class="card-body w-100">
                            <!-- general form elements -->
    
                            <div class="p-2 mb-3 border-secondary" style="border:dotted 2px">
    
                                <form name="form_tra_docs" id="form_tra_docs" role="form" enctype="multipart/formdata">
                                    
                                    <input type="hidden" name="accion" value="new_doc" />
                                    <input type="hidden" name="usuario" id="usuario" value="<?= $_SESSION[ "IdUser" ] ?>" />
                                    <input type="hidden" name="id_tra" id="id_tra" value="<?= $info_tra[ 'id' ] ?>" />
    
                                        <div class="ms-2 mb-3">
                                            <span class="" style="font-size:18px;">
                                                <h3 class="profile-username">Carga de Documentos</h3>
                                            </span>
                                        </div>
    
                                        <div class="row">
    
                                            <div class="col-lg-4 mb-2">
                                                <label for="det" class="w-100">Detalle:</label>
                                                <input type="text" name="det" id="det" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Detalle" required />
                                            </div>
    
                                            <div class="col-lg-4 mb-2">
                                                <label for="obs" class="w-100">Observación:</label>
                                                <input type="text" name="obs" id="obs" 
                                                    class="form-control form-control-sm" 
                                                        placeholder="Ingresar Observación" required/>
                                            </div>
    
                                            <div class="col-lg-4 mb-3">
                                                <label for="doc" class="w-100">Documento:</label>
                                                <input type="file" class="btn-sm border p-0 w-100" 
                                                    name="doc" id="doc" 
                                                        accept=".pdf, .doc, .docx, .txt"
                                                            placeholder="Subir Archivo PDF" required/>
                                            </div>
    
                                        </div>
    
                                        <div class="text-right">
                                            <button type="submit" class="btn btn-sm btn-dark">Subir PDF</button>
                                        </div>
    
                                        <!-- <div class="col-lg-12" id="ErroresRegistro" style="margin-top:10px;"></div>
                                            <div class="col-lg-12 loader" style="margin-top:10px; text-align:center;">
                                            <img src='/img/loader.gif' />
                                        </div> -->
    
                                </form>
    
                            </div>
    
                                <!-- ---->
                                <table id="example1" class="table table-bordered table-hover table-striped">
                                <thead>
                                <tr>
                                    <th>Detalle</th>
                                    <th>Observación</th>
                                    <th>Documento</th>
                                    
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach($tra_docs as $t_d) {?>
                                <tr>
                                    <td><?= $t_d['item_detalle']; ?></td>
                                    <td><?= $t_d['item_obs' ]; ?></td>
                                    <td>
                                        <span class="badge badge-success" style="color:white;">
                                            <a target="_blank" href="<?= 'http://'.$_SERVER['HTTP_HOST'].'/docs/trabajadores/'.$t_d[ 'item_documento' ] ?>" 
                                                class="text-white">Ver Documento</a>
                                        </span>
                                    </td>
                                </tr>
                                <?php } ?>

                                </tbody>

                                </table>
                                <!-- -->
    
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