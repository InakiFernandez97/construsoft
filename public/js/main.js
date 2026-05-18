$(document).ready(function() {
	$("#l-login-btn").click(function(event) {
		event.preventDefault();
	
		var user =   $("#l-ususario").val();
		var passwd = $("#l-passwd").val();
	
		$.ajax({
		  url: '',
		  type: 'POST',
		  dataType: 'json',
		  data: { 'l-ususario': user, 'l-passwd': passwd},
			success: function (data) {
				alert(data);
		    if(data.estado == 1) {
				
				//location.href = "/panel";
				str = alertMsg('succes', ' <strong>Perfecto</strong>, estamos cargando su sesión.');
				$("#l-msg").html(str);
		    	window.location.replace(data.link);
			} else if (data.estado == 0){
		    	var str = "";
		    	str = alertMsg('danger', 'Ha ocurrido un <strong>error</strong>, el usuario y/o contraseña no existe o es inválido xd xd xd.');
		    	$("#l-msg").html(str);
		    };
		  }
		});
		
	});

	function alertMsg(tipo, texto){
		var str = '<div class="alert alert-'+tipo+'"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>'+texto+'</div>';
		return str;
	}
});