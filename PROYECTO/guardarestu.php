<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Estudiante</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #fff9c4, #fff176, #fffde7);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            position: relative;
        }

        .bg-logo {
            position: absolute;
            top: 30px;
            right: 30px;
            width: 120px;
            opacity: 0.95;
            z-index: 2;
        }

        .form-box {
            background: #ffffffcc;
            border: 2px solid #000;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            padding: 30px;
            width: 80%;
            max-width: 800px;
            z-index: 3;
        }

        h2 {
            text-align: center;
            font-size: 2em;
            color: #000;
            margin-bottom: 25px;
            padding: 12px;
            border-bottom: 2px solid #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 12px;
            border: 1px solid #000;
        }

        td:first-child {
            width: 45%;
            font-weight: bold;
            background: #fffde7;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 2px solid #000;
            border-radius: 6px;
            font-size: 1em;
            outline: none;
        }

        input[type="submit"] {
            background: #1e88e5;
            color: #fff;
            border: 2px solid #000;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: bold;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #1565c0;
        }
        .bg-logo {
    position: fixed;
    top: 10px;
    right: 10px;
    width: 120px;
    opacity: 0.95;
    z-index: 1000;
}

    </style>
</head>
<img src="organizacion.JPEG" alt="logo" class="bg-logo">
<html>
<?php
include('conexion.php');

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
    $nombre_img = $_FILES['foto']['name'];
    $tipo_img   = $_FILES['foto']['type'];
    $tam_img    = $_FILES['foto']['size'];

    if ($tam_img <= 1000000) {
        if ($tipo_img == "image/jpg" || $tipo_img == "image/jpeg" || $tipo_img == "image/png" || $tipo_img == "image/jfif" || $tipo_img == "image/webp") {

            $carpeta = $_SERVER['DOCUMENT_ROOT'] . '/definitivo/PROYECTO/images/';
            move_uploaded_file($_FILES['foto']['tmp_name'], $carpeta . $nombre_img);

            $query = "INSERT INTO estudiantes (ID, documento, nombre, apellidos, fecha_nacimiento, telefono, correo, direccion, estrato, grado, matricula, registro, acudiente, estado, poblacion, horario, contrasena, foto)
                      VALUES ('{$_POST['ID']}', '{$_POST['documento']}', '{$_POST['nombre']}', '{$_POST['apellidos']}', '{$_POST['fecha_nacimiento']}', '{$_POST['telefono']}', '{$_POST['correo']}', '{$_POST['direccion']}', '{$_POST['estrato']}', '{$_POST['grado']}', '{$_POST['matricula']}', '{$_POST['registro']}', '{$_POST['acudiente']}', '{$_POST['estado']}', '{$_POST['poblacion']}', '{$_POST['horario']}', '{$_POST['contrasena']}', '$nombre_img')";
            mysqli_query($conexion, $query) or die("Problemas en el insert: " . mysqli_error($conexion));

            echo '
                <div style="margin-top: 30px;">
                    <table style="width: 100%; max-width: 500px; margin: 0 auto; border-collapse: collapse; text-align: center; background-color: #e8f5e9; border: 2px solid #388e3c;">
                        <tr>
                            <td style="padding: 20px; font-size: 1.2em; color: #2e7d32; font-weight: bold;">
                                ✅ El archivo fue cargado con éxito
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 15px;">
                                <a href="listarestudiantes.php" style="display: inline-block; background-color: #1e88e5; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; border: 2px solid #000;">
                                    Ver estudiantes
                                </a>
                            </td>
                        </tr>
                    </table>
                </div>
            ';
        } else {
            echo "Tipo de imagen incorrecto";
        }
    } else {
        echo "El tamaño excede el límite de 1MB";
    }
} else {
    echo "No se recibió ningún archivo";
}
?>
</html>
