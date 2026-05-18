<div class="container col-xs-12 col-sm-8 col-sm-offset-2">
		<div class="panel panel-info">
			<div class="panel-body cabecera-panel">
				<div class="titulo"><h1>Trekrental</h1></div>
				<div><h4>Bienvenido <span class="text-info"><?php echo $_SESSION["user"]; ?></span>.</h4></div>
				<div class="subtitulo">Selecciona una de las siguientes opciones</div>
			</div>
			<div class="row panel-botones">
				<div class="col-xs-12 col-sm-6 col-sm-offset-3">
				<!--<a href="<?php echo $baseUrl; ?>/equipos" type="button" class="btn btn-primary btn-lg btn-block btn-panel"><i class="fa fa-laptop"></i> Administrar Equipos</a>
					<a href="<?php echo $baseUrl; ?>/funcionarios" type="button" class="btn btn-primary btn-lg btn-block btn-panel"><i class="fa fa-users"></i> Administrar Funcionarios</a>
					<a href="<?php echo $baseUrl; ?>/departamentos" type="button" class="btn btn-primary btn-lg btn-block btn-panel"><i class="fa fa-building"></i> Administrar Departamentos</a>
					<a href="<?php echo $baseUrl; ?>/tipos" type="button" class="btn btn-primary btn-lg btn-block btn-panel"><i class="fa fa-building"></i> Administrar Tipo Artículos</a>
					<a href="<?php echo $baseUrl; ?>/estados" type="button" class="btn btn-primary btn-lg btn-block btn-panel"><i class="fa fa-building"></i> Administrar Estado Artículos</a>-->
					<a href="<?php echo $baseUrl; ?>/usuarios" type="button" class="btn btn-primary btn-lg btn-block btn-panel"><i class="fa fa-building"></i> Administrar Usuarios</a>
					<a href="<?php echo $baseUrl; ?>/salir" type="button" class="btn btn-danger btn-lg btn-block btn-panel"><i class="fa fa-user-times"></i> Salir</a>
				</div>
			</div>
		</div>
	</div>