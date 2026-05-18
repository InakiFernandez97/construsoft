$(document).ready(function () {

    // DataTable para Tablas de Tamaño Normal
    $('#tab').DataTable({
        'responsive': true,
        'lengthChange': false,
        'autoWidth': false,
        'ordering': true,
        'info': true,
        'language': {
            'emptyTable': 'No hay datos disponibles en la tabla', // Cambia el mensaje de "No data available in table"
            'zeroRecords': 'No se encontraron registros',
            'infoEmpty': 'Mostrando 0 a 0 de 0 entradas',
            'infoFiltered': '(filtrado de _MAX_ total de entradas)',
            'infoPostFix': '',
            'thousands': ',',
            'info': 'Página _PAGE_ de _PAGES_',
            'lengthMenu': 'Mostrar _MENU_ entradas',
            'loadingRecords': 'Cargando...',
            'processing': 'Procesando...',
            'search': 'Buscar:',
            'paginate': {
                'first': 'Primero',
                'last': 'Último',
                'next': 'Siguiente',
                'previous': 'Anterior'
            },
            'aria': {
                'sortAscending': ': activar para ordenar la columna ascendente',
                'sortDescending': ': activar para ordenar la columna descendente'
            }
        },
        'buttons': [
            {
                'text': 'Copiar',
                'extend': 'copy',
            },
            {
                'text': 'CSV',
                'extend': 'csv',
            },
            {
                'text': 'Excel',
                'extend': 'excel',
            },
            {
                'text': 'PDF',
                'extend': 'pdf',
            },
            {
                'text': 'Imprimir',
                'extend': 'print',
            },
            {
                'text': 'Ver',
                'extend': 'colvis',
            }
        ]
    }).buttons().container().appendTo('#tab_wrapper .col-md-6:eq(0)');
    ////////////////////////////////////////////////////
    // DataTable para Tablas de Tamaño Normal
    $('#proyectosALL').DataTable({
        'responsive': true,
        'lengthChange': false,
        'autoWidth': false,
        'ordering': true,
        'info': true,
        'language': {
            'emptyTable': 'No hay datos disponibles en la tabla', // Cambia el mensaje de "No data available in table"
            'zeroRecords': 'No se encontraron registros',
            'infoEmpty': 'Mostrando 0 a 0 de 0 entradas',
            'infoFiltered': '(filtrado de _MAX_ total de entradas)',
            'infoPostFix': '',
            'thousands': ',',
            'info': 'Página _PAGE_ de _PAGES_',
            'lengthMenu': 'Mostrar _MENU_ entradas',
            'loadingRecords': 'Cargando...',
            'processing': 'Procesando...',
            'search': 'Buscar:',
            'paginate': {
                'first': 'Primero',
                'last': 'Último',
                'next': 'Siguiente',
                'previous': 'Anterior'
            },
            'aria': {
                'sortAscending': ': activar para ordenar la columna ascendente',
                'sortDescending': ': activar para ordenar la columna descendente'
            }
        },
        'buttons': [
            {
                'text': 'Copiar',
                'extend': 'copy',
            },
            {
                'text': 'CSV',
                'extend': 'csv',
            },
            {
                'text': 'Excel',
                'extend': 'excel',
            },
            {
                'text': 'PDF',
                'extend': 'pdf',
            },
            {
                'text': 'Imprimir',
                'extend': 'print',
            },
            {
                'text': 'Ver',
                'extend': 'colvis',
            }
        ]
    }).buttons().container().appendTo('#proyectosALL_wrapper .col-md-6:eq(0)');
    ///////////////////////////////////////////////////
    
    // DataTable para Tablas de Tamaño Pequeño
    $('#tab_sm').DataTable({
        'responsive': true,
        'lengthChange': false,
        'autoWidth': false,
        'ordering': true,
        'info': true,
        'language': {
            'emptyTable': 'No hay datos disponibles en la tabla', // Cambia el mensaje de "No data available in table"
            'zeroRecords': 'No se encontraron registros',
            'infoEmpty': 'Mostrando 0 a 0 de 0 entradas',
            'infoFiltered': '(filtrado de _MAX_ total de entradas)',
            'infoPostFix': '',
            'thousands': ',',
            'info': 'Página _PAGE_ de _PAGES_',
            'lengthMenu': 'Mostrar _MENU_ entradas',
            'loadingRecords': 'Cargando...',
            'processing': 'Procesando...',
            'search': 'Buscar:',
            'paginate': {
                'first': 'Primero',
                'last': 'Último',
                'next': 'Siguiente',
                'previous': 'Anterior'
            },
            'aria': {
                'sortAscending': ': activar para ordenar la columna ascendente',
                'sortDescending': ': activar para ordenar la columna descendente'
            }
        },
        'buttons': [
            {
                'text': '<i class="ion-ios-copy"></i>',
                'extend': 'copy',
                'className': 'tab_sm_btn_tooltip',
                'titleAttr': 'Copiar'
            },
            {
                'text': '<i class="ion-ios-list"></i>',
                'extend': 'csv',
                'className': 'tab_sm_btn_tooltip',
                'titleAttr': 'Exportar CSV'
            },
            {
                'text': '<i class="ion-ios-download"></i>',
                'extend': 'excel',
                'className': "tab_sm_btn_tooltip",
                'titleAttr': 'Exportar Excel'
            },
            {
                'text': '<i class="ion-ios-paper"></i>',
                'extend': 'pdf',
                'className': "tab_sm_btn_tooltip",
                'titleAttr': 'Exportar PDF'
            },
            {
                'text': '<i class="ion-ios-printer"></i>',
                'extend': 'print',
                'className': "tab_sm_btn_tooltip",
                'titleAttr': 'Imprimir'
            },
            {
                'text': '<i class="ion-ios-eye"></i>',
                'extend': 'colvis',
                'className': "tab_sm_btn_tooltip",
                'titleAttr': 'Mostrar/Ocultar Columnas'
            }
        ]
    }).buttons().container().appendTo('#tab_sm_wrapper .col-md-6:eq(0)');

    // DataTable para las Tablas de Logs
    $('#tab_logs').DataTable({
        'responsive': true,
        'lengthChange': false,
        'autoWidth': false,
        'ordering': true,
        'info': true,
        'pageLength': 7, // Establece el número de registros por página
        'language': {
            'emptyTable': 'No hay datos disponibles en la tabla', // Cambia el mensaje de "No data available in table"
            'zeroRecords': 'No se encontraron registros',
            'infoEmpty': 'Mostrando 0 a 0 de 0 entradas',
            'infoFiltered': '(filtrado de _MAX_ total de entradas)',
            'infoPostFix': '',
            'thousands': ',',
            'info': 'Página _PAGE_ de _PAGES_',
            'lengthMenu': 'Mostrar _MENU_ entradas',
            'loadingRecords': 'Cargando...',
            'processing': 'Procesando...',
            'search': 'Buscar:',
            'paginate': {
                'first': 'Primero',
                'last': 'Último',
                'next': 'Siguiente',
                'previous': 'Anterior'
            },
            'aria': {
                'sortAscending': ': activar para ordenar la columna ascendente',
                'sortDescending': ': activar para ordenar la columna descendente'
            }
        },
        'buttons': [
            {
                'text': 'Copiar',
                'extend': 'copy',
            },
            {
                'text': 'CSV',
                'extend': 'csv',
            },
            {
                'text': 'Excel',
                'extend': 'excel',
            },
            {
                'text': 'PDF',
                'extend': 'pdf',
            },
            {
                'text': 'Imprimir',
                'extend': 'print',
            },
            {
                'text': 'Ver',
                'extend': 'colvis',
            }
        ]
    }).buttons().container().appendTo('#tab_logs_wrapper .col-md-6:eq(0)');
    
    $('#proceCliente').DataTable({
        'responsive': true,
        'lengthChange': false,
        'autoWidth': false,
        'ordering': true,
        'info': true,
        'pageLength': 7, // Establece el número de registros por página
        'language': {
            'emptyTable': 'No hay datos disponibles en la tabla', // Cambia el mensaje de "No data available in table"
            'zeroRecords': 'No se encontraron registros',
            'infoEmpty': 'Mostrando 0 a 0 de 0 entradas',
            'infoFiltered': '(filtrado de _MAX_ total de entradas)',
            'infoPostFix': '',
            'thousands': ',',
            'lengthMenu': 'Mostrar _MENU_ entradas',
            'loadingRecords': 'Cargando...',
            'processing': 'Procesando...',
            'search': 'Buscar:',
            'paginate': {
                'first': 'Primero',
                'last': 'Último',
                'next': 'Siguiente',
                'previous': 'Anterior'
            },
            'aria': {
                'sortAscending': ': activar para ordenar la columna ascendente',
                'sortDescending': ': activar para ordenar la columna descendente'
            }
        },
        'buttons': [
            {
                'text': 'Copiar',
                'extend': 'copy',
            },
            {
                'text': 'CSV',
                'extend': 'csv',
            },
            {
                'text': 'Excel',
                'extend': 'excel',
            },
            {
                'text': 'PDF',
                'extend': 'pdf',
            },
            {
                'text': 'Imprimir',
                'extend': 'print',
            },
            {
                'text': 'Ver',
                'extend': 'colvis',
            }
        ]
    }).buttons().container().appendTo('#proceCliente_wrapper .col-md-6:eq(0)');
    

    // DataTable para las Tablas de Logs
    $('#tab_logs2').DataTable({
        'responsive': true,
        'lengthChange': false,
        'autoWidth': false,
        'ordering': true,
        'info': true,
        'pageLength': 7, // Establece el número de registros por página
        'language': {
            'emptyTable': 'No hay datos disponibles en la tabla', // Cambia el mensaje de "No data available in table"
            'zeroRecords': 'No se encontraron registros',
            'infoEmpty': 'Mostrando 0 a 0 de 0 entradas',
            'infoFiltered': '(filtrado de _MAX_ total de entradas)',
            'infoPostFix': '',
            'thousands': ',',
            'info': 'Página _PAGE_ de _PAGES_',
            'lengthMenu': 'Mostrar _MENU_ entradas',
            'loadingRecords': 'Cargando...',
            'processing': 'Procesando...',
            'search': 'Buscar:',
            'paginate': {
                'first': 'Primero',
                'last': 'Último',
                'next': 'Siguiente',
                'previous': 'Anterior'
            },
            'aria': {
                'sortAscending': ': activar para ordenar la columna ascendente',
                'sortDescending': ': activar para ordenar la columna descendente'
            }
        },
        'buttons': [
            {
                'text': 'Copiar',
                'extend': 'copy',
            },
            {
                'text': 'CSV',
                'extend': 'csv',
            },
            {
                'text': 'Excel',
                'extend': 'excel',
            },
            {
                'text': 'PDF',
                'extend': 'pdf',
            },
            {
                'text': 'Imprimir',
                'extend': 'print',
            },
            {
                'text': 'Ver',
                'extend': 'colvis',
            }
        ]
    }).buttons().container().appendTo('#tab_logs2_wrapper .col-md-6:eq(0)');

    // Agregar tooltips de Bootstrap a los botones
    $('.tab_sm_btn_tooltip').tooltip({
        container: 'body',
        placement: 'top'
    });

    // DataTable para Tablas de Tamaño Normal
    $('#tab_coti').DataTable({
        'responsive': true,
        'lengthChange': false,
        'autoWidth': false,
        'ordering': true,
        'info': false,
        'paging': false,
        'searching': false,
        'language': {
            'emptyTable': 'No hay datos disponibles en la tabla', // Cambia el mensaje de "No data available in table"
            'zeroRecords': 'No se encontraron registros',
            'infoEmpty': 'Mostrando 0 a 0 de 0 entradas',
            'infoFiltered': '(filtrado de _MAX_ total de entradas)',
            'infoPostFix': '',
            'thousands': ',',
            'lengthMenu': 'Mostrar _MENU_ entradas',
            'loadingRecords': 'Cargando...',
            'processing': 'Procesando...',
            'search': 'Buscar:',
            'paginate': {
                'first': 'Primero',
                'last': 'Último',
                'next': 'Siguiente',
                'previous': 'Anterior'
            },
            'aria': {
                'sortAscending': ': activar para ordenar la columna ascendente',
                'sortDescending': ': activar para ordenar la columna descendente'
            }
        },
        'buttons': [
            {
                'text': 'Copiar',
                'extend': 'copy',
            },
            {
                'text': 'CSV',
                'extend': 'csv',
            },
            {
                'text': 'Excel',
                'extend': 'excel',
            },
            {
                'text': 'PDF',
                'extend': 'pdf',
            },
            {
                'text': 'Imprimir',
                'extend': 'print',
                'footer': true,
                exportOptions: {
                    columns: [ 0, 1, 2, 3, 4, 5 ]
                }
            },
            {
                'text': 'Ver',
                'extend': 'colvis',
            }
        ]
    }).buttons().container().appendTo('#tab_coti_btns');
    $('.tab_coti_btn_tooltip').tooltip({
        container: 'body',
        placement: 'top'
    });

    // DataTable para Tablas de Tamaño Normal
    $('#tab_pro').DataTable({
        'responsive': true,
        'lengthChange': false,
        'autoWidth': false,
        'ordering': true,
        'info': false,
        'paging': false,
        'searching': true,
        'language': {
            'emptyTable': 'No hay datos disponibles en la tabla', // Cambia el mensaje de "No data available in table"
            'zeroRecords': 'No se encontraron registros',
            'infoEmpty': 'Mostrando 0 a 0 de 0 entradas',
            'infoFiltered': '(filtrado de _MAX_ total de entradas)',
            'infoPostFix': '',
            'thousands': ',',
            'lengthMenu': 'Mostrar _MENU_ entradas',
            'loadingRecords': 'Cargando...',
            'processing': 'Procesando...',
            'search': 'Buscar:',
            'paginate': {
                'first': 'Primero',
                'last': 'Último',
                'next': 'Siguiente',
                'previous': 'Anterior'
            },
            'aria': {
                'sortAscending': ': activar para ordenar la columna ascendente',
                'sortDescending': ': activar para ordenar la columna descendente'
            }
        },
        'buttons': [
            {
                'text': 'Copiar',
                'extend': 'copy',
            },
            {
                'text': 'CSV',
                'extend': 'csv',
            },
            {
                'text': 'Excel',
                'extend': 'excel',
            },
            {
                'text': 'PDF',
                'extend': 'pdf',
            },
            {
                'text': 'Imprimir',
                'extend': 'print',
                'footer': true,
                exportOptions: {
                    columns: [ 0, 1, 2, 3, 4, 5 ]
                }
            },
            {
                'text': 'Ver',
                'extend': 'colvis',
            }
        ]
    }).buttons().container().appendTo('#tab_pro_wrapper .col-md-6:eq(0)');

     // DataTable para Tablas de Tamaño Normal
    $('#area_cliente').DataTable({
        'responsive': true,
        'lengthChange': false,
        'autoWidth': false,
        'ordering': true,
        'info': false,
        'paging': false,
        'searching': true,
        'language': {
            'emptyTable': 'No hay datos disponibles en la tabla', // Cambia el mensaje de "No data available in table"
            'zeroRecords': 'No se encontraron registros',
            'infoEmpty': 'Mostrando 0 a 0 de 0 entradas',
            'infoFiltered': '(filtrado de _MAX_ total de entradas)',
            'infoPostFix': '',
            'thousands': ',',
            'lengthMenu': 'Mostrar _MENU_ entradas',
            'loadingRecords': 'Cargando...',
            'processing': 'Procesando...',
            'search': 'Buscar:',
            'paginate': {
                'first': 'Primero',
                'last': 'Último',
                'next': 'Siguiente',
                'previous': 'Anterior'
            },
            'aria': {
                'sortAscending': ': activar para ordenar la columna ascendente',
                'sortDescending': ': activar para ordenar la columna descendente'
            }
        },
        'buttons': [
            {
                'text': 'Copiar',
                'extend': 'copy',
            },
            {
                'text': 'CSV',
                'extend': 'csv',
            },
            {
                'text': 'Excel',
                'extend': 'excel',
            },
            {
                'text': 'PDF',
                'extend': 'pdf',
            },
            {
                'text': 'Imprimir',
                'extend': 'print',
                'footer': true,
                exportOptions: {
                    columns: [ 0, 1, 2, 3, 4, 5 ]
                }
            },
            {
                'text': 'Ver',
                'extend': 'colvis',
            }
        ]
    }).buttons().container().appendTo('#area_cliente_wrapper .col-md-6:eq(0)');

    // DataTable para Tablas de Tamaño Normal
    // var tab_bod_pro = $('#tab_bod_pro').DataTable({
    // }).buttons().container().appendTo('#tab_bod_pro_wrapper');

    // Agrega el estilo CSS para limitar la visualización
    // $('#tab_bod_pro_wrapper').css({
    //     'max-height': '3 * 1.25em', // Limita la altura a 3 líneas
    //     'overflow-y': 'auto' // Agrega desbordamiento vertical si es necesario
    // });
    
    // Mueve los botones de DataTable al contenedor personalizado
    // tab_bod_pro.buttons().container().appendTo('#tab_bod_pro_wrapper .dataTables_filter');

    // Extend the default picker options for all instances.
    // $('#reservationdate').datetimepicker({
    //     format: 'YYYY-MM-DD',
    //     language: 'es'
    // });

    $('[data-mask]').inputmask();

    $('#inicio').datetimepicker({
        format: 'YYYY-MM-DD',
        language: 'es'
    });

    $('#fin').datetimepicker({
        format: 'YYYY-MM-DD',
        language: 'es'
    });

});