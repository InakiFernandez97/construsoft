<!DOCTYPE html>

<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>
        <?php echo $titulo; ?>
    </title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/css/custom.css" />

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/fontawesome-free/css/all.min.css" />
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/icheck-bootstrap/icheck-bootstrap.min.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/dist/css/adminlte.min.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/overlayScrollbars/css/OverlayScrollbars.min.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/daterangepicker/daterangepicker.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/summernote/summernote-bs4.min.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/sweetalert2/sweetalert2.min.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" />
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" />

</head>
<body class="hold-transition layout-top-nav">
    <div class="wrapper">

        <?php echo $header; ?>

        <?php echo $contenido; ?>

        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>

        <?php echo $footer; ?>

    </div>
    <!-- ./wrapper -->

    <script type="text/javascript">
        var plugin_path = 'plugins/';
        window.appBaseUrl = <?php echo json_encode(rtrim($baseUrl, '/')); ?>;
    </script>
    <script src="<?php echo $baseUrl; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/jquery-ui/jquery-ui.min.js"></script>
    <script>
        (function () {
            function normalizeAppUrl(url) {
                if (typeof url !== 'string' || url.length === 0) {
                    return url;
                }

                if (/^(https?:)?\/\//i.test(url)) {
                    return url;
                }

                if (url.indexOf(window.appBaseUrl + '/') === 0 || url === window.appBaseUrl) {
                    return url;
                }

                if (url.charAt(0) === '/') {
                    return window.appBaseUrl + url;
                }

                return url;
            }

            $.ajaxPrefilter(function (options) {
                options.url = normalizeAppUrl(options.url);
            });

            function normalizeNavigableAttributes() {
                $('a[href], form[action]').each(function () {
                    var $element = $(this);
                    var attributeName = this.tagName.toLowerCase() === 'form' ? 'action' : 'href';
                    var currentValue = $element.attr(attributeName);

                    if (!currentValue || currentValue === '#' || /^javascript:/i.test(currentValue) || /^mailto:/i.test(currentValue) || /^tel:/i.test(currentValue)) {
                        return;
                    }

                    $element.attr(attributeName, normalizeAppUrl(currentValue));
                });
            }

            $(normalizeNavigableAttributes);

            window.normalizeAppUrl = normalizeAppUrl;
            window.normalizeNavigableAttributes = normalizeNavigableAttributes;

            window.appExtractErrorMessage = function (res, fallbackMessage) {
                var status = res && res.status ? 'HTTP ' + res.status : 'Sin código HTTP';
                var rawResponse = res && res.responseText ? String(res.responseText).trim() : '';
                var responseText = rawResponse ? rawResponse.substring(0, 500) : (fallbackMessage || 'Sin respuesta del servidor.');

                return status + '\n' + responseText;
            };

            window.appShowAjaxError = function (res, fallbackMessage, title) {
                console.error('AJAX error:', res);

                return Swal.fire({
                    title: title || 'Error',
                    text: appExtractErrorMessage(res, fallbackMessage || 'Inténtelo nuevamente.'),
                    icon: 'error'
                });
            };

            window.appShowResponseError = function (message, title) {
                return Swal.fire({
                    title: title || 'Error',
                    text: message || 'Inténtelo nuevamente.',
                    icon: 'error'
                });
            };

            window.appSetStatusMessage = function (selector, type, message) {
                if (!selector) {
                    return;
                }

                if (!message) {
                    $(selector).html('');
                    return;
                }

                $(selector).html('<div class="alert alert-' + type + '" role="alert">' + message + '</div>');
            };

            window.appReload = function () {
                window.location.reload();
            };

            window.appGo = function (url) {
                $(location).attr('href', normalizeAppUrl(url));
            };
        })();
    </script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="<?php echo $baseUrl; ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/chart.js/Chart.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/sweetalert2/sweetalert2.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/jquery-knob/jquery.knob.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/inputmask/jquery.inputmask.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/daterangepicker/daterangepicker.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/summernote/summernote-bs4.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/dist/js/adminlte.js"></script>

    <!-- DataTables  & Plugins -->
    <script src="<?php echo $baseUrl; ?>/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/jszip/jszip.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/plugins/daterangepicker/daterangepicker.js"></script>
    <script src="<?php echo $baseUrl; ?>/js/reportes.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.6/jquery.inputmask.min.js"></script>

    <!-- Incluir pdfmake desde una CDN (Ejemplo con la CDN de unpkg) -->
    <!-- <script src="https://unpkg.com/pdfmake/build/pdfmake.min.js"></script>
    <script src="https://unpkg.com/pdfmake/build/vfs_fonts.js"></script> -->

    <?php
        require_once(APP_PATH . '/app/views/ajax/trabajadoresAjax.php');
        require_once(APP_PATH . '/app/views/ajax/empresasAjax.php');

        if (isset($_SESSION['page'])) {
            $_SESSION['page'] == '/agenda' ? require_once(APP_PATH . '/app/views/ajax/agendaAjax.php') : '';
            $_SESSION['page'] == '/proceso' ? require_once(APP_PATH . '/app/views/ajax/procesoAjax.php') : '';
        }
    
        require_once(APP_PATH . '/app/views/ajax/'.'cotisAjax.php');

        require_once(APP_PATH . '/app/views/ajax/'.'usuariosAjax.php');
        require_once(APP_PATH . '/app/views/ajax/'.'bodegaAjax.php');
        require_once(APP_PATH . '/app/views/ajax/'.'proyectoAjax.php');
    
    ?>

</body>
</html>