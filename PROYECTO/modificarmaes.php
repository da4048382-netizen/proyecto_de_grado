<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de maestros</title>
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
<body>
   
    <img src="organizacion.JPEG" alt="Logo Institucional" class="bg-logo">

    <div class="form-box">
        <h2>Modificar Maestro</h2>

        <?php
        include('conexion.php');

        if (!isset($_GET['code'])) {
            die("No se recibió el ID del maestro.");
        }

        $id = $_GET['code'];

        $res = mysqli_query($conexion, "SELECT * FROM maestros WHERE ID='$id'") 
               or die("Problemas en el select: " . mysqli_error($conexion));

        if (mysqli_num_rows($res) == 0) {
            die("No se encontró el maestro con ID $id.");
        }

        $row = mysqli_fetch_assoc($res);
        ?>

        <form method="post" action="actualizarmaes.php" enctype="multipart/form-data">
            <input type="hidden" name="ID_original" value="<?php echo $row['ID']; ?>">
            <input type="hidden" name="foto_antigua" value="<?php echo $row['foto']; ?>">

            <table>
                <tr><td>ID:</td><td><input type="text" name="ID" value="<?php echo $row['ID']; ?>"></td></tr>
                <tr><td>cedula:</td><td><input type="number" name="cedula" value="<?php echo $row['cedula']; ?>"></td></tr>
                <tr><td>Nombre:</td><td><input type="text" name="nombre" value="<?php echo $row['nombre']; ?>"></td></tr>
                <tr><td>Apellidos:</td><td><input type="text" name="apellidos" value="<?php echo $row['apellidos']; ?>"></td></tr>
              
                <tr><td>Teléfono:</td><td><input type="number" name="telefono" value="<?php echo $row['telefono']; ?>"></td></tr>
                <tr><td>Correo:</td><td><input type="email" name="correo" value="<?php echo $row['correo']; ?>"></td></tr>
                <tr><td>Dirección:</td><td><input type="text" name="direccion" value="<?php echo $row['direccion']; ?>"></td></tr>
                
                <tr><td>Registro:</td><td><input type="date" name="registro" value="<?php echo $row['registro']; ?>"></td></tr>
                <tr><td>titulo:</td><td><input type="text" name="titulo" value="<?php echo $row['titulo']; ?>"></td></tr>
                <tr><td>jurisdicciones:</td><td><input type="text" name="jurisdicciones" value="<?php echo $row['jurisdicciones']; ?>"></td></tr>
                <tr><td>materias:</td><td><input type="text" name="materias" value="<?php echo $row['materias']; ?>"></td></tr>
                <tr><td>Horario:</td><td><input type="text" name="horario" value="<?php echo $row['horario']; ?>"></td></tr>
                <tr><td>estado:</td><td><input type="text" name="estado" value="<?php echo $row['estado']; ?>"></td></tr>
                <tr><td>Contraseña:</td><td><input type="password" name="contrasena" value="<?php echo $row['contrasena']; ?>"></td></tr>
                <tr>
                    <td>Foto actual:</td>
                    <td>
                        <img src="/definitivo/PROYECTO/images/<?php echo $row['foto']; ?>" width="100"><br>
                        Cambiar foto: <input type="file" name="foto">
                    </td>
                </tr>
                <tr><td colspan="2"><input type="submit" value="Actualizar"></td></tr>
            </table>
        </form>
    </div>
</body>
</html>
