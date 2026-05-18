<script>
    $(document).ready(function() {

        $(".loader").hide();
        $("#modificarproyecto").hide();

        $("#nuevoProyecto").on("submit", function (e)
            {
            // alert('boton presionado');
            e.preventDefault();
            $('#ErroresRegistro').html('');

           // let accion =  $("#tipo").val();
            // Obtenemos los datos del formulario
            var f = $(this);
            var formData = new FormData(document.getElementById("nuevoProyecto"));
           // formData.append("hol", accion);

            $.ajax({
                url: "/nuevoProy",
                type: "post",
                dataType: "json",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".loader").show();
                    appSetStatusMessage('#ErroresRegistro', 'primary', 'Un momento, estamos creando el proyecto');
                },
                success: function (res) {

                    console.log('success: ', res.responseText);
                    console.log('success: ', res);

                    if(res.success == 1){
                        Swal.fire(
                            res.message,
                            'Presiona para volver al master de proyectos',
                            'success'

                        )

                        $(".loader").hide();
                        appSetStatusMessage('#ErroresRegistro', 'success', 'Proyecto creado con éxito...');
                        appReload();
                    }else{
                        Swal.fire(
                            res.message,
                            'Presiona para volver al master de proyecto',
                            'error'

                        )
                        $(".loader").hide();
                        appSetStatusMessage('#ErroresRegistro', 'warning', res.message || 'Ingreso erróneo...');
                    }
                },
                error: function (res) {
                    console.log('error: ', res.responseText);
                    console.log('error: ', res);
                    $(".loader").hide();
                    appSetStatusMessage('#ErroresRegistro', 'danger', 'No se pudo crear el proyecto.');
                    appShowAjaxError(res, 'No se pudo crear el proyecto.');
                }
            })
        })

        $(".loader").hide();

        $(".mod_proye").click(function (event) {
           
            event.preventDefault();
              $("#accion").val("modificar");
            $("#modificarproyecto").show();
            $("#cremo").hide();
            var id = $(this).attr("id");

            var accion = "modificar";
            //var passwd = $("#l-passwd").val();

            $.ajax({
                url: '/nuevoProy',
                type: 'POST',
                dataType: 'JSON',
                data: { 'id': id, 'accion': accion},
                success: function (data) {
                    obj = JSON.parse(data);
                    console.log('success: ', obj.id);
          

                     //alert(data.nombre);
                    $('#guardar').hide();
                    $('#mod').show();
                    var status = data.status;
                    var cliente = data.cliente;
                    var lider = data.lider;


                   

                    $("#idProyecto").val(data.id);
                    $("#proyecto").val(data.nombre);
                    $("#ubicacion").val(data.ubicacion);
                    $("#presupuesto").val(data.presupuesto);
                    $("#status option[value=" + status + "]").attr("selected", true);
                    $("#cliente option[value=" + cliente + "]").attr("selected", true);
                    $("#lider option[value=" + lider + "]").attr("selected", true);
                    $("#inicial").val(data.inicio);
                    $("#final").val(data.fin);
                    $("#descripcion").val(data.descripcion);
                    $("#notas").val(data.notas);
                    $("#accion").val("update");



                }
            });

        });

        $("#limpiarproyecto").click(function (event) {
            appGo('/proyecto');
        });

        $('#upd_img_gantt').tooltip({ container: 'body', placement: 'right' });

        $("#upd_img_gantt").click(function (e) {
            e.preventDefault();
            $('#img_gantt').click();
        });

        $("#img_gantt").change(function (e) {
            e.preventDefault();

            const input = $('#img_gantt')[0];
            // const resultado = $('#resultado');

            if (input.files.length == 1) {

                const file = input.files[0];
                const allowedTypes = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif', 'image/webp']; // Tipos de imagen permitidos

                if (allowedTypes.includes(file.type)) {

                    // alert('done!');

                    // REEMPLAZA LA IMAGEN, SOLO EN EL 'FONTEND'
                    // var reader = new FileReader();
                    // reader.onload = function(e) {
                    //     $("#upd_img_gantt").attr("src", e.target.result);
                    // };
                    // reader.readAsDataURL(file);

                    $('#btn_upd_img_proy').click();
                    // $('#form_upd_img_proy').submit();

                } else {
                    alert('El archivo seleccionado no es una imagen válida');
                }
            } else if (input.files.length > 1) {
                alert('Solo seleccionar un archivo');
            } else if (input.files.length < 1) {
                alert('Ningún archivo seleccionado');
            }

        });

        $("#form_upd_img_proy").submit(function (e) {
            e.preventDefault();

            var formData = new FormData(document.getElementById('form_upd_img_proy'));
            formData.append('dato', 'valor');

            $.ajax({
                url: '/proyecto/', type: 'POST', dataType: 'JSON',
                data: formData,
                cache: false, contentType: false, processData: false,
                success: function (res) { //una vez que el archivo recibe el request lo procesa y lo devuelve
                    console.log('success: ', res);
                    if (res && res.value && res.success == 1) {
                        Swal.fire({
                            // showConfirmButton: false, // Oculta el botón de confirmación
                            title: 'Imagen Actualizada', 
                            // text: 'Puede continuar eliminando o agregando', 
                            icon: "success",
                            timer: 3000
                        }).then(function(result) {
                            // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                            location.reload(); // realizar la recarga de la página
                        });
                    }
                    else {
                        appShowResponseError(res && res.message ? res.message : 'No se pudo actualizar la imagen del proyecto.');
                    }
                },
                error: function (res) {
                    console.log(res.responseText);
                    console.log(res);
                    appShowAjaxError(res, 'No se pudo actualizar la imagen del proyecto.');
                }
            });

        });

        $("#add_doc_proy").click(function (e) {
            e.preventDefault();
            $('#form_add_doc_proy #doc_proy').click();
        });

        $("#form_add_doc_proy #doc_proy").change(function (e) {
            e.preventDefault();

            const input = $('#form_add_doc_proy #doc_proy')[0];

            if (input.files.length == 1) {

                const file = input.files[0];
                const allowedTextTypes = [
                    'application/msword', // .doc
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
                    'application/pdf', // .pdf
                    'text/plain', // .txt
                    'application/rtf', // .rtf
                    'application/vnd.apple.pages', // .pages
                    /* Agregar más tipos de texto según sea necesario */
                ];

                if (allowedTextTypes.includes(file.type)) {

                    $('#form_add_doc_proy').submit();
                } else {
                    alert('El archivo seleccionado no es un documento válido');
                }
            } else if (input.files.length > 1) {
                alert('Solo seleccionar un archivo');
            } else if (input.files.length < 1) {
                alert('Ningún archivo seleccionado');
            }
        });

        $("#form_add_doc_proy").submit(function (e) {
            e.preventDefault();

            var formData = new FormData(document.getElementById('form_add_doc_proy'));
            formData.append('dato', 'valor');

            $.ajax({
                url: '/proyecto/', type: 'POST', dataType: 'JSON',
                data: formData,
                cache: false, contentType: false, processData: false,
                success: function (res) { //una vez que el archivo recibe el request lo procesa y lo devuelve
                    console.log('success: ', res);
                    if (res && res.value && res.success == 1) {
                        Swal.fire({
                            // showConfirmButton: false, // Oculta el botón de confirmación
                            title: 'Documento Subido', 
                            // text: 'Puede continuar eliminando o agregando', 
                            icon: "success",
                            timer: 3000
                        }).then(function(result) {
                            // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                            location.reload(); // realizar la recarga de la página
                        });
                    }
                    else {
                        appShowResponseError(res && res.message ? res.message : 'No se pudo subir el documento del proyecto.');
                    }
                },
                error: function (res) {
                    console.log(res.responseText);
                    console.log(res);
                    appShowAjaxError(res, 'No se pudo subir el documento del proyecto.');
                }
            });

        });

        $('.entrar').click(function (event) {

            var id = $(this).attr('id');

            appGo('/verproyecto/' + id + '/');
        });

        // $('.eliminar_material').click(function (event)
        // {
        //     event.preventDefault();

        //     // Mostrar SweetAlert con la confirmación
        //     Swal.fire({
        //         title: '¿Confirma que desea eliminarMaterial?',
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonText: 'Sí, eliminar',
        //         cancelButtonText: 'Cancelar'
        //     }).then((result) => {

        //         if (result.isConfirmed) {

        //             $.ajax({

        //                 url: '/material/',
        //                 type: 'POST',
        //                 dataType: 'json',
        //                 data: {
        //                     'id' : $(this).attr('id'),
        //                     'accion' : 'eliminar',
        //                 },

        //                 success: function (res) {

        //                     console.log('success: ', res);

        //                     if (res && res.value && res.success == 1) {

        //                         Swal.fire({
        //                             // showConfirmButton: false, // Oculta el botón de confirmación
        //                             title: 'Material Eliminado con Éxito',
        //                             // text: 'Puede continuar eliminando o agregando',
        //                             icon: "success",
        //                             timer: 3000
        //                         }).then(function(result) {
        //                             // Cuando el usuario hace clic en "Aceptar" en el diálogo,
        //                             location.reload(); // realizar la recarga de la página
        //                         })

        //                     }
        //                     else {

        //                         Swal.fire({
        //                             // showConfirmButton: false, // Oculta el botón de confirmación
        //                             title: 'Error',
        //                             text: 'Inténtelo Nuevamente',
        //                             icon: "error",
        //                             // timer: 3000 // Tiempo en milisegundos (3 segundos)
        //                         }),

        //                             setTimeout(function() {
        //                                 location.reload();
        //                             }, 3000); // 3000 milisegundos = 3 segundos

        //                     }

        //                 },

        //                 error: function (res) {

        //                     console.log('error: ', res);

        //                     Swal.fire({
        //                         // showConfirmButton: false, // Oculta el botón de confirmación
        //                         title: 'Error',
        //                         text: 'Inténtelo Nuevamente',
        //                         icon: "error",
        //                         // timer: 3000 // Tiempo en milisegundos (3 segundos)
        //                     }),

        //                         setTimeout(function() {
        //                             location.reload();
        //                         }, 3000); // 3000 milisegundos = 3 segundos

        //                 }

        //             });
        //         }

        //     });


        // });

        //////inserto  grupos

        $(function () {
            $("#nuevoGrupo").on("submit", function (e)
            {
                // alert('boton presionado');
                e.preventDefault();
                $('#ErroresRegistro').html('');

                let proyecto =  $("#idProyecto").val();
                // Obtenemos los datos del formulario
                var f = $(this);
                var formData = new FormData(document.getElementById("nuevoGrupo"));
                formData.append("accion", 'guardoGrupo');
                formData.append("proyecto", proyecto);
            

                $.ajax({
                    url: "/nuevoProy",
                    type: "post",
                    dataType: "json",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $(".loader").show();
                        appSetStatusMessage('#ErroresRegistro', 'primary', 'Un momento, estamos creando el grupo');
                    },
                    success: function (response) {

                        if(response.success == 1){
                            Swal.fire(
                                response.message,
                                'Presiona para volver al proyectos',
                                'success'

                            )

                            $(".loader").hide();
                            appSetStatusMessage('#ErroresRegistro', 'success', 'Grupo creado con éxito...');
                            appReload();
                        }else{
                            Swal.fire(
                                response.message,
                                'Presiona para volver al master de proyecto',
                                'error'

                            )
                            $(".loader").hide();
                            appSetStatusMessage('#ErroresRegistro', 'warning', response.message || 'Ingreso erróneo...');
                        }




                    }
                    ,
                    error: function (res) {
                        $(".loader").hide();
                        appSetStatusMessage('#ErroresRegistro', 'danger', 'No se pudo crear el grupo.');
                        appShowAjaxError(res, 'No se pudo crear el grupo.');
                    }
                })

            })

        });

        //////inserto  grupos

        $(function () {
            $("#nuevaAsignacion").on("submit", function (e)
            {
                // alert('boton presionado');
                e.preventDefault();
                $('#ErroresRegistro').html('');

                //let proyecto =  $("#idProyecto").val();
                // Obtenemos los datos del formulario
                var f = $(this);
                var formData = new FormData(document.getElementById("nuevaAsignacion"));
                formData.append("accion", 'guardoAsignacion');
                //formData.append("proyecto", proyecto);
            

                $.ajax({
                    url: "/nuevoProy",
                    type: "post",
                    dataType: "json",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $(".loader").show();
                        appSetStatusMessage('#ErroresRegistro', 'primary', 'Un momento, estamos creando la asignación');
                    },
                    success: function (response) {

                        if(response.success == 1){
                            Swal.fire(
                                response.message,
                                'Presiona para volver al proyectos',
                                'success'

                            )

                            $(".loader").hide();
                            appSetStatusMessage('#ErroresRegistro', 'success', 'Asignación creada con éxito...');
                            appReload();
                        }else{
                            Swal.fire(
                                response.message,
                                'Presiona para volver al master de proyecto',
                                'error'

                            )
                            $(".loader").hide();
                            appSetStatusMessage('#ErroresRegistro', 'warning', response.message || 'Ingreso erróneo...');
                        }




                    }
                    ,
                    error: function (res) {
                        $(".loader").hide();
                        appSetStatusMessage('#ErroresRegistro', 'danger', 'No se pudo crear la asignación.');
                        appShowAjaxError(res, 'No se pudo crear la asignación.');
                    }
                })

            })

        });

        $("#form_add_pro").on("submit", function (e)
        {
            // alert('boton presionado');
            e.preventDefault();
            $('#ErroresRegistro').html('');
                                    
            var formData = new FormData(document.getElementById('form_add_pro'));
            formData.append('accion', 'add_pro');

            $.ajax({
                url: '/proceso/',
                type: 'POST',
                dataType: 'JSON',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".loader").show();
                    appSetStatusMessage('#ErroresRegistro', 'primary', 'Creando el proceso...');
                },
                success: function (res) {

                    console.log('success: ', res.responseText);
                    console.log('success: ', res);

                    $(".loader").hide();
                    appSetStatusMessage('#ErroresRegistro', 'success', 'Proceso creado correctamente');
                    appReload();
                },
                error: function (res) {
                    console.log('error: ', res.responseText);
                    console.log('error: ', res);

                    $(".loader").hide();
                    appSetStatusMessage('#ErroresRegistro', 'danger', 'No se pudo crear el proceso.');
                    appShowAjaxError(res, 'No se pudo crear el proceso.');
                }
            })
        });

        // Ir al Proceso
        $('.show_pro').click(function (e) 
        {
            e.preventDefault();

            appGo('/proceso/' + $(this).prop('id') + '/');
        });

        // $('.del_pro').click(function (e) 
        // {
        //     e.preventDefault();

        //     //
        // });

        var typingTimer2; // Variable para controlar el retraso entre pulsaciones de teclado
        var doneTypingInterval2 = 10; // Tiempo en milisegundos (ms) para considerar que el usuario ha terminado de escribir
        $('#bus_ped_item_mat').on('input', function() {
            clearTimeout(typingTimer2); // Borra el temporizador anterior

            var query = $(this).val().trim();
            if (query === '') {
                $('#id_item').val('');
                $('#des_mat').val('');
                $('#uni').val('');
                $('#stock').val('');
                return;
            }

            // console.log(query, $('#id_bod').val());

            typingTimer2 = setTimeout(function() {
                // Realiza la búsqueda y muestra las opciones cuando el usuario deja de escribir
                $.ajax({
                    url: '/proyecto/',
                    method: 'POST',
                    data: { accion: 'get_items', item: query, id_bod: $('#id_bod').val() },
                    dataType: 'json',
                    success: function(res) {

                        console.log('success: ', res);

                        if (res && res.length > 0) {
                            var options = [];

                            res.forEach(function(item) {
                                options.push(item.item);
                            });

                            // Ahora options contiene las opciones basadas en los resultados de la base de datos
                            // console.log('options: ', options);

                            $('#id_item').val(res[0].id_item);
                            $('#des_mat').val(res[0].des.trim());
                            $('#uni').val(res[0].uni.trim());
                            $('#stock').val(res[0].stock);

                            function showOptions(query) {
                                var optionsList = $('#list_item_proy');
                                optionsList.empty();

                                options.forEach(function(option) {
                                var optionText = option; // Inicialmente, solo muestra el ítem
                                res.forEach(function(item) {
                                    if (item.item === option) {
                                        // Si se encuentra una coincidencia en la base de datos, agrega descripción y unidad
                                        optionText += 
                                            (item.des.trim() != '' ? ' - ' + item.des : '') + 
                                            (item.uni.trim() != '' ? ' - ' + item.uni : '') + 
                                            ' - ' + item.stock;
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
                            var input = $('#search_ped_item');
                            var optionsList = $('#list_item_proy');

                            // Verifica si el clic se realizó fuera del input y de la lista
                            if ((!input.is(e.target) && !optionsList.is(e.target) 
                                && optionsList.has(e.target).length === 0) 
                                    || $('#search_ped_item').val() == '') {
                                optionsList.addClass('d-none'); // Oculta la lista si se hizo clic afuera
                            }
                            });

                            $('#list_item_proy').on('click', 'li', function() {

                            var selectedOption = $(this).text().split(' - ')[0].trim(); // Extrae solo el ítem
                            $('#search_ped_item').val(selectedOption);
                            // var selectedOption = $(this).text();
                            // $('#search_item').val(selectedOption);

                            $('#bus_ped_item_mat').val(selectedOption);
                            $('#bus_ped_item_mat').trigger('input');

                            $('#list_item_proy').addClass('d-none');
                            });
                            
                        } else {
                            $('#id_item').val('');
                            $('#des_mat').val('');
                            $('#uni').val('');
                            $('#stock').val('');
                        }
                    },
                    error: function(res) {
                        console.log('error: ', res.responseText);
                        console.log('error: ', res);
                    }
                });
            }, doneTypingInterval2);
        });

        $("#form_ped_mat").on("submit", function (e)
        {
            e.preventDefault();
                                    
            // var formData = new FormData(document.getElementById('form_add_pro'));
            // formData.append('accion', 'add_pro');

            $.ajax({
                url: '/proyecto/', type: 'POST', dataType: 'JSON',
                data: { 
                    accion: 'reg_ped_mat', 
                    id_proy: $('#form_ped_mat #id_proy').val(), 
                    id_item: $('#form_ped_mat #id_item').val() 
                },
                // data: formData,
                // cache: false, contentType: false, processData: false,
                success: function (res) {

                    console.log('success: ', res.responseText);
                    console.log('success: ', res);

                    Swal.fire({
                        // showConfirmButton: false, // Oculta el botón de confirmación
                        title: 'Pedido de Material Registrado', 
                        // text: 'Puede continuar eliminando o agregando', 
                        icon: "success",
                        timer: 3000
                    }).then(function(result) {
                        // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                        location.reload(); // realizar la recarga de la página
                    });
                },
                error: function (res) {
                    console.log('error: ', res.responseText);
                    console.log('error: ', res);

                    appShowAjaxError(res, 'No se pudo registrar el pedido de material.');
                }
            })
        });

        // Limpiar formulario
        $("#form_part #lim_form_part").click(function (e) 
        {
            e.preventDefault();
            $('#form_part')[0].reset();
        });

        $("#form_part #upd_part").addClass('d-none');
        $("#form_part #add_part").removeClass('d-none');

        // add_part & upd_part 'Partidas'
        $("#form_part").on("submit", function (e)
        {
            e.preventDefault();

            let accion =  $("#form_part #accion").val();
            // Obtenemos los datos del formulario
            // var f = $(this);

            if (accion == 'add_part') {

                var formData = new FormData(document.getElementById("form_part"));
                // formData.append("accion", accion);

                $.ajax({
                    url: "/partidas/",
                    type: "post",
                    dataType: "json",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function (res) {
    
                        console.log('success: ', res.responseText);
                        console.log('success: ', res);
    
                        Swal.fire({
                            // showConfirmButton: false, // Oculta el botón de confirmación
                            title: 'Partida Registrada', 
                            // text: 'Puede continuar eliminando o agregando', 
                            icon: "success",
                            timer: 3000
                        }).then(function(result) {
                            // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                            location.reload(); // realizar la recarga de la página
                        });
                    },
                    error: function (res) {
                        console.log('error: ', res.responseText);
                        console.log('error: ', res);

                        appShowAjaxError(res, 'No se pudo registrar la partida.');
                    }
                })
            }

            if (accion == 'upd_part') {

                var formData = new FormData(document.getElementById("form_part"));
                // formData.append("accion", accion);

                $.ajax({
                    url: "/partidas/",
                    type: "post",
                    dataType: "json",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function (res) {

                        console.log('success: ', res.responseText);
                        console.log('success: ', res);

                        Swal.fire({
                            // showConfirmButton: false, // Oculta el botón de confirmación
                            title: 'Partida Actualizada', 
                            // text: 'Puede continuar eliminando o agregando', 
                            icon: "success",
                            timer: 3000
                        }).then(function(result) {
                            // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                            location.reload(); // realizar la recarga de la página
                        });
                    },
                    error: function (res) {
                        console.log('error: ', res.responseText);
                        console.log('error: ', res);

                        appShowAjaxError(res, 'No se pudo actualizar la partida.');
                    }
                })
            }
        });

        $(".edit_part").click(function (e) {

            e.preventDefault();

            $("#form_part #add_part").addClass('d-none');
            $("#form_part #upd_part").removeClass('d-none');

            $.ajax({
                url: '/partidas/',
                type: 'POST',
                dataType: 'JSON',
                data: { id_part: $(this).prop('id'), accion: 'edit_part'},
                success: function (data) {

                    console.log(data);

                    $("#form_part #id_part").val(data.id);
                    $("#form_part #code").val(data.codigo);
                    $("#form_part #name").val(data.nombre);

                    $("#form_part #accion").val('upd_part');

                },
                error: function (data) {
                    console.log(data);
                }
            });

        });

        $(".del_part").click(function (e) 
        {
            e.preventDefault();

            // Mostrar SweetAlert con la confirmación
            Swal.fire({
                title: '¿Confirma que desea eliminar la Partida?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                
                if (result.isConfirmed) {
                
                    $.ajax({
                
                        url: '/partidas/',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            accion : 'del_part',
                            id_part : $(this).prop('id'), 
                        },
                
                        success: function (res) {
                
                        console.log('success: ', res);
                
                        if (res && res.value && res.success == 1) {

                            Swal.fire({
                            // showConfirmButton: false, // Oculta el botón de confirmación
                            title: 'Partida Eliminada con Éxito', 
                            // text: 'Puede continuar eliminando o agregando', 
                            icon: "success",
                            timer: 3000
                            }).then(function(result) {
                            // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                            location.reload(); // realizar la recarga de la página
                            })
                
                        }
                        else {

                            appShowResponseError(res && res.message ? res.message : 'No se pudo eliminar la partida.');
                            
                        }
            
                        },
                        
                        error: function (res) {
                
                        console.log('error: ', res);

                        appShowAjaxError(res, 'No se pudo eliminar la partida.');
                
                        }
                        
                    });
                }
                
            });
        });

    });

</script>

<style>

    /* #search_item {
        z-index: 1;
    } */

    #list_item_proy {
        position: absolute;
        /* display: block; */
        z-index: 1;
        font-size: 14px;
        max-height: 175%;
        overflow-y: scroll;
    }

    #list_item_proy li:hover {
        color: white;
        background-color: #3384FF;
    }

    /* #list_mat_proy {
        position: relative;
        display: inline-block;
    } */

</style>