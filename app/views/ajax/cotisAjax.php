<script>

  $(document).ready(function() 
  {

    // Registrar Cotizacion
    $('.add_coti').click(function (event) 
    {
      $.ajax({
          url: '/coti/',
          method: 'POST',
          data: { 'accion': 'add_coti', 'id_usr': $(this).prop('id') },
          dataType: 'json',
          success: function (res) {
            
            console.log('success: ', res);

            if (res && res.id_coti) {

              Swal.fire({
                // showConfirmButton: false, // Oculta el botón de confirmación
                title: 'Cotización Creada con Éxito', 
                text: 'Ahora puede añadir ítems', 
                icon: "success",
                timer: 5000
              }).then(function(result) {
                // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                // location.reload(); // realizar la recarga de la página
                appGo('/detalle_cotizacion/' + res.id_coti + '/');
              });

            }
            else {

              appShowResponseError('No se pudo crear la cotización.');
              
            }

          },

          error: function (res) {

            console.log('error: ', res.responseText);
            console.log('error: ', res);

            appShowAjaxError(res, 'No se pudo crear la cotización.');

          }

      });

    });

    $('#form_cli_coti').on('submit', function (e)
    {
      e.preventDefault();

      var name = $('#form_cli_coti #name').val();
      var surname = $('#form_cli_coti #surname').val();
      var phone = $('#form_cli_coti #phone').val();
      var email = $('#form_cli_coti #email').val();

      if (!name || !surname || !phone || !email) {
        alert('Complete todos los campos');
      }

      if (name == '' || surname == '' || phone == '' || email == '') {
        alert('Complete todos los campos');
      }

      if ((name && surname && phone && email) 
        && (name != '' && surname != '' && phone != '' && email != '')) {

        $.ajax({
          url: '/coti/', type: 'POST', dataType: 'JSON',
          data: { 
            accion: 'save_cli_coti',
            id_coti: $('#form_cli_coti #id_coti').val(),
            name: name, surname: surname, 
            phone: phone, email: email
          },
          // cache: false, contentType: false, processData: false,

          success: function (res) { //una vez que el archivo recibe el request lo procesa y lo devuelve

            console.log('success: ', res);

            if (res && res.value && res.success == 1) {

              Swal.fire({
                // showConfirmButton: false, // Oculta el botón de confirmación
                title: 'Cliente Guardado', 
                // text: 'Puede continuar eliminando o agregando', 
                icon: "success",
                timer: 3000
              }).then(function(result) {
                // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                location.reload(); // realizar la recarga de la página
              });
            }
            else {

              appShowResponseError(res && res.message ? res.message : 'No se pudo guardar el cliente de la cotización.');
            
            }

          },

          error: function (res) {

            console.log(res.responseText);
            console.log(res);

            appShowAjaxError(res, 'No se pudo guardar el cliente de la cotización.');

          }
        });

      }

    });

    // Limpiar formulario
    $("#lim_form_coti").click(function (event) 
    {
      $('#form_coti')[0].reset();
    });

    var typingTimer; // Variable para controlar el retraso entre pulsaciones de teclado
    var doneTypingInterval = 10; // Tiempo en milisegundos (ms) para considerar que el usuario ha terminado de escribir

    $('#item_mat').on('input', function() {
        clearTimeout(typingTimer); // Borra el temporizador anterior

        var query = $(this).val().trim();
        if (query === '') {
            $('#id_item').val('');
            $('#des').val('');
            $('#uni').val('');
            return;
        }

        typingTimer = setTimeout(function() {
            // Realiza la búsqueda y muestra las opciones cuando el usuario deja de escribir
            $.ajax({
                url: '/coti/',
                method: 'POST',
                data: { 'accion': 'get_items', 'item': query },
                dataType: 'json',
                success: function(res) {
                    console.log('success: ', res);

                    if (res && res.length > 0) {
                        var options = [];

                        res.forEach(function(item) {
                            options.push(item.item);
                        });

                        // Ahora options contiene las opciones basadas en los resultados de la base de datos
                        console.log('options: ', options);

                        $('#id_item').val(res[0].id_item);
                        $('#des').val(res[0].des.trim());
                        $('#uni').val(res[0].uni.trim());

                        function showOptions(query) {
                            var optionsList = $('#list_item');
                            optionsList.empty();

                            options.forEach(function(option) {
                              var optionText = option; // Inicialmente, solo muestra el ítem
                              res.forEach(function(item) {
                                  if (item.item === option) {
                                      // Si se encuentra una coincidencia en la base de datos, agrega descripción y unidad
                                      optionText += 
                                        (item.des.trim() != '' ? ' - ' + item.des : '') + 
                                        (item.uni.trim() != '' ? ' - ' + item.uni : '');
                                  }
                              });

                              // $('[data-toggle="list_items_tooltip"]').tooltip({
                              //   container: 'body',
                              //   placement: 'left'
                              // });

                              if (optionText.toLowerCase().includes(query.toLowerCase())) {
                                  optionsList.append('<li title="' + optionText.toString()
                                    + '" class="list-group-item rounded-0 p-1">'
                                      // 'data-toggle="list_items_tooltip">' 
                                        + optionText + '</li>');
                              }
                          });
                            if (optionsList.children().length > 0) {
                                optionsList.removeClass('d-none');
                            } else {
                                optionsList.addClass('d-none');
                            }
                        }

                        showOptions(query);

                        // Agrega un manejador de eventos clic en el documento
                        $(document).on('click', function(e) {
                          var input = $('#search_item');
                          var optionsList = $('#list_item');

                          // Verifica si el clic se realizó fuera del input y de la lista
                          if ((!input.is(e.target) && !optionsList.is(e.target) 
                              && optionsList.has(e.target).length === 0) 
                                || $('#search_item').val() == '') {
                            optionsList.addClass('d-none'); // Oculta la lista si se hizo clic afuera
                          }
                        });

                        $('#list_item').on('click', 'li', function() {

                          var selectedOption = $(this).text().split(' - ')[0].trim(); // Extrae solo el ítem
                          $('#search_item').val(selectedOption);
                          // var selectedOption = $(this).text();
                          // $('#search_item').val(selectedOption);

                          $('#item_mat').val(selectedOption);
                          $('#item_mat').trigger('input');

                          $('#list_item').addClass('d-none');
                        });
                        
                    } else {
                        $('#id_item').val('');
                        $('#des').val('');
                        $('#uni').val('');
                    }
                },
                error: function(res) {
                    console.log('error: ', res.responseText);
                    console.log('error: ', res);
                }
            });
        }, doneTypingInterval);
    });

    // Validar Campos Vacíos
    function valFormCoti()
    {
      var isValid = true;

      // Validación de campos requeridos
      $('#form_coti input[required]').each(function() {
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
    $('#form_coti').on('keypress', function(event) 
    {
      if (event.key === 'Enter' && $('#form_coti input[id="accion"]').val() == 'add_item') 
      {
        event.preventDefault(); // Evitar que se ejecute el comportamiento predeterminado de "Enter"

        add_item();
      }
    });

    // Añadir Ítem
    $('.add_item_coti').click(function (event) 
    {
      event.preventDefault();
      add_item();
    });

    // $('.add_item_coti').click(function (event) 
    function add_item()
    {
      // Cancelamos el evento si se requiere
      event.preventDefault();

      // if ($('#id_coti').val() == '') {
      // if ($('#form_coti input[id="id_coti"]').val() === '') {
      //   addCoti($(this).prop('id'));
      //   console.log($(this).prop('id'));
      // }
      // else if (!isNaN($('#id_coti').val()) && $('#id_coti').val() !== '') {
      if (!isNaN($('#id_coti').val()) && $('#id_coti').val() !== '') {
        
        if (valFormCoti()) {

          var formData = new FormData(document.getElementById("form_coti"));
          formData.append("dato", "valor");
    
          // Enviamos los datos al archivo PHP que procesará el envio de los datos a un determinado correo 
          $.ajax({
              url: '/coti/',
              type: 'POST',
              dataType: 'json',
              data: formData,
              cache: false,
              contentType: false,
              processData: false,
              //   beforeSend: function () {
              //     $("#ErroresRegistro").html(`<p style="background:orange; color:white; margin-top:10px; padding:10px;">Procesando, espere por favor...</p>`);
              // },
              success: function (res) { //una vez que el archivo recibe el request lo procesa y lo devuelve
                
                console.log('success: ', res);
    
                // if (res && res.value && res.success == 1) {
                if (res) {
                  
                  Swal.fire({
                    // showConfirmButton: false, // Oculta el botón de confirmación
                    title: 'Ítem Añadido con Éxito', 
                    // text: 'Puede continuar eliminando o agregando', 
                    icon: "success",
                    timer: 3000
                  }).then(function(result) {
                    // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                    location.reload(); // realizar la recarga de la página
                  })
                }
                else {
    
                  appShowResponseError('No se pudo agregar el ítem a la cotización.');
                  
                }
    
              },
    
              error: function (res) {
    
                console.log('error: ', res.responseText);
                console.log('error: ', res);

                appShowAjaxError(res, 'No se pudo agregar el ítem a la cotización.');
    
              }
    
          });

        }
      }
      else {
        appGo('/cotizaciones/');
      }

    };

    // Ver Detalle Cotización
    $('.coti_det').click(function (e) 
    {
      e.preventDefault();

      var id = $(this).prop('id');
      appGo('/detalle_cotizacion/' + id + '/');

    });

    // Eliminar un Item de una Cotización
    $('.eli_item_coti').click(function (e) {

      e.preventDefault();

      // Mostrar SweetAlert con la confirmación
      Swal.fire({
        title: '¿Eliminar Ítem de la Cotización?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      }).then((result) => {

        if (result.isConfirmed) {

          $.ajax({
      
            url: '/coti/',
            type: 'POST',
            dataType: 'json',
            data: {
              'id' : $(this).prop('id'), 
              'accion' : 'del_item',
            },
      
            success: function (res) {
    
              console.log('success: ', res);
      
              if (res && res.value && res.success == 1) {

                Swal.fire({
                  // showConfirmButton: false, // Oculta el botón de confirmación
                  title: 'Cita Eliminada con Éxito', 
                  // text: 'Puede continuar eliminando o agregando', 
                  icon: "success",
                  timer: 3000
                }).then(function(result) {
                  // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                  location.reload(); // realizar la recarga de la página
                })
      
              }
              else {
      
                appShowResponseError(res && res.message ? res.message : 'No se pudo eliminar el ítem de la cotización.');
                  
              }

            },
              
            error: function (res) {
      
              console.log('error: ', res.responseText);
              console.log('error: ', res);

              appShowAjaxError(res, 'No se pudo eliminar el ítem de la cotización.');
      
            }
              
          });

        }

      });

    });

    $('.btn_pdf_fact').click(function (e) 
    {
      e.preventDefault();

      var id = $(this).prop('id');
      url = normalizeAppUrl('/pdf-fact/' + id + '/');
      // Abre el enlace en la misma pestaña
      $(location).attr('href',url);
      // Abre el enlace en una nueva pestaña
      // window.open(url, '_blank');

    });

  });

</script>

<style>

  /* #search_item {
    z-index: 1;
  } */

  #list_item {
    position: absolute;
    z-index: 1;
    font-size: 14px;
    width: 100%;
    /* list-style-type: none;
    margin: 0;
    padding: 0;
    border: 1px solid #ccc;
    max-height: 150px; */
    max-width: 100%;
    /* overflow-y: auto; */
  }

  #list_item li:hover {
    color: white;
    background-color: #3384FF;
  }

</style>