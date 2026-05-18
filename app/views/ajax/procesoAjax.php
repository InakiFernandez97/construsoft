<script>

    $(document).ready(function() {

        $('#des_bod_pro_action').text('Seleccionar un Ítem para Consumir Stock');
        $('#btn_add_pro_mat').click(function (e)
        {
            e.preventDefault();
            $('.mod_mat_pro_bod').addClass('invisible');
            $('#des_bod_pro_action').text('Ingresar Ítem y Stock para Añadir Material');
        });
        $('#btn_con_pro_stock').click(function (e)
        {
            e.preventDefault();
            $('.mod_mat_pro_bod').removeClass('invisible');
            $('#des_bod_pro_action').text('Seleccionar un Ítem para Consumir Stock');
        });

        // Cuando se hace clic en el input, mostrar la lista
        $('#form_av_pro #prog').click(function() {

            $('#list_prog').removeClass('d-none');
            event.stopPropagation(); // Evita que el clic se propague al documento
        });
        // Cuando se escribe en el input, mostrar la lista
        $('#form_av_pro #prog').on('input', function() {
            $('#list_prog').removeClass('d-none');
        });
        // Cuando se hace clic fuera del input o la lista, ocultar la lista
        $(document).click(function() {
            $('#list_prog').addClass('d-none');
        });
        // Evitar que los clics en la lista se cierren automáticamente
        $('#list_prog').click(function(event) {
            event.stopPropagation(); // Evita que el clic se propague al documento
        });
        // Manejar la selección de elementos de la lista
        $('#list_prog li').click(function() {
            var textoSeleccionado = $(this).text();
            $('#form_av_pro #prog').val(textoSeleccionado);
            $('#list_prog').addClass('d-none');
            $('#list_prog').trigger('input');
        });

        $('#form_av_pro').on('submit', function (e)
        {
            e.preventDefault();

            var prog = parseInt($('#form_av_pro #prog').val());

            if (!prog || prog == '') {
                // $(location).attr('href', '/bodega/' + $('#id_bodega').val() + '/');
                alert('Ingrese un valor para actualizar el avance');
            }
            else {

                var av_pro = parseInt($('#form_av_pro #av_pro').val());
                var prog_pro = parseInt($('#form_av_pro #prog_pro').val());

                if ((!av_pro || av_pro == '') || (!prog_pro || prog_pro == '')) {
                    location.reload();
                }

                if (prog < 1) {
                    alert('El valor debe ser mayor a 0');
                }

                if (prog > 100) {
                    alert('El valor debe ser menor o igual a 100');
                }

                if ((prog < av_pro || prog == av_pro) && prog > 0) {
                    alert('El valor debe ser mayor al real');
                }

                if (prog > av_pro && prog < 101) {

                    $.ajax({
                        url: '/proceso/', type: 'POST', dataType: 'JSON',
                        data: { 
                            'accion': 'upd_av_pro', 
                            'id_pd': $('#form_av_pro #id_pd').val(), 
                            'prog': $('#form_av_pro #prog').val() 
                        },
                        // cache: false, contentType: false, processData: false,

                        success: function (res) { //una vez que el archivo recibe el request lo procesa y lo devuelve

                            console.log('success: ', res);

                            if (res && res.value && res.success == 1) {

                                Swal.fire({
                                    // showConfirmButton: false, // Oculta el botón de confirmación
                                    title: 'Proceso Actualizado', 
                                    // text: 'Puede continuar eliminando o agregando', 
                                    icon: "success",
                                    timer: 3000
                                }).then(function(result) {
                                    // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                                    location.reload(); // realizar la recarga de la página
                                });
                            }
                            else {

                                Swal.fire({
                                    // showConfirmButton: false, // Oculta el botón de confirmación
                                    title: 'Error', 
                                    text: 'Inténtelo Nuevamente', 
                                    icon: "error",
                                    // timer: 3000 // Tiempo en milisegundos (3 segundos)
                                }),setTimeout(function() {
                                    location.reload();
                                }, 3000); // 3000 milisegundos = 3 segundos
                            
                            }

                        },

                        error: function (res) {

                            console.log(res.responseText);
                            console.log(res);

                            Swal.fire({
                                // showConfirmButton: false, // Oculta el botón de confirmación
                                title: 'Error', 
                                text: 'Inténtelo Nuevamente', 
                                icon: "error",
                                // timer: 3000 // Tiempo en milisegundos (3 segundos)
                            }),setTimeout(function() {
                                location.reload();
                            }, 3000); // 3000 milisegundos = 3 segundos

                        }
                    });

                }

            }

        });

        $('#form_add_mat_pro #bus_item_mat_pro').tooltip({ container: 'body', placement: 'left' });

        var typingTimer; // Variable para controlar el retraso entre pulsaciones de teclado
        var doneTypingInterval = 10; // Tiempo en milisegundos (ms) para considerar que el usuario ha terminado de escribir
        $('#form_add_mat_pro #bus_item_mat_pro').on('input', function() {

            clearTimeout(typingTimer); // Borra el temporizador anterior

            var query = $(this).val().trim();
            if (query === '') {
                $('#id_item').val('');
                // $('#bus_item_mat_pro').val('');
                $('#des').val('');
                $('#uni').val('');
                $('#stock').val(1);
                return;
            }

            // console.log(query);

            typingTimer = setTimeout(function() {

                // Realiza la búsqueda y muestra las opciones cuando el usuario deja de escribir
                $.ajax({
                    url: '/proyecto/',
                    method: 'POST',
                    data: { 'accion': 'get_items_pro', 
                        'id_bod': $('#form_add_mat_pro #id_bod').val(), 
                        'id_pd': $('#form_add_mat_pro #id_pd').val(), 
                        'item': query },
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

                            $('#form_add_mat_pro #id_item').val(res[0].id_item);
                            $('#bus_item_mat_pro').val(res[0].item.trim());
                            // Despende del evento click y del trigger 'input' para ser reconocido por el evento 'submit'
                            $('#form_add_mat_pro #des').val(res[0].des.trim());
                            $('#form_add_mat_pro #uni').val(res[0].uni.trim());

                            $('#form_add_mat_pro #stock').val() == 0 ? $('#form_add_mat_pro #stock').val(0) : $('#form_add_mat_pro #stock').val(1);

                            // $('#stock').attr('max', parseInt(res[0].stock));
                            var stock_item = parseInt(res[0].stock);
                            var stock_max_item = parseInt($('#form_add_mat_pro #stock').attr('max'));
                            stock_max_item > 0 ? $('#form_add_mat_pro #stock').attr('max', stock_item) : $('#form_add_mat_pro #stock').attr('max', 1);

                            // $('#bus_item_mat_pro').trigger('input');

                            // var stock_max_item = parseInt($('#stock').attr('max'));
                            // var stock_item = parseInt(res[0].stock);
                            // stock_max_item > 0 ? stock_max_item = stock_item : stock_max_item = 1;
                            // stock_max_item == 0 ? stock_max_item = 1 : stock_max_item = stock_item;

                            // console.log(res[0]);

                            function showOptions(query) {
                                var optionsList = $('#form_add_mat_pro #list_item_pro');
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
                                var input = $('#form_add_mat_pro #search_item_pro');
                                var optionsList = $('#list_item_pro');

                                // Verifica si el clic se realizó fuera del input y de la lista
                                if (!input.is(e.target) && !optionsList.is(e.target) 
                                    && optionsList.has(e.target).length === 0 
                                        || $('#form_add_mat_pro #search_item_pro').val() == '') {
                                    optionsList.addClass('d-none'); // Oculta la lista si se hizo clic afuera
                                }
                            });

                            $('#form_add_mat_pro #list_item_pro').on('click', 'li', function() {

                                var selectedOption = $(this).text().split(' - ')[0].trim(); // Extrae solo el ítem
                                $('#form_add_mat_pro #search_item_pro').val(selectedOption);
                                // var selectedOption = $(this).text();
                                // $('#search_item').val(selectedOption);

                                $('#form_add_mat_pro #bus_item_mat_pro').val(selectedOption);
                                $('#form_add_mat_pro #bus_item_mat_pro').trigger('input');

                                $('#form_add_mat_pro #list_item_pro').addClass('d-none');
                            });
                            
                        } else {
                            $('#form_add_mat_pro #id_item').val('');
                            // $('#bus_item_mat_pro').val('');
                            $('#form_add_mat_pro #des').val('');
                            $('#form_add_mat_pro #uni').val('');
                            $('#form_add_mat_pro #stock').val(1);
                        }
                    },
                    error: function(res) {
                        console.log('error: ', res.responseText);
                        console.log('error: ', res);
                    }
                });

            }, doneTypingInterval);
        });

        $('#btn_add_mat_pro').on('click', function() {
            event.preventDefault();
            $('#bus_item_mat_pro').trigger('input');
            $('#form_add_mat_pro').submit();
        });

        $("#form_add_mat_pro").on("submit", function (e)
        {
            // alert('boton presionado');
            e.preventDefault();

            $('#ErroresRegistro').html('');

            if (!$('#form_add_mat_pro #bus_item_mat_pro').val() || $('#form_add_mat_pro #bus_item_mat_pro').val() == '') {
                alert('Ingresar Ítem');
                // console.log('Ingresar y Seleccionar Ítem de la Lista Desplegada para Añadir Material');
            }
            else {

                var stock = $('#form_add_mat_pro #stock').val();

                if (!stock || stock == '') {
                    alert('Ingresar un Stock');
                }

                if (stock < 1) {
                    alert('El Stock debe ser Mayor o Igual a 1');
                }

                if (stock && stock > 0) {

                    // console.log('here');

                    // if ($('#search_item_pro').val() != $('#bus_item_mat_pro').val()) {
                        // alert('Seleccionar un Ítem de la Lista');
                        // console.log('Seleccionar un Ítem de la Lista');
                    // }

                    $.ajax({
                        url: '/proceso/', type: 'POST', dataType: 'JSON', 
                        data: { accion: 'get_stock_item_bod', 
                            id_bod: $('#form_add_mat_pro #id_bod').val(), 
                            id_item: $('#form_add_mat_pro #id_item').val() },
                        // cache: false, contentType: false, processData: false,
                        success: function (res) {
                            console.log('success: ', res.responseText);
                            console.log('success: ', res);

                            var stock_item = parseInt(res['stock']);
                            var stock_max = parseInt($('#form_add_mat_pro #stock').attr('max'));
                            var stock = parseInt($('#form_add_mat_pro #stock').val());

                            // if (!stock_item || stock_item == '') {
                            //     alert('Ítem no válido');
                            // }

                            if (stock_item < 0) {
                                alert('Error. Intentar de nuevo.');
                            }

                            if (stock_item == 0) {
                                alert('Material sin Stock en Bodega');
                            }

                            if (stock_item > 0) {

                                if (stock_item < stock) {
                                    alert('El Stock debe ser Menor o Igual a ' + stock_max);
                                }
                                
                                if (stock <= stock_item && stock > 0) {
                                    
                                    var formData = new FormData(document.getElementById('form_add_mat_pro'));
                                    formData.append('accion', 'add_mat_bod_pro');
        
                                    $.ajax({
                                        url: "/proyecto/",
                                        type: "post",
                                        dataType: "json",
                                        data: formData,
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        // beforeSend: function() {
                                            // $(".loader").show();
                                            // $('#ErroresRegistro').html('<div class="alert alert-primary" role="alert">Añadiendo el Material ...</div>');
                                        // },
                                        success: function (res) {
                        
                                            console.log('success: ', res.responseText);
                                            console.log('success: ', res);
                    
                                            // $(".loader").hide();
                                            // $('#ErroresRegistro').html('<div class="alert alert-success" role="alert">Material Añadido Correctamente</div>');
                                            // location.reload();

                                            Swal.fire({
                                                    // showConfirmButton: false, // Oculta el botón de confirmación
                                                    title: 'Material Añadido Correctamente', 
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
                    
                                            // $(".loader").hide();
                                            // $('#ErroresRegistro').html('<div class="alert alert-warning" role="alert">Error. Inténtelo Nuevamente.</div>');
                                            // location.reload();

                                            Swal.fire({
                                                // showConfirmButton: false, // Oculta el botón de confirmación
                                                title: 'Error', 
                                                text: 'Inténtelo Nuevamente', 
                                                icon: "error",
                                                // timer: 3000 // Tiempo en milisegundos (3 segundos)
                                            }),

                                            setTimeout(function() {
                                                location.reload();
                                            }, 3000); // 3000 milisegundos = 3 segundos
                                        }
                                    })
    
                                }
                                
                            }
                        },                    
                        error: function (res) {
                            console.log('error: ', res.responseText);
                            console.log('error: ', res);

                            //
                        }
                    });
                }
            }
        });

        // Cuando se hace clic en el input, mostrar la lista
        $('#form_add_mat_pro #stock').click(function() {

            $('#list_stock_mat_pro').removeClass('d-none');
            // $('#list_stock_mat_pro').show();
            event.stopPropagation(); // Evita que el clic se propague al documento

            // $('#stock_test').text($('#stock').attr('max'));

        });
        // Cuando se escribe en el input, mostrar la lista
        $('#form_add_mat_pro #stock').on('input', function() {
            $('#list_stock_mat_pro').removeClass('d-none');
            // $('#list_stock_mat_pro').show();
        });
        // Cuando se hace clic fuera del input o la lista, ocultar la lista
        $(document).click(function() {
            $('#list_stock_mat_pro').addClass('d-none');
            // $('#list_stock_mat_pro').hide();
        });
        // Evitar que los clics en la lista se cierren automáticamente
        $('#list_stock_mat_pro').click(function(event) {
            event.stopPropagation(); // Evita que el clic se propague al documento
        });
        // Manejar la selección de elementos de la lista
        $('#list_stock_mat_pro li').click(function() {
            var textoSeleccionado = $(this).text();
            $('#form_add_mat_pro #stock').val(textoSeleccionado);
            // console.log('Valor asignado: ' + textoSeleccionado);
            $('#list_stock_mat_pro').addClass('d-none');
            // $('#list_stock_mat_pro').hide();
            $('#list_stock_mat_pro').trigger('input');

            // console.log($(this).text(), $(this).val(), $(this));
        });

        $('.mod_mat_pro_bod').click(function (event) {

            event.preventDefault();

            $.ajax({
                url: '/proceso/',
                type: 'POST',
                dataType: 'json',
                data: { id_bp: $(this).prop("id"), accion: 'mod_mat_pro_bod'},
                success: function (data) {

                    // console.log(data);

                    var id_bp = data.id_bp;
                    var id_item = data.id_item;
                    var uni = data.uni.trim();
                    var item = data.item.trim();
                    var des = data.des.trim();
                    var stock = data.stock;

                    $('#form_con_mat_pro #id_bp').val(id_bp);
                    $('#form_con_mat_pro #id_item').val(id_item);
                    $('#form_con_mat_pro #item').val(item);
                    $('#form_con_mat_pro #des').val(des);
                    $('#form_con_mat_pro #uni').val(uni);
                    $('#form_con_mat_pro #stock').val(1);

                    // $('#form_con_mat_pro #stock').val() == 0 ? $('#form_con_mat_pro #stock').val(0) : $('#form_con_mat_pro #stock').val(1);

                    // $('#form_con_mat_pro #stock').attr('max', stock);

                    // var stock_item = stock; // parseInt(stock);
                    // var stock_max_item = $('#form_con_mat_pro #stock').attr('max'); // parseInt($('#form_con_mat_pro #stock').attr('max'));
                    stock > 0 ? $('#form_con_mat_pro #stock').attr('max', stock) : $('#form_con_mat_pro #stock').attr('max', 1);

                },
                error: function (res) {

                    console.log(res.responseText);
                    console.log(res);
                }
            });
        });

        $('#form_con_mat_pro').on('submit', function (e)
        {
            e.preventDefault();

            if (!$('#form_con_mat_pro #id_bp').val() || $('#form_con_mat_pro #id_bp').val() == '') {
                // $(location).attr('href', '/bodega/' + $('#id_bodega').val() + '/');
                alert('Seleccione un Ítem para Consumir Stock');
            }
            else {

                var stock = $('#form_con_mat_pro #stock').val();

                if (!stock || stock == '') {
                    alert('Ingresar un Stock');
                }

                if (stock < 1) {
                    alert('El Stock debe ser Igual o Mayor a 1');
                }

                if (stock && stock > 0) {

                    $.ajax({
                        url: '/proceso/', type: 'POST', dataType: 'JSON', 
                        data: { accion: 'get_stock_item_bod_pro', 
                            id_bp: $('#form_con_mat_pro #id_bp').val(), 
                            id_item: $('#form_con_mat_pro #id_item').val() },
                        // cache: false, contentType: false, processData: false,
                        success: function (res) {
                            console.log('success: ', res.responseText);
                            console.log('success: ', res);

                            var stock_item = parseInt(res['stock']);
                            var stock_max = parseInt($('#form_con_mat_pro #stock').attr('max'));
                            var stock = parseInt($('#form_con_mat_pro #stock').val());

                            // if (!stock_item || stock_item == '') {
                            //     alert('Ítem no válido');
                            // }

                            if (stock_item < 0) {
                                alert('Error. Intentar de nuevo.');
                            }

                            if (stock_item == 0) {
                                alert('Material sin Stock.');
                            }

                            if (stock_item > 0) {

                                if (stock_item < stock) {
                                    alert('El Stock debe ser Igual o Menor a ' + stock_max);
                                }

                                if (stock <= stock_item && stock > 0) {

                                    var formData = new FormData(document.getElementById('form_con_mat_pro'));
                                    formData.append('accion', 'con_mat_pro_bod');

                                    $.ajax({
                                        url: '/proceso/',
                                        type: 'POST',
                                        dataType: 'json',
                                        data: formData,
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        // beforeSend: function() {
                                        //     $(".loader").show();
                                        //     $('#ErroresRegistro').html('<div class="alert alert-primary" role="alert">un momento estamos guardando el Material</div>');
                                        // },
                                        success: function (res) { //una vez que el archivo recibe el request lo procesa y lo devuelve
                                    
                                            console.log('success: ', res);

                                            if (res && res.value && res.success == 1) {
                                            
                                                Swal.fire({
                                                    // showConfirmButton: false, // Oculta el botón de confirmación
                                                    title: 'Stock Consumido con Éxito', 
                                                    // text: 'Puede continuar eliminando o agregando', 
                                                    icon: "success",
                                                    timer: 3000
                                                }).then(function(result) {
                                                    // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                                                    location.reload(); // realizar la recarga de la página
                                                });
                                            }
                                            else {

                                                Swal.fire({
                                                    // showConfirmButton: false, // Oculta el botón de confirmación
                                                    title: 'Error', 
                                                    text: 'Inténtelo Nuevamente', 
                                                    icon: "error",
                                                    // timer: 3000 // Tiempo en milisegundos (3 segundos)
                                                }),

                                                setTimeout(function() {
                                                    location.reload();
                                                }, 3000); // 3000 milisegundos = 3 segundos
                                            
                                            }

                                        },

                                        error: function (res) {

                                            console.log(res.responseText);
                                            console.log(res);

                                            Swal.fire({
                                                // showConfirmButton: false, // Oculta el botón de confirmación
                                                title: 'Error', 
                                                text: 'Inténtelo Nuevamente', 
                                                icon: "error",
                                                // timer: 3000 // Tiempo en milisegundos (3 segundos)
                                            }),

                                            setTimeout(function() {
                                                location.reload();
                                            }, 3000); // 3000 milisegundos = 3 segundos

                                        }
                                    });

                                }

                            }
                        },                    
                        error: function (res) {
                            console.log('error: ', res.responseText);
                            console.log('error: ', res);

                            //
                        }
                    });

                }
            }

        });

        // Cuando se hace clic en el input, mostrar la lista
        $('#form_con_mat_pro #stock').click(function() {

            $('#list_stock_con_mat_pro').removeClass('d-none');
            event.stopPropagation(); // Evita que el clic se propague al documento
        });
        // Cuando se escribe en el input, mostrar la lista
        $('#form_con_mat_pro #stock').on('input', function() {
            $('#list_stock_con_mat_pro').removeClass('d-none');
        });
        // Cuando se hace clic fuera del input o la lista, ocultar la lista
        $(document).click(function() {
            $('#list_stock_con_mat_pro').addClass('d-none');
        });
        // Evitar que los clics en la lista se cierren automáticamente
        $('#list_stock_con_mat_pro').click(function(event) {
            event.stopPropagation(); // Evita que el clic se propague al documento
        });
        // Manejar la selección de elementos de la lista
        $('#list_stock_con_mat_pro li').click(function() {
            var textoSeleccionado = $(this).text();
            $('#form_con_mat_pro #stock').val(textoSeleccionado);
            $('#list_stock_con_mat_pro').addClass('d-none');
            $('#list_stock_con_mat_pro').trigger('input');

            // console.log($(this).text(), $(this).val(), $(this));
        });

    });

</script>

<style>

    #list_item_pro {
        position: absolute;
        /* display: block; */
        z-index: 1;
        font-size: 14px;
        max-height: 175%;
        overflow-y: scroll;
    }

    #list_prog li:hover {
        color: white;
        background-color: #3384FF;
    }

    #list_prog {
        position: absolute;
        z-index: 1;
        font-size: 14px;
        /* width: 100%; */
        /* max-width: 100%; */
        max-height: 210%;
        overflow-y: scroll;
    }

    #list_prog li {
        padding: 5px;
        cursor: pointer;
    }

    #list_stock_mat_pro li:hover {
        background-color: #f0f0f0;
    }

    #list_stock_mat_pro {
        position: absolute;
        z-index: 1;
        font-size: 14px;
        /* width: 100%; */
        /* max-width: 100%; */
        max-height: 210%;
        overflow-y: scroll;
    }

    #list_stock_mat_pro li {
        padding: 5px;
        cursor: pointer;
    }

    #list_stock_mat_pro li:hover {
        background-color: #f0f0f0;
    }

    #list_stock_con_mat_pro {
        position: absolute;
        z-index: 1;
        font-size: 14px;
        /* width: 100%; */
        /* max-width: 100%; */
        max-height: 210%;
        overflow-y: scroll;
    }

    #list_stock_con_mat_pro li {
        padding: 5px;
        cursor: pointer;
    }

    #list_stock_con_mat_pro li:hover {
        background-color: #f0f0f0;
    }

</style>