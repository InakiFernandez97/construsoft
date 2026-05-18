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

                <!-- /.col-md-6 -->

                <div class="col-lg-6">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">General</h5>
                        </div>
                        <div class="card-body">
                            <!-- contenido de la vista -->
                            <div class="form-group">
                                <label for="inputName">Nombre Proyecto</label>
                                <input type="text" id="inputName" class="form-control">
                              </div>
                              <div class="form-group">
                                <label for="inputDescription">Descripci�n Proyecto</label>
                                <textarea id="inputDescription" class="form-control" rows="4"></textarea>
                              </div>
                              <div class="form-group">
                                <label for="inputStatus">Status</label>
                                <select id="inputStatus" class="form-control custom-select">
                                  <option selected disabled>Selecciona</option>
                                  <option>Preparacion</option>
                                  <option>En Proceso</option>
                                  <option>Terminado</option>
                                </select>
                              </div>
                              <div class="form-group">
                                <label for="inputClientCompany">Cliente</label>
                                <select id="inputStatus" class="form-control custom-select">
                                  <option selected disabled>Selecciona</option>
                                  <option>San Isidro</option>
                                  <option>Maipo</option>
                                  <option>Otras</option>
                                </select>
                              </div>
                              <div class="form-group">
                                <label for="inputProjectLeader">Lider Proyecto</label>
                                  <select id="inputStatus" class="form-control custom-select">
                                  <option selected disabled>Selecciona</option>
                                  <option>Jorge</option>
                                  <option>Ernesto</option>
                                  <option>Carolina</option>
                                </select>
                              </div>




                            <!--fin de contenido de la vista-->
                        </div>
                    </div>
                </div>



                <div class="col-lg-6">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:orangered; font-weight: bold;">Estimados</h5>
                        </div>
                        <div class="card-body">
                            <!-- contenido de la vista -->
                            <div class="form-group">
                                <label for="inputEstimatedBudget">Fecha Inicio</label>
                                <input type="number" id="inputEstimatedBudget" class="form-control" />
                            </div>

                            <div class="form-group">
                                <label for="inputSpentBudget">Fecha Termino</label>
                                <input type="number" id="inputSpentBudget" class="form-control" />
                            </div>

                            <div class="form-group">
                                <label for="inputEstimatedDuration">Fecha Estiamda</label>
                                <input type="number" id="inputEstimatedDuration" class="form-control" />
                            </div>




                            <!--fin de contenido de la vista-->
                        </div>
                    </div>
                </div>




            </div>
        </div>
    </div>



</div>
