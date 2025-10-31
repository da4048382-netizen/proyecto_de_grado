<?php
include('conexion.php');

$cedula_original = $_POST['ID_original'];
$cedula          = $_POST['ID'];
$nombre_img      = $_POST['foto_antigua']; 

if (!empty($_FILES['foto']['name'])) {
    $nombre_img = $_FILES['foto']['name'];
    $tipo_img   = $_FILES['foto']['type'];
    $tam_img    = $_FILES['foto']['size'];

    if ($tam_img <= 1000000 && 
        ($tipo_img=="image/jpg"||$tipo_img=="image/jpeg"||$tipo_img=="image/png"||$tipo_img=="image/gif"||$tipo_img=="image/jfif"||$tipo_img=="image/webp")) {

        $carpeta = $_SERVER['DOCUMENT_ROOT'] . '/definitivo/PROYECTO/images/';
        move_uploaded_file($_FILES['foto']['tmp_name'], $carpeta.$nombre_img);
    } else {
        die("Problema con la imagen nueva");
    }
}

$query = "UPDATE maestros SET
    ID='$cedula',
    cedula='{$_POST['cedula']}',
    nombre='{$_POST['nombre']}',
    apellidos='{$_POST['apellidos']}',
    telefono='{$_POST['telefono']}',
    correo='{$_POST['correo']}',
    direccion='{$_POST['direccion']}',
    registro='{$_POST['registro']}',
    titulo='{$_POST['titulo']}',
    jurisdicciones='{$_POST['jusrisdicciones']}',
    materias='{$_POST['materias']}',
    horario='{$_POST['horario']}',
    estado='{$_POST['estado']}',
    contrasena='{$_POST['contrasena']}',
    foto='$nombre_img'
WHERE ID='$cedula_original'";

mysqli_query($conexion, $query) or die("Problemas en el update: " . mysqli_error($conexion));

header("Location: listarmaestros.php");
exit;
?>
