<!-- Modal -->
<div class="modal fade" id="mod_cal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="">Nueva Cita</h5>
        <button type="button" class="close" id="lim_form_cal" data-dismiss="modal" aria-label="Close">
        <!-- <span class="close">&times;</span> -->
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
      
        <form id="form_cal" class="" action="" method="post">

            <input type="hidden" name="accion" id="accion" value="" />
            <input type="hidden" name="id" id="id" value="" />
            <input type="hidden" name="id_usr" id="id_usr" value="<?= $_SESSION["IdUser"] ?>" />

            <div class="row mb-2">

                <span class="col-1"></span>

                <label class="col-2 text-right">Fecha: </label>
                <input type="date" name="fecha" id="fecha" 
                  class="form-control form-control-sm col-3 border-0 bg-white" 
                    readonly required/>

                <label class="col-2 text-right" for="hora">Hora: </label>
                <input type="time" name="hora" id="hora" 
                  class="form-control form-control-sm col-2" 
                    required/>

                <span class="col-2"></span>

            </div>

            <div class="row mb-2">
                <label class="col-3 text-right" for="correo">Correo: </label>
                <input type="email" name="correo" id="correo" 
                    class="form-control form-control-sm col-7" 
                        placeholder="Correo Destinatario" required/>
            </div>

            <div class="row mb-2">
                <label class="col-3 text-right" for="link">Link: </label>
                <input type="text" name="link" id="link" 
                    class="form-control form-control-sm col-7" 
                        placeholder="Link Reunión" required/>
            </div>

            <div class="row mb-2">
                <label class="col-3 text-right" for="desc">Motivo: </label>
                <textarea type="text" name="desc" id="desc" 
                    class="form-control form-control-sm col-7" rows="1"
                        placeholder="Motivo Reunión (Opcional)" required></textarea>
            </div>

        </form>

        <span id="mod_cal_msg"></span>

      </div>

      <div class="modal-footer justify-content-center">

        <button type="button" class="btn-sm btn-secondary" 
            id="can_form_cal" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn-sm btn-primary"
            id="reg_cita">Registrar</button>

      </div>

    </div>
  </div>
</div>