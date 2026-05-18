<footer class="main-footer" style="background-color:black;">
            <div class="float-right d-none d-sm-inline">
               Usuario Conectado: <span style="color:white;"><?= $_SESSION["user"] ?> </span> -  Cargo: <span style="color:white;"><?php  if($_SESSION['privilegio'] == 1){echo "COMERCIAL";}else if($_SESSION['privilegio'] == 2){echo "TECNICO";}else if($_SESSION['privilegio'] == 3){echo "ADMINISTRATIVO";}else if($_SESSION['privilegio'] == 4){echo "ADMINISTRADOR";}  ?> - </span> <b>Version</b> 0.0.1
            </div>
            <strong>Copyright &copy; 2023 <a href="https://pixelcreativo.cl">pixelcreativo.cl</a>.</strong> All rights reserved.
</footer>
