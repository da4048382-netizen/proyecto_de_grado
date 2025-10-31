<?php
$conexion = mysqli_connect("localhost","root","","plataforma")
    or die("Error en la conexión: ".mysqli_connect_error());
mysqli_set_charset($conexion,"utf8");
?>
