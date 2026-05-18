<!-- <meta charset="utf-8"> -->

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.0.0-beta.1/locales-all.min.js'></script>

<script>

    $(document).ready(function() {

        var d = new Date();
        var date = new Date(d.toString());

        var calendarEl = $('#agenda')[0];
    
        var calendar = new FullCalendar.Calendar(calendarEl, {

            initialView: 'dayGridMonth',
            locale: 'es',
            // timeZone: 'local',
            // timeZone: 'America/Santiago',
            // timeZone: 'GMT-0500',

            headerToolbar: {
                left: 'prev,next today',// myButton',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'//,listWeek'
            },
            events: '/citas/', //Al usar ajax
            // eventSources: [
            //     {
            //         url: '/citas/',
            //         type: 'GET',
            //         dataType: 'json',
            //         data: {
            //             'accion' : 'list_citas_cal',
            //             // 'id_usr' : $_SESSION['IdUser']
            //             //  custom_param: 'valor_personalizado'
            //         },
            //     }
            // ],
            eventTimeFormat: { // like '14:30' pm
                hour: '2-digit',
                minute: '2-digit',
                meridiem: 'short'
            },
            eventDidMount: function(info) {
                
                // Inicializar el tooltip utilizando las funciones de Bootstrap
                $(info.el).tooltip({
                    title: info.event.title 
                        + '</br><span class="badge badge-primary">Click para ir</span>',
                    html: true, // Permitir HTML en el contenido del tooltip
                });
            },
            eventClick: function(info) {
                window.open(info.event.extendedProps.link, '_blank');
            },
            dateClick: function(info) {

                var fch_a = new Date(); // Fecha actual

                var y_a = fch_a.getFullYear();
                var m_a = ('0' + (fch_a.getMonth() + 1)).slice(-2);
                var d_a = ('0' + fch_a.getDate()).slice(-2);

                var f = y_a + '-' + m_a + '-' + d_a;

                var h = fch_a.getHours(); // Obtener la hora actual
                var m = fch_a.getMinutes(); // Obtener los minutos actuales

                if(info.dateStr >= f){ // Calcular en base a las horas registradas en la base de datos
                    
                    $('#form_cal input[id="fecha"]').val(info.dateStr);
                    
                    if (info.dateStr == f) {
                        var t = ('0' + (h!=23?h+1:hf)).slice(-2) + ':' + ('0' + m).slice(-2);
                        $('#form_cal input[id="hora"]').val(t);
                    }else if (info.dateStr > f){
                        $('#form_cal input[id="hora"]').val('08:00');
                    }

                    $('#mod_cal').modal();
                }
                else if(info.dateStr < f) {

                    alert('Selecciona una fecha actual o posterior');
                }

            },
        });

        calendar.render();

        $('#form_cal input[id="accion"]').val('registrar');

        $("#lim_form_cal").click(function (event) 
        {
            $('#form_cal')[0].reset();
            $('#mod_cal_msg').text('');
        });

        $("#can_form_cal").click(function (event) 
        {
            $('#form_cal')[0].reset();
            $('#mod_cal_msg').text('');
        });

        $(window).click(function(event) {
            if (event.target == $('#mod_cal')[0]) {
                $('#form_cal').trigger("reset"); // Reinicia el formulario
                $('#mod_cal_msg').text('');
            }
        });

        // Validar Enter
        $('#form_cal').on('keypress', function(event) 
        {
            if (event.key === 'Enter' && $('#form_cal input[id="accion"]').val() == 'registrar') 
            { // Verificar si se presionó la tecla "Enter"

                event.preventDefault(); // Evitar que se ejecute el comportamiento predeterminado de "Enter"

                // if (valFormCal() && valFyH()) {
                if (valFyH() && valFormCal()) {
                    reg_cita();
                }
            }
        });

        // Validar Esc
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' || event.key === 'Esc') {
                event.preventDefault(); // Evitar que se ejecute el comportamiento predeterminado de "Enter"
                $('#form_cal').trigger('reset'); // Reinicia el formulario
                $('#mod_cal_msg').html('');
            }
        });

        // Validar Campos Vacíos
        function valFormCal()
        {
            var isValid = true;

            // Validación de campos requeridos
            $('#form_cal input[required]').each(function() {
                if ($(this).val() === '') {
                    isValid = false;
                    return false; // Salir del bucle cuando se encuentre un campo vacío
                }
            });

            // Validación de campo textarea requerido
            $('#form_cal textarea[required]').each(function() {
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

        // Validando Fecha y Hora
        function valFyH()
        {
            // Cancelamos el evento si se requiere
            event.preventDefault();

            var f_i = $('#form_cal input[id="fecha"]').val();
            var h_i = $('#form_cal input[id="hora"]').val();
            // console.log(f_i, h_i);

            // if (valFormFecha(f_i, h_i) && valFormHora(f_i, h_i)) {
            if (valFormHora(f_i, h_i) && valFormFecha(f_i, h_i)) {
                return true;
            }
            return false;
        }
        function valFormFecha(f_i, h_i) {

            var fch_i = new Date(f_i + " " + h_i);
            var fch_a = new Date();
            // var validDate = new Date();
            // validDate.setDate(validDate.getDate());

            if (fch_i >= fch_a) {
                $('#mod_cal_msg').html('');
                return true;
            } else {
                $('#mod_cal_msg').html('<div class="text-center"><small class="text-danger font-weight-bold">La fecha no puede ser anterior al día actual.</small></div>');
            }
            return false;
        }
        function valFormHora(f_i, h_i) {

            var fyh_a = new Date();
            var fch_i = new Date(f_i + " " + h_i);

            if (fch_i >= fyh_a) {
                $('#mod_cal_msg').html('');
                return true;

            } else {
                $('#mod_cal_msg').html('<div class="text-center"><small class="text-danger font-weight-bold">La hora no pueden ser igual o anterior a la actual.</small></div>');
            }
            return false;
        }

        // Registrar Nueva Cita
        $('#reg_cita').click(function (event) 
        {
            event.preventDefault();

            // if (valFormCal() && valFyH()) {
            if (valFyH() && valFormCal()) {
                reg_cita();
            }
        });
        function reg_cita()
        {
            // Obtenemos los datos del formulario 
            var formData = new FormData(document.getElementById('form_cal'));
            formData.append('dato', 'valor');

            // Enviamos los datos al archivo PHP que procesará 
            // el envio de los datos a un determinado correo 
            $.ajax({
                url: '/citas/',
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

                    $('#mod_cal').hide();
                    
                    // console.log('success: ', res);

                    if (res && res.value && res.success == 1) {
                    
                        Swal.fire({
                            // showConfirmButton: false, // Oculta el botón de confirmación
                            title: 'Cita Registrada con Éxito', 
                            // text: 'Puede continuar eliminando o agregando', 
                            icon: "success",
                            // confirmButtonText: 'OK',
                            timer: 3000
                            }).then(function(result) {
                                location.reload(); // realizar la recarga de la página
                            });
                        }
                        else {

                        appShowResponseError(res && res.message ? res.message : 'No se pudo registrar la cita.');
                    
                    }

                },

                error: function (res) {

                    console.log('error : ', res.responseText);

                    appShowAjaxError(res, 'No se pudo registrar la cita.');

                }

            });

        }

        // Eliminar una Cita
        $('.eli_cita').click(function (event) 
        {
            event.preventDefault();

            // Mostrar SweetAlert con la confirmación
            Swal.fire({
                title: '¿Confirma que desea eliminar la cita?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                
                if (result.isConfirmed) {
                
                $.ajax({
            
                    url: '/citas/',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                    'id' : $(this).prop('id'), 
                    'accion' : 'eli_cita',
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
            
                        appShowResponseError(res && res.message ? res.message : 'No se pudo eliminar la cita.');
                        
                    }
        
                    },
                    
                    error: function (res) {
            
                    console.log('error: ', res);

                    appShowAjaxError(res, 'No se pudo eliminar la cita.');
            
                    }
                    
                });
                }
                
            });

        });

    });

</script>

<!-- Modal -->
<?php require_once(APP_PATH . '/app/views/agenda/mod_cal.php'); ?>