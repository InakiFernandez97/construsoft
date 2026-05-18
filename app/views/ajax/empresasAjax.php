<script>

  $(document).ready(function() 
  {
    const empresasUrl = <?php echo json_encode(rtrim($baseUrl, '/') . '/empresas'); ?>;

    function getErrorMessage(res)
    {
      const status = res && res.status ? 'HTTP ' + res.status : 'Sin código HTTP';
      const rawResponse = res && res.responseText ? String(res.responseText).trim() : '';
      const responseText = rawResponse ? rawResponse.substring(0, 400) : 'Sin respuesta del servidor.';

      return status + '\n' + responseText;
    }

    function showAjaxError(res, defaultText)
    {
      console.error('AJAX error empresas:', res);

      Swal.fire({
        title: 'Error',
        text: defaultText + ' ' + getErrorMessage(res),
        icon: 'error'
      });
    }

    $('#form_emp input[id="accion"]').val('registrar');

    // Limpiar formulario
    $("#lim_form_emp").click(function (event) 
    {
      $('#form_emp')[0].reset();
    });

    // Validar Campos Vacíos
    function valFormEmp()
    {
      var isValid = true;

      // Validación de campos requeridos
      $('#form_emp input[required]').each(function() {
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
    $('#form_emp').on('keypress', function(event) 
    {
      if (event.key === 'Enter' && $('#form_emp input[id="accion"]').val() == 'registrar') 
      { // Verificar si se presionó la tecla "Enter"
        
        event.preventDefault(); // Evitar que se ejecute el comportamiento predeterminado de "Enter"
          
        if (valFormEmp()) {
          reg_emp();
        }

      }
      if (event.key === 'Enter' && $('#form_emp input[id="accion"]').val() == 'update') 
      { // Verificar si se presionó la tecla "Enter"
        
        event.preventDefault(); // Evitar que se ejecute el comportamiento predeterminado de "Enter"
          
        if (valFormEmp()) {
          upd_emp();
        }

      }
    });

    // Registrar Nueva Empresa
    $('#reg_emp').click(function (event) 
    {
      // Cancelamos el evento si se requiere
      event.preventDefault();

      if (valFormEmp()) {
        reg_emp();
      }

    });
    function reg_emp()
    {
      // Obtenemos los datos del formulario 
      var formData = new FormData(document.getElementById("form_emp"));
      formData.append("dato", "valor");

      // Enviamos los datos al archivo PHP que procesará el envio de los datos a un determinado correo 
      $.ajax({
          url: empresasUrl,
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
                title: 'Empresa Registrada con Éxito', 
                // text: 'Puede continuar eliminando o agregando', 
                icon: "success",
                timer: 3000
              }).then(function(result) {
                // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                location.reload(); // realizar la recarga de la página
              })
            }
            else {

              appShowResponseError(res && res.message ? res.message : 'No se pudo registrar la empresa.');
              
            }

          },

          error: function (res) {

            console.log(res);

            showAjaxError(res, 'No se pudo registrar la empresa.');

          }

      });
    }
        
    // Modificar Empresa
	  $('.mod_emp').click(function (event) 
    {
      event.preventDefault();
      
      $('#form_emp button[id="reg_emp"]').addClass('d-none');
      $('#form_emp button[id="upd_emp"]').removeClass('d-none');

      $.ajax({

        url: empresasUrl,
        type: 'POST',
        dataType: 'json',
        data: {
          'id' : $(this).attr('id'), 
          'accion' : 'modificar',
        },

        success: function (res) {

          console.log('success: ', res);

          if (res) {

            var f_e = '#form_emp input[id="';

            $(f_e + 'id"]').val(res.id);

            $(f_e + 'rut"]').val(res.rut);
            $(f_e + 'razon_social"]').val(res.razon_social);
            $(f_e + 'giro"]').val(res.giro);
            $(f_e + 'direccion"]').val(res.direccion);
            $(f_e + 'comuna"]').val(res.comuna);
            $(f_e + 'region"]').val(res.region);
            $(f_e + 'email"]').val(res.email);
            $(f_e + 'fono"]').val(res.fono);
            $(f_e + 'encargado"]').val(res.encargado);
            $(f_e + 'fono_encargado"]').val(res.fono_encargado);
            $(f_e + 'email_encargado"]').val(res.email_encargado);

            $(f_e + 'accion"]').val('update');

            document.documentElement.scrollIntoView({ behavior: "smooth" });

          }
          else {

            appShowResponseError('No se pudo cargar la empresa para edición.');
            
          }

        },
        
        error: function (res) {

          console.log('error: ', res);

          showAjaxError(res, 'No se pudo cargar la empresa para edición.');

        }
        
      });

    });

    // Actualizar Empresa
    $('#upd_emp').click(function (event) 
    {
      // Cancelamos el evento si se requiere 
      event.preventDefault();

      if (valFormEmp()) {
        upd_emp();
      }

    });
    function upd_emp()
    {
      // Obtenemos los datos del formulario 
      var formData = new FormData(document.getElementById("form_emp"));
      formData.append("dato", "valor");

      console.log('data: ', formData);

      // Enviamos los datos al archivo PHP que procesará el envio de los datos a un determinado correo 
      $.ajax({
          url: empresasUrl,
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
                title: 'Empresa Modificada con Éxito', 
                // text: 'Puede continuar eliminando o agregando', 
                icon: "success",
                timer: 3000
              }).then(function(result) {
                // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                location.reload(); // realizar la recarga de la página
              })
            }
            else {

              appShowResponseError(res && res.message ? res.message : 'No se pudo actualizar la empresa.');
              
            }

          },

          error: function (res) {

            console.log(res);

            showAjaxError(res, 'No se pudo actualizar la empresa.');

          }

      });
    }

    // Eliminar una Empresa
    $('.eli_emp').click(function (event) 
    {
      event.preventDefault();

      // Mostrar SweetAlert con la confirmación
      Swal.fire({
          title: '¿Confirma que desea eliminar la empresa?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Sí, eliminar',
          cancelButtonText: 'Cancelar'
      }).then((result) => {
        
        if (result.isConfirmed) {
          
          $.ajax({
    
            url: empresasUrl,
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
                  title: 'Empresa Eliminada con Éxito', 
                  // text: 'Puede continuar eliminando o agregando', 
                  icon: "success",
                  timer: 3000
                }).then(function(result) {
                  // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                  location.reload(); // realizar la recarga de la página
                })
    
              }
              else {
    
                appShowResponseError(res && res.message ? res.message : 'No se pudo eliminar la empresa.');
                
              }
  
            },
            
            error: function (res) {
    
              console.log('error: ', res);

              showAjaxError(res, 'No se pudo eliminar la empresa.');
    
            }
            
          });
        }
        
      });


    });

  });

</script>