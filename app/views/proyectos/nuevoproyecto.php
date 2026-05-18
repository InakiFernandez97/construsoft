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

                <!-- -->
                
                <div class="col-lg-12">
                    <div class="card card-dark card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0" style="color:black; font-weight: bold;">Encuestas Fecha de Creacion: <?= date('Y-m-d') ?></h5>
                        </div>
                        <div class="card-body">
                            <!-- contenido de la vista -->
                       
                                <form name="nuevoProyecto" id="nuevoProyecto" role="form">
                                    <div class="row" style="border:dotted ; border-color:#808080; padding:10px; border-width:2px; margin-bottom:20px;">

                                        <input type="hidden" name="accion" id="accion" class="form-control" value="crear" />
                                         <input type="hidden" name="idProyecto" id="idProyecto" class="form-control" value="" />

                                         <div class="col-lg-3">
                                            <div class="form-group">
                                                  <label for="nombreProyecto">Nombre del Proyecto:</label>
                                                  <input type="text" class="form-control form-control-sm" id="proyecto" name="proyecto" required>
                                             </div>
                                        </div>

                                         <div class="col-lg-3">
                                            <div class="form-group">
                                              <label for="ubicacion">Ubicación:</label>
                                              <input type="text" class="form-control form-control-sm" id="ubicacion" name="ubicacion" required>
                                         </div>
                                        </div>

                                         <div class="col-lg-3">
                                            <div class="form-group">
                                              <label for="presupuesto">Presupuesto:</label>
                                              <input type="number" class="form-control form-control-sm" id="presupuesto" name="presupuesto" required>
                                             </div>
                                        </div>
                                           <div class="col-lg-3">
                                            <div class="form-group">
                                          
                                               <label for="status">Status:</label>
                                                <select id="status" name="status" class="form-control form-control-sm">
                                                    <?php foreach($estados as $e){ ?>
                     
                                                          
                                                <option value="<?= $e['id_estado']?>"><?= $e[ 'nombre_estado' ] ?></option>
                                              <?php }?>
                                                </select>
                                            
                                             </div>
                                        </div>

                                        <!---->
                                     
                                            <!---->
                                           <div class="col-lg-3">
                                             <div class="form-group">
                                               <label for="clientes">Cliente:</label>
                                                <select id="cliente" name="cliente" class="form-control  form-control-sm">
                                                     <?php foreach($empresas as $em){ ?>
                     
                                                          
                                                <option value="<?= $em['id_empresa']?>"><?= $em[ 'razon_social_empresa' ] ?></option>
                                              <?php }?>
                                                
                                                </select>
                                             </div>
                                        </div>
                                           <div class="col-lg-3">
                                               <div class="form-group">
                                                    <label for="encargado">Encargado del Proyecto:</label>
                                                        <select id="lider" name="lider" class="form-control  form-control-sm">
                                                           <?php foreach($lider as $li){ ?>
                     
                                                          
                                                <option value="<?= $li['Id']?>"><?= $li[ 'nombre' ] ?></option>
                                              <?php }?>
                                                        </select>
                                                 </div>
                                        </div>
                                        
                                           <div class="col-lg-3">
                                            <div class="form-group">
                                                      <label for="fechaInicio">Fecha de Inicio:</label>
                                                     <div class="input-group date" id="inicio" data-target-input="nearest">
                                                        <input type="text" class="datetimepicker-input" data-target="#inicio" name="inicio" id="inicial" style="width:88%;"  required />
                                                        <div class="input-group-append" data-target="#inicio" data-toggle="datetimepicker" style="width:10%;">
                                                            <div class="input-group-text" >
                                                                <i class="fa fa-calendar"></i>
                                                            </div>
                                                        </div>
                                                     </div>
                                             </div>
                                          </div>
                                           <div class="col-lg-3">
                                                 <div class="form-group">
                                              <label for="fechaInicio">Fecha de Término:</label>
                                             <div class="input-group date" id="fin" data-target-input="nearest">
                                                <input type="text" class="datetimepicker-input" data-target="#fin" name="fin" id="final" style="width:88%;" required />
                                                <div class="input-group-append" data-target="#fin" data-toggle="datetimepicker" style="width:10%;">
                                                    <div class="input-group-text">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                             </div>
                                     </div>
                                           </div>
                                        <!---->
                                           <div class="col-lg-6">
                                             <div class="form-group">
                                               <label for="descripcion">Descripción:</label>
                                               <input type="text" name="descripcion" id="descripcion" class="form-control form-control-sm" placeholder="Nombre Encuesta" required />
                                             </div>
                                          </div>
                                          <div class="col-lg-6">
                                             <label for="descripcion">Notas Adicionales:</label>
                                               <input type="text" name="notas" id="notas" class="form-control form-control-sm" placeholder="Nombre Encuesta" required />
                                          </div>
                                          <!---->

                                      


                                <div class="col-lg-12" style="text-align:right;">
                                  <button type="submit" id="cremo" class="btn btn-dark btn-sm">Crear Proyecto</button>
                                      <button type="submit" id="modificarproyecto" class="btn btn-danger btn-sm">Modificar Proyecto</button>
                                        <button type="button" id="limpiarproyecto" class="btn btn-warning btn-sm">Limpiar</button>
                                        </div>
                                        <div class="col-lg-12" id="ErroresRegistro" style="margin-top:10px;"></div>
                                        <div class="col-lg-12 loader" style="margin-top:10px; text-align:center;">
                                            <img src='/img/loader.gif' />
                                        </div>
                                    </div>
                                </form>

                            <table id="proyectosALL" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Num. Proyecto</th>
                    <th>Nombre Proyecto</th>
                    <th>Empresa</th>
                    <th>Rut</th>
                    <th>Status</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Termin.</th>
                       <th>Avance</th>
                    <th>Status</th>

                    <th>*</th>
                  
                  </tr>
                  </thead>
                  <tbody>
                  <?php foreach($proyecto as $pro) {?>
                  <tr>
                    <td><?= $pro['id_proyecto']; ?></td>
                    <td><?= $pro['nombre_proyecto']; ?></td>
                    <td><?= $pro['razon_social_empresa']; ?></td>
                    <td><?= $pro['rut_empresa']; ?></td>
                    <td><?= $pro['nombre_estado']; ?></td>
                    <td> <?= $pro['fecha_inicio']; ?></td>
                    <td><?= $pro['fecha_termino']; ?></td>
                    <td><span class="badge badge-danger" ><?= $pro['avance'].'%'; ?></span></td>
                    <td><?php  if($pro['avance'] == 100){echo '<span class="badge badge-success" >TERMINADO</span>';}else{echo '<span class="badge badge-danger" >PENDIENTE</span>';} ?></td>
                
                    <td>
                        <?php if($pro['avance'] == 100){

                        }else{?>
                        <button type="button" class="btn-sm btn-warning mod_proye" id="<?= $pro[ 'id_proyecto' ] ?>">Modificar</button>
                        <?php  }?>
                        <button type="button" class="btn-sm btn-info entrar" id="<?= $pro[ 'id_proyecto' ] ?>">Entrar a Proyecto</button>
         
                  </td>
                  
                  </tr>
                  <?php } ?>
                 
                 
               
                 
                  
                  </tbody>
                
                </table>



                            <!--fin de contenido de la vista-->
                        </div>
                    </div>
                </div>
                <!-- -->







             






            </div>
        </div>
    </div>



</div>
