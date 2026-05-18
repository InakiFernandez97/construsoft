<?php $_SESSION['page'] = '/agenda'; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        Panel <small>Agenda</small>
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

                <div class="col-lg-5">
                    <div class="card card-dark card-outline">

                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Citas</h5>
                        </div>

                        <div class="card-body">
                            <!-- contenido de la vista -->

                                <!-- <div class="text-center">
                                    <b class="">Trabajador</b>
                                </div> -->

                                <!-- <h3 class="profile-username text-center">Nombre Usuario</h3> -->

                                <!-- <ul class="list-group list-group-item-action list-group-unbordered mb-3">

                                    <li class="list-group-item">
                                        <b>Fecha</b> <a class="float-right">dd-mm-aa</a>
                                    </li>
                                    
                                    <li class="list-group-item">
                                        <b>Hora</b> <a class="float-right">hh:mm</a>
                                    </li>

                                    <li class="list-group-item">
                                        <b>Correo</b> <a class="float-right">correo@mail.com</a>
                                    </li>

                                    <li class="list-group p-0">
                                        <a target="_blank"
                                            href="https://link_reunion.com/abc123" 
                                                class="list-group-item list-group-item-action 
                                                    border-0 rounded-0 p-0 pt-2 pb-3">
                                            <b>Link Reunión</b>
                                            <span class="float-right text-primary">
                                                link_reunion.com/abc123</span>
                                        </a>
                                    </ul>

                                </ul> -->

                                <!-- ---->
                                <table id="tab_sm" class="table table-bordered table-hover table-striped">

                                    <thead>

                                        <tr>
                                            <th>Fecha</th>
                                            <th>Hora</th>
                                            <th>Destinatario</th>
                                            <th>Link</th>
                                            <th>Motivo</th>
                                            <th class="tab_sm_btn_tooltip" 
                                                title="Eliminar Cita">*</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php foreach ($citasALL as $cita) { ?>

                                            <tr>
                                                <td><?= $cita['fecha_cita'] ?></td>
                                                <td><?= date("H:i", strtotime($cita['hora_cita'])) ?></td>
                                                <td><?= $cita['email_cita'] ?></td>
                                                <td>
                                                    <span class="badge badge-success" style="color:white;">
                                                        <a target="_blank" href="<?= $cita['link_cita'] ?>" 
                                                            class="text-white">Ir a la Cita</a>
                                                    </span>
                                                </td>
                                                <td><?= $cita['desc_cita'] ?></td>
                                                <!-- <td><i class="ion-ios-close text-danger"></i></td> -->
                                                <td>
                                                    <a title="Eliminar"
                                                        class="eli_cita tab_sm_btn_tooltip" 
                                                            id="<?= $cita['id_cita'] ?>">
                                                        <i class="ion-ios-close text-danger"></i>
                                                    </a>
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

                <div class="col-lg-7">
                    
                    <div class="card card-dark card-outline">

                        <div class="card-header">

                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Calendario</h5>

                        </div>

                        <div class="card-body w-100 pt-0">
                            <!-- general form elements -->

                            <div id="agenda" class="p-0"></div>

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