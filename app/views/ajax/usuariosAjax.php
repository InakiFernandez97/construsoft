<script>
    $(document).ready(function() {
        $(".loader").hide();
        $("#modificaruser").hide();
        $("#tipo").val('registrar');

        });

    $(function () {
        $("#formUsuarios").on("submit", function (e)
        {
            // alert('boton presionado');
            e.preventDefault();
            $('#ErroresRegistro').html('');

            let accion =  $("#tipo").val() || 'registrar';
            // Obtenemos los datos del formulario
            var f = $(this);
            var formData = new FormData(document.getElementById("formUsuarios"));
            formData.append("accion", accion);

            $.ajax({
                url: "/parametros",
                type: "post",
                dataType: "json",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".loader").show();
                    appSetStatusMessage('#ErroresRegistro', 'primary', 'Un momento, estamos guardando el usuario');
                },
                success: function (response) {

                    if(response.success == 1){
                        Swal.fire(
                            response.message,
                            'Presiona para volver al master de usuarios',
                            'success'

                        )

                        $(".loader").hide();
                        appSetStatusMessage('#ErroresRegistro', 'success', 'Ingreso correcto...');
                        appReload();
                    }else{
                        Swal.fire(
                            response.message,
                            'Presiona para volver al master de usuarios',
                            'error'

                        )
                        $(".loader").hide();
                        appSetStatusMessage('#ErroresRegistro', 'warning', response.message || 'Ingreso erróneo...');
                    }




                }
                ,
                error: function (res) {
                    $(".loader").hide();
                    appSetStatusMessage('#ErroresRegistro', 'danger', 'No se pudo guardar el usuario.');
                    appShowAjaxError(res, 'No se pudo guardar el usuario.');
                }
            })

        })

    });



</script>
<script>
    $(".loader").hide();

    $(document).ready(function() {
        $(".modusers").click(function (event) {

            event.preventDefault();
            $("#modificaruser").show();
            $("#nuevoUsuario").hide();
            var id = $(this).attr("id");

            var accion = "modificar";
            //var passwd = $("#l-passwd").val();

            $.ajax({
                url: 'parametros',
                type: 'POST',
                dataType: 'json',
                data: { 'id': id, 'accion': accion},
                success: function (data) {


                    // alert(data.idRespuesta);
                    $('#guardar').hide();
                    $('#mod').show();
                    var privilegio = data.privilegio;
                    var lider = data.liderProyecto;
                    var activo = data.activo;


                    $("#privilegio option[value=" + privilegio + "]").attr("selected", true);
                    $("#lider option[value=" + lider + "]").attr("selected", true);
                    $("#activo option[value=" + activo + "]").attr("selected", true);
                    $("#rut").val(data.rut);
                    $("#nombre").val(data.nombre);
                    $("#apellido").val(data.apellido);
                    $("#correo").val(data.correo);
                    $("#telefono").val(data.fono);
                    $("#direccion").val(data.direccion);
                    $("#profesion").val(data.profesion);
                    $("#user").val(data.user);
                    $("#password").val(data.password);
                    $("#tipo").val('update');
                    $("#userMod").val(data.id);




                }
            });

        });



        $("#limpiaruser").click(function (event) {
            event.preventDefault();
            $('#formUsuarios')[0].reset();
            $('#tipo').val('registrar');
            $('#userMod').val('');
            $('#modificaruser').hide();
            $('#nuevoUsuario').show();
            appSetStatusMessage('#ErroresRegistro', '', '');
        });
        ///////////////////////




    });
</script>

<script>
    $('.eliminar_user').click(function (event)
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

                    url: '/parametros',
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
                                title: 'usuario Eliminada con Éxito',
                                // text: 'Puede continuar eliminando o agregando',
                                icon: "success",
                                timer: 3000
                            }).then(function(result) {
                                // Cuando el usuario hace clic en "Aceptar" en el diálogo,
                                location.reload(); // realizar la recarga de la página
                            })

                        }
                        else {

                            appShowResponseError(res && res.message ? res.message : 'No se pudo eliminar el usuario.');

                        }

                    },

                    error: function (res) {

                        console.log('error: ', res);

                        appShowAjaxError(res, 'No se pudo eliminar el usuario.');

                    }

                });
            }

        });


    });
</script>