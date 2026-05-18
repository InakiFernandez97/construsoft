<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rentalsoft WEB</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="<?php echo $baseUrl; ?>/css/custom.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo $baseUrl; ?>/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?php echo $baseUrl; ?>/plugins/sweetalert2/sweetalert2.min.css">


</head>
<body class="hold-transition login-page" style="background-color:#fff;">
<?php echo $contenido; ?>

<!-- /.login-box -->

<!-- jQuery -->
<script src="<?php echo $baseUrl; ?>/plugins/jquery/jquery.min.js"></script>

<!-- Bootstrap 4 -->
<script src="<?php echo $baseUrl; ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo $baseUrl; ?>/dist/js/adminlte.min.js"></script>
<script src="<?php echo $baseUrl; ?>/plugins/sweetalert2/sweetalert2.min.js"></script>
<script>
	window.appBaseUrl = <?php echo json_encode(rtrim($baseUrl, '/')); ?>;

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

	$(function () {
		$('a[href], form[action]').each(function () {
			var $element = $(this);
			var attributeName = this.tagName.toLowerCase() === 'form' ? 'action' : 'href';
			var currentValue = $element.attr(attributeName);

			if (!currentValue || currentValue === '#' || /^javascript:/i.test(currentValue) || /^mailto:/i.test(currentValue) || /^tel:/i.test(currentValue)) {
				return;
			}

			$element.attr(attributeName, normalizeAppUrl(currentValue));
		});
	});
</script>

</body>
</html>
<script>
   $(document).ready(function() {
	$("#l-login-btn").click(function(event) {
		event.preventDefault();

		var user =   $("#l-ususario").val();
		var passwd = $("#l-passwd").val();

		$.ajax({
		  url: normalizeAppUrl('/login'),
		  type: 'POST',
		  dataType: 'json',
		  data: { 'l-ususario': user, 'l-passwd': passwd},
			success: function (data) {
				//alert(data.estado);
		    if(data.estado == 1) {

				link = normalizeAppUrl('/panel');
				str = alertMsg('success', ' <strong>Perfecto</strong>, estamos cargando su sesión.');
				$("#l-msg").html(str);
    			setTimeout(function() {
            window.location.href = link;
        }, 2000);


			} else if (data.estado == 0){
		    	var str = "";
		    	str = alertMsg('danger', 'Ha ocurrido un <strong>error</strong>, el usuario y/o contraseña no existe o es inválido.');
		    	$("#l-msg").html(str);
		    };
		  },
		error: function (xhr) {
			var str = "";
			var detalle = (xhr && xhr.responseText) ? String(xhr.responseText).substring(0, 180) : '';
			str = alertMsg('danger', 'No fue posible iniciar sesion. ' + detalle);
			$("#l-msg").html(str);
		}
		});

	});

	function alertMsg(tipo, texto){
		var str = '<div class="alert alert-'+tipo+'"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>'+texto+'</div>';
		return str;
	}
});


$(document).ready(function () {

$("#logCliente").click(function (event) {
	event.preventDefault();

	var user = $("#l-ususario").val();
	var passwd = $("#l-passwd").val();


	
	$.ajax({
		url: normalizeAppUrl('/loginCliente') ,
		type: 'POST',
		dataType: 'json',
		data: { 'l-ususario': user, 'l-passwd': passwd },
		success: function (response) {
			//alert(response.estado);
			//console.log('si ingresa al if exitoso');
			//console.log(data.link);
			if (response.estado == 1) {
			
				//console.log('si ingresa al if exitoso');
				//console.log(data.link);
				window.location.href = normalizeAppUrl('/areaCliente')
				
				//window.location('/panel');
			} else {
				var str = "";
				str = alertMsg('danger', 'Ha ocurrido un <strong>error</strong>, el usuario y/o contrase�a no existe o es inv�lido.');
				$("#l-msg").html(str);
			};
		},
		error: function (xhr) {
			var str = "";
			var detalle = (xhr && xhr.responseText) ? String(xhr.responseText).substring(0, 180) : '';
			str = alertMsg('danger', 'No fue posible iniciar sesion. ' + detalle);
			$("#l-msg").html(str);
		}
	});

});

function alertMsg(tipo, texto) {
	var str = '<div class="alert alert-' + tipo + '"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>' + texto + '</div>';
	return str;
}



});
</script>