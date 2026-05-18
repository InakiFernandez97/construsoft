<script>

  $(document).ready(function() 
  {
    $('#form_tra input[id="accion"]').val('registrar');

    // Limpiar formulario
    $("#lim_form_tra").click(function (event) 
    {
      $('#form_tra')[0].reset();
    });

    // Validar Campos Vacíos
    function valFormTra()
    {
      var isValid = true;

      // Validación de campos requeridos
      $('#form_tra input[required]').each(function() {
        if ($(this).val() === '') {
          isValid = false;
          return false; // Salir del bucle cuando se encuentre un campo vacío
        }
      });

      if (!isValid) {
        // Mostrar un mensaje de error o realizar alguna acción
        alert('Por favor complete todos los campos.');
        return false;
      }

      return isValid
    };

    // Validar Enter
    $('#form_tra').on('keypress', function(event) 
    {
      if (event.key === 'Enter' && $('#form_tra input[id="accion"]').val() == 'registrar') 
      { // Verificar si se presionó la tecla "Enter"
        event.preventDefault(); // Evitar que se ejecute el comportamiento predeterminado de "Enter"

        if (valFormTra()) {
          reg_tra();
        }

      }
      if (event.key === 'Enter' && $('#form_tra input[id="accion"]').val() == 'update') 
      { // Verificar si se presionó la tecla "Enter"
        event.preventDefault(); // Evitar que se ejecute el comportamiento predeterminado de "Enter"

        if (valFormTra()) {
          upd_tra();
        }

      }
    });

    // Registrar Nuevo Trabajador
    $('#reg_tra').click(function (event) 
    {
      // Cancelamos el evento si se requiere
      event.preventDefault();

      if (valFormTra()) {
        reg_tra();
      }

    });
    function reg_tra()
    {
      // Obtenemos los datos del formulario 
      var formData = new FormData(document.getElementById("form_tra"));
      formData.append("dato", "valor");

      // Enviamos los datos al archivo PHP que procesará el envio de los datos a un determinado correo 
      $.ajax({
          url: "/trabajadores",
          type: "post",
          dataType: "json",
          data: formData,
          cache: false,
          contentType: false,
          processData: false,
          //   beforeSend: function () {
          //     $("#ErroresRegistro").html(`<p style="background:orange; color:white; margin-top:10px; padding:10px;">Procesando, espere por favor...</p>`);
          // },
          success: function (res) { //una vez que el archivo recibe el request lo procesa y lo devuelve
            
            console.log('success: ', res);

            if (res && res.value && res.success == 1) {
              
              Swal.fire({
                // showConfirmButton: false, // Oculta el botón de confirmación
                title: 'Trabajador Registrado con Éxito', 
                // text: 'Puede continuar eliminando o agregando', 
                icon: "success",
                timer: 3000
              }).then(function(result) {
                // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                location.reload(); // realizar la recarga de la página
              })
            }
            else {

              appShowResponseError(res && res.message ? res.message : 'No se pudo registrar el trabajador.');
              
            }

          },

          error: function (res) {

            console.log(res);

            appShowAjaxError(res, 'No se pudo registrar el trabajador.');

          }

      });
    }
        
    // Modificar Trabajador
    $('.mod_tra').click(function (event) 
    {
      event.preventDefault();
      
      $('#form_tra button[id="reg_tra"]').addClass('d-none');
      $('#form_tra button[id="upd_tra"]').removeClass('d-none');

      $.ajax({

        url: '/trabajadores',
        type: 'POST',
        dataType: 'json',
        data: {
          'id' : $(this).attr('id'), 
          'accion' : 'modificar',
        },

        success: function (res) {

          console.log('success: ', res);

          if (res) {

            var f_e = '#form_tra input[id="';

            $(f_e + 'id"]').val(res.id);

            $(f_e + 'rut"]').val(res.rut);
            $(f_e + 'nombre"]').val(res.nombre);
            $(f_e + 'apellido"]').val(res.apellido);
            $(f_e + 'edad"]').val(res.edad);
            $(f_e + 'domicilio"]').val(res.domicilio);
            $(f_e + 'nacionalidad"]').val(res.nacionalidad);
            $(f_e + 'profesion"]').val(res.profesion);
            $(f_e + 'experiencia"]').val(res.experiencia);
            $(f_e + 'tipo_contrato"]').val(res.tipo_contrato);

            $(f_e + 'accion"]').val('update');

            document.documentElement.scrollIntoView({ behavior: "smooth" });

          }
          else {

            appShowResponseError('No se pudo cargar el trabajador para edición.');
            
          }

        },
        
        error: function (res) {

          console.log('error: ', res);

          appShowAjaxError(res, 'No se pudo cargar el trabajador para edición.');

        }
        
      });

    });

    // Actualizar Trabajador
    $('#upd_tra').click(function (event) 
    {
      // Cancelamos el evento si se requiere 
      event.preventDefault();

      if (valFormTra()) {
        upd_tra();
      }

    });
    function upd_tra()
    {
      // Obtenemos los datos del formulario 
      var formData = new FormData(document.getElementById("form_tra"));
      formData.append("dato", "valor");

      console.log('data: ', formData);

      // Enviamos los datos al archivo PHP que procesará el envio de los datos a un determinado correo 
      $.ajax({
          url: "/trabajadores",
          type: "post",
          dataType: "json",
          data: formData,
          cache: false,
          contentType: false,
          processData: false,
          //   beforeSend: function () {
          //     $("#ErroresRegistro").html(`<p style="background:orange; color:white; margin-top:10px; padding:10px;">Procesando, espere por favor...</p>`);
          // },
          success: function (res) { //una vez que el archivo recibe el request lo procesa y lo devuelve
            
            console.log(res);

            if (res && res.value && res.success == 1) {
              
              Swal.fire({
                // showConfirmButton: false, // Oculta el botón de confirmación
                title: 'Trabajador Modificado con Éxito', 
                // text: 'Puede continuar eliminando o agregando', 
                icon: "success",
                timer: 3000
              }).then(function(result) {
                // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                location.reload(); // realizar la recarga de la página
              })
            }
            else {

              appShowResponseError(res && res.message ? res.message : 'No se pudo actualizar el trabajador.');
              
            }

          },

          error: function (res) {

            console.log(res);

            appShowAjaxError(res, 'No se pudo actualizar el trabajador.');

          }

      });
    }

    // Eliminar un Trabajador
    $('.eli_tra').click(function (event) 
    {
      event.preventDefault();

      // Mostrar SweetAlert con la confirmación
      Swal.fire({
          title: '¿Confirma que desea eliminar el trabajador?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Sí, eliminar',
          cancelButtonText: 'Cancelar'
      }).then((result) => {
        
        if (result.isConfirmed) {
          
          $.ajax({
    
            url: '/trabajadores',
            type: 'POST',
            dataType: 'json',
            data: {
              'id' : $(this).attr('id'), 
              'accion' : 'eliminar',
            },
    
            success: function (res) {
    
              console.log('success: ', res);
    
              if (res && res.value && res.success == 1) {
    
                Swal.fire({
                  // showConfirmButton: false, // Oculta el botón de confirmación
                  title: 'Trabajador Eliminado con Éxito', 
                  // text: 'Puede continuar eliminando o agregando', 
                  icon: "success",
                  timer: 3000
                }).then(function(result) {
                  // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                  location.reload(); // realizar la recarga de la página
                })
    
              }
              else {
    
                appShowResponseError(res && res.message ? res.message : 'No se pudo eliminar el trabajador.');
                
              }
  
            },
            
            error: function (res) {
    
              console.log('error: ', res);

              appShowAjaxError(res, 'No se pudo eliminar el trabajador.');
    
            }
            
          });
        }

      });


    });

    // Ver Ficha Trabajador
    $('.ficha_tra').click(function (event) 
    {
      event.preventDefault();

      var id = $(this).attr('id');
      appGo('/ficha_tra/' + id);

    });

    // Subir Documento Trabajador
    $('#form_tra_docs').on('submit', function(e)
    {
      e.preventDefault();
      
      // Obtenemos los datos del formulario 
      var formData = new FormData(document.getElementById('form_tra_docs'));
      formData.append('dato', 'valor');

      // Enviamos los datos al archivo PHP que procesará el envio de los datos a un determinado correo 
      $.ajax({
          url: '/ficha_tra',
          type: "post",
          dataType: "json",
          data: formData,
          cache: false,
          contentType: false,
          processData: false,
          //   beforeSend: function () {
          //     $("#ErroresRegistro").html(`<p style="background:orange; color:white; margin-top:10px; padding:10px;">Procesando, espere por favor...</p>`);
          // },
          success: function (res) { //una vez que el archivo recibe el request lo procesa y lo devuelve
            
            console.log('success: ', res);

            if (res && res.value && res.success == 1) {
              
              Swal.fire({
                // showConfirmButton: false, // Oculta el botón de confirmación
                title: 'Documento subido con Éxito', 
                // text: 'Puede continuar eliminando o agregando', 
                icon: "success",
                timer: 3000
              }).then(function(result) {
                // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                location.reload(); // realizar la recarga de la página
              })
            }
            else {

              appShowResponseError(res && res.message ? res.message : 'No se pudo subir el documento del trabajador.');
              
            }

          },

          error: function (res) {

            console.log(res);

            appShowAjaxError(res, 'No se pudo subir el documento del trabajador.');

          }

      });
    });

    // Ver Documento Trabajador
    $('.ver_doc_tra').click(function (event) 
    {
      event.preventDefault();

      // $(location).attr('href', $(this).attr('id'));
      // window.open($(this).attr('id'), '_blank');

      window.location.href = $(this).attr('id');

    });

  });

</script>