<?php
    include ("conexion.php");
    $nombre=$_POST["nombre"];
    $apellido=$_POST["apellidos"];
    $documento=$_POST["documento"];
    $grado=$_POST["grado"];
    $certificado=$_POST["certificado"];

    mysqli_query($conexion,"insert into estudiantes(documento,nombre,apellidos,grado,certificado) values ('$_POST[documento]','$_POST[nombre]','$_POST[apellidos]','$_POST[grado]','$_POST[certificado]')")
    or die("Problemas en el select".mysqli_error($conexion));
?>


