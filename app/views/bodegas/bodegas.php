<?php $_SESSION['page'] = '/bodegas'; ?>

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
                            
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Bodegas</h5><span id="#ErroresRegistro'"></span>

                        </div>
                        <div class="card-body">
                            <!-- contenido de la vista -->

                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre Bodega</th>
                                    <th>Empresa</th>
                                    <th>Nombre Proyecto</th>
                                    <th>Acción</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($bodegasALL as $bod) {?>
                                    <tr>
                                        <td><?= $bod['id']; ?></td>
                                        <td><?= $bod['nombre_bodega']; ?></td>
                                        <td><?= $bod['razon_social_empresa' ]; ?></td>
                                        <td><?= $bod['rut_empresa' ]; ?></td>
                                        <td>
                                            <button type="button" class="btn-sm btn-success ver_bodega" id="<?= $bod['id'] ?>">ENTRAR</button>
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