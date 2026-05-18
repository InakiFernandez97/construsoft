<script>

    $(document).ready(function() {

        // $('#form_add_stock').removeClass('d-none');
        $('#des_bod_action').text('Seleccionar un Ítem para Cargar Stock');

        $('#btn_add_mat').click(function (e)
        {
            e.preventDefault();

            // $('#form_add_stock').addClass('d-none');

            // $('.th_btn_sel_mat').addClass('d-none');
            // $('.td_btn_sel_mat').addClass('d-none');
            $('.mod_mat_bod').addClass('invisible');
            $('#des_bod_action').text('Ingresar Ítem para Añadir Material');

            // $('#form_add_mat').removeClass('d-none');

            // alert('Ingresar y Seleccionar Ítem de la Lista Desplegada para Añadir Material');
        });

        $('#btn_add_stock').click(function (e)
        {
            e.preventDefault();

            // $('#form_add_mat').addClass('d-none');

            // $('.th_btn_sel_mat').removeClass('d-none');
            // $('.td_btn_sel_mat').removeClass('d-none');
            $('.mod_mat_bod').removeClass('invisible');
            $('#des_bod_action').text('Seleccionar un Ítem para Cargar Stock');

            // $('#form_add_stock').removeClass('d-none');

            // alert('Seleccione un Ítem para Cargar Stock');
        });

        $(".loader").hide();
        
        $("#modificarmaterial").hide();

        $("#formMaterial").on("submit", function (e)
        {
            // alert('boton presionado');
            e.preventDefault();

            $('#ErroresRegistro').html('');

            let accion =  $("#tipo").val();
            // Obtenemos los datos del formulario
            var f = $(this);
            var formData = new FormData(document.getElementById("formMaterial"));
            formData.append("accion", accion);

            $.ajax({
                url: "/material/",
                type: "post",
                dataType: "json",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".loader").show();
                    appSetStatusMessage('#ErroresRegistro', 'primary', 'Guardando el material');
                },
                success: function (res) {

                    console.log('success: ', res.responseText);
                    console.log('success: ', res);

                    $(".loader").hide();
                    appSetStatusMessage('#ErroresRegistro', 'success', 'Material guardado correctamente');
                    appReload();
                },
                error: function (res) {
                    console.log('error: ', res.responseText);
                    console.log('error: ', res);

                    $(".loader").hide();
                    appSetStatusMessage('#ErroresRegistro', 'danger', 'No se pudo guardar el material.');
                    appShowAjaxError(res, 'No se pudo guardar el material.');
                }
            })
        });

        $(".loader").hide();

        $("#form_add_mat").on("submit", function (e)
        {
            // alert('boton presionado');
            e.preventDefault();

            $('#ErroresRegistro').html('');

            if (!$('#buscar_item_mat').val() || $('#buscar_item_mat').val() == '') {
                // $(location).attr('href', '/bodega/' + $('#id_bodega').val() + '/');
                alert('Ingresar y Seleccionar Ítem de la Lista Desplegada para Añadir Material');
            }
            else {

                if (!$('#descripcion').val() || $('#descripcion').val() == '') {
                    // $(location).attr('href', '/bodega/' + $('#id_bodega').val() + '/');
                    alert('Ingresar un Ítem Válido');
                }
                else {

                    var formData = new FormData(document.getElementById('form_add_mat'));
                    formData.append('accion', 'add_mat_bod');

                    $.ajax({
                        url: "/bodega/",
                        type: "post",
                        dataType: "json",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        beforeSend: function() {
                            $(".loader").show();
                            appSetStatusMessage('#ErroresRegistro', 'primary', 'Añadiendo el material...');
                        },
                        success: function (res) {

                            console.log('success: ', res.responseText);
                            console.log('success: ', res);

                            if (res && res.success == 1 &&  res.value == 1) {

                                $(".loader").hide();
                                appSetStatusMessage('#ErroresRegistro', 'success', 'Material añadido correctamente');
                                appReload();
                            }

                            if (res && res.success == 0 &&  res.value == 0) {

                                $(".loader").hide();
                                $('#ErroresRegistro').html('');
                                alert('Error. Inténtelo Nuevamente.');
                            }

                            if (res && res.success == 2 && res.count > 0) {
                                $(".loader").hide();
                                $('#ErroresRegistro').html('');
                                // $('#ErroresRegistro').html('<div class="alert alert-warning" role="alert">El Material ya está en la Bodega</div>');
                                alert('Material no se añadió porque ya está en Bodega');
                                // location.reload();
                            }
                        },
                        
                        error: function (res) {
                            console.log('error: ', res.responseText);
                            console.log('error: ', res);

                            $(".loader").hide();
                            appSetStatusMessage('#ErroresRegistro', 'danger', 'No se pudo añadir el material.');
                            appShowAjaxError(res, 'No se pudo añadir el material.');
                        }
                    })

                }
            }
        });

        $(".loader").hide();

        $(".edit_mat").click(function (event) {

            event.preventDefault();
            $("#modificarmaterial").show();
            $("#nuevoMaterial").hide();
            var id = $(this).attr("id");

            var accion = "modificar";

            $.ajax({
                url: '/material/',
                type: 'POST',
                dataType: 'json',
                data: { 'id': id, 'accion': accion},
                success: function (data) {

                    // alert(data.idRespuesta);
                    $('#guardar').hide();
                    $('#mod').show();
                    var medida = data.unidad.trim().toUpperCase();
                    var item = data.item.trim();
                    var des = data.descripcion.trim();

                    // console.log(des.trim() == '' ? '' : des);

                    // $("#medida option[value=" + (medida.trim() == '' ? 0 : medida) + "]").attr("selected", true);
                    $("#medida").val(medida.trim() == '' ? 0 : medida);
                    $("#item").val(item);
                    $("#descripcion").val(des);
                    $("#tipo").val('update');
                    $("#idMaterial").val(data.id);

                }
            });

        });

        $("#limpiarmaterial").click(function (event) {
            // url = "/materiales";
            // $(location).attr('href',url);
            $('#form_add_mat')[0].reset();
            $('#medida').val(0);
        });

        $('.del_mat').click(function (event)
        {
            event.preventDefault();
        
            // Mostrar SweetAlert con la confirmación
            Swal.fire({
                title: '¿Confirma que desea eliminarMaterial?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
        
                        url: '/material/',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            'id' : $(this).attr('id'),
                            'accion' : 'eliminar',
                        },
        
                        success: function (res) {
        
                            console.log('success: ', res.responseText);
                            console.log('success: ', res);
        
                            if (res && res.value && res.success == 1) {
        
                                Swal.fire({
                                    // showConfirmButton: false, // Oculta el botón de confirmación
                                    title: 'Material Eliminado con Éxito',
                                    // text: 'Puede continuar eliminando o agregando',
                                    icon: "success",
                                    timer: 3000
                                }).then(function(result) {
                                    // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                                    location.reload(); // realizar la recarga de la página
                                })
        
                            }
                            else {

                                appShowResponseError(res && res.message ? res.message : 'No se pudo eliminar el material.');
        
                            }
        
                        },
        
                        error: function (res) {
        
                            console.log('error: ', res.responseText);
                            console.log('error: ', res);

                            appShowAjaxError(res, 'No se pudo eliminar el material.');
        
                        }
        
                    });
                }
        
            });
        
        });

        $('.ver_bodega').click(function (e)
        {
            e.preventDefault();
            appGo('/bodega/' + $(this).prop('id') + '/');
        });

        $('.mod_mat_bod').click(function (event) {

            event.preventDefault();

            $.ajax({
                url: '/bodega/',
                type: 'POST',
                dataType: 'json',
                data: { id: $(this).prop("id"), accion: 'mod_mat_bod'},
                success: function (data) {

                    var id_bd = data.id_bd;
                    var id_item = data.id_item;
                    var uni = data.uni.trim();
                    var item = data.item.trim();
                    var des = data.des.trim();
                    // var stock = data.stock;
                    
                    $("#id_bd").val(id_bd);
                    $("#id_item").val(id_item);
                    $("#item").val(item);
                    $("#des").val(des);
                    $("#uni").val(uni);
                    $("#stock").val(1);

                },
                error: function (res) {
    
                    console.log(res.responseText);
                    console.log(res);
                }
            });
        });

        $('#form_add_stock').on('submit', function (e)
        {
            e.preventDefault();

            if (!$('#id_bd').val() || $('#id_bd').val() == '') {
                // $(location).attr('href', '/bodega/' + $('#id_bodega').val() + '/');
                alert('Seleccione un Ítem para Cargar Stock');
            }
            else {
                
                var formData = new FormData(document.getElementById('form_add_stock'));
                formData.append('accion', 'upd_mat_bod');
    
                $.ajax({
                    url: '/bodega/',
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
                                title: 'Stock Cargado con Éxito', 
                                // text: 'Puede continuar eliminando o agregando', 
                                icon: "success",
                                timer: 3000
                            }).then(function(result) {
                                // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                                location.reload(); // realizar la recarga de la página
                            });
                        }
                        else {

                            appShowResponseError(res && res.message ? res.message : 'No se pudo cargar el stock del material.');
                        
                        }
    
                    },
    
                    error: function (res) {
    
                        console.log(res.responseText);
                        console.log(res);

                        appShowAjaxError(res, 'No se pudo cargar el stock del material.');
    
                    }
                })
                
            }

        });

        // Cuando se hace clic en el input, mostrar la lista
        $('#stock').click(function(event) {
            $('#list_stock').removeClass('d-none');
            $('#list_stock').show();
            event.stopPropagation(); // Evita que el clic se propague al documento
        });

        // Cuando se escribe en el input, mostrar la lista
        $('#stock').on('input', function() {
            $('#list_stock').removeClass('d-none');
            $('#list_stock').show();
        });

        // Cuando se hace clic fuera del input o la lista, ocultar la lista
        $(document).click(function() {
            $('#list_stock').addClass('d-none');
            $('#list_stock').hide();
        });

        // Evitar que los clics en la lista se cierren automáticamente
        $('#list_stock').click(function(event) {
            event.stopPropagation(); // Evita que el clic se propague al documento
        });

        // Manejar la selección de elementos de la lista
        $('#list_stock li').click(function() {
            var textoSeleccionado = $(this).text();
            $('#stock').val(textoSeleccionado);
            $('#list_stock').addClass('d-none');
            $('#list_stock').hide();
        });

        var typingTimer; // Variable para controlar el retraso entre pulsaciones de teclado
        var doneTypingInterval = 10; // Tiempo en milisegundos (ms) para considerar que el usuario ha terminado de escribir
        $('#buscar_item_mat').on('input', function() {
            clearTimeout(typingTimer); // Borra el temporizador anterior

            var query = $(this).val().trim();
            if (query === '') {
                $('#idMaterial').val('');
                $('#descripcion').val('');
                $('#medida').val('');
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

                            $('#idMaterial').val(res[0].id_item);
                            $('#descripcion').val(res[0].des.trim());
                            $('#medida').val(res[0].uni.trim());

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

                                $('#buscar_item_mat').val(selectedOption);
                                $('#buscar_item_mat').trigger('input');

                                $('#list_item').addClass('d-none');
                            });
                            
                        } else {
                            $('#idMaterial').val('');
                            $('#descripcion').val('');
                            $('#medida').val('');
                        }
                    },
                    error: function(res) {
                        console.log('error: ', res.responseText);
                        console.log('error: ', res);
                        appShowAjaxError(res, 'No se pudo buscar el material.');
                    }
                });
            }, doneTypingInterval);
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
        /* width: 100%; */
        /* list-style-type: none;
        margin: 0;
        padding: 0;
        border: 1px solid #ccc;
        max-height: 150px; */
        /* max-width: 100%; */
        max-height: 490%;
        overflow-y: scroll;
    }

    #list_item li:hover {
        color: white;
        background-color: #3384FF;
    }

    #list_stock {
        position: absolute;
        z-index: 1;
        font-size: 14px;
        /* width: 100%; */
        /* max-width: 100%; */
    }

    #list_stock li {
        padding: 5px;
        cursor: pointer;
    }

    #list_stock li:hover {
        background-color: #f0f0f0;
    }

</style>