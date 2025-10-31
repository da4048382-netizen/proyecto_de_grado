<?php
include('conexion.php');

$cedula_original = $_POST['ID_original'];
$cedula          = $_POST['ID'];
$nombre_img      = $_POST['foto_antigua']; // por defecto, se mantiene la foto actual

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

$query = "UPDATE estudiantes SET
    ID='$cedula',
    nombre='{$_POST['nombre']}',
    documento='{$_POST['documento']}',
    apellidos='{$_POST['apellidos']}',
    fecha_nacimiento='{$_POST['fecha_nacimiento']}',
    telefono='{$_POST['telefono']}',
    correo='{$_POST['correo']}',
    direccion='{$_POST['direccion']}',
    estrato='{$_POST['estrato']}',
    grado='{$_POST['grado']}',
    matricula='{$_POST['matricula']}',
    registro='{$_POST['registro']}',
    acudiente='{$_POST['acudiente']}',
    estado='{$_POST['estado']}',
    poblacion='{$_POST['poblacion']}',
    horario='{$_POST['horario']}',
    contrasena='{$_POST['contrasena']}',
    foto='$nombre_img'
WHERE ID='$cedula_original'";

mysqli_query($conexion, $query) or die("Problemas en el update: " . mysqli_error($conexion));

header("Location: listarestudiantes.php");
exit;
?>
