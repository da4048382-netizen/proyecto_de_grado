<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Eliminación</title>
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

        .confirm-box {
            background: #ffffffcc;
            border: 2px solid #000;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            padding: 30px;
            width: 90%;
            max-width: 600px;
            z-index: 3;
        }

        h2 {
            text-align: center;
            font-size: 1.8em;
            color: #000;
            margin-bottom: 25px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 15px;
            font-size: 1.1em;
            text-align: center;
        }

        a.button {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px 10px;
            text-decoration: none;
            font-weight: bold;
            color: #fff;
            background-color: #1e88e5;
            border: 2px solid #000;
            border-radius: 6px;
            transition: background-color 0.3s;
        }

        a.button:hover {
            background-color: #1565c0;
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

<div class="confirm-box">
    <?php
    include('conexion.php');

    if (!isset($_GET['code'])) {
        die("<p style='color:red;'>No se recibió ningún ID.</p>");
    }

    $id = $_GET['code'];

    $res = mysqli_query($conexion, "SELECT * FROM personal WHERE ID ='$id'")
           or die("Problemas en el select: " . mysqli_error($conexion));

    if (mysqli_num_rows($res) === 0) {
        die("<p style='color:red;'>No se encontró ningún usuario del personal con ID $id.</p>");
    }

    $row = mysqli_fetch_assoc($res);
    $nombre = $row['nombre'];
    ?>

    <h2>Confirmar Eliminación</h2>
    <table>
        <tr>
            <td colspan="2">¿Está seguro de que desea eliminar el registro del  usuario del personal <strong><?php echo $nombre; ?></strong> con ID <strong><?php echo $id; ?></strong>?</td>
        </tr>
        <tr>
            <td><a class="button" href="confirmareliminarperso.php?id=<?php echo $id; ?>">Sí, eliminar</a></td>
            <td><a class="button" href="listarpersonal.php">No, cancelar</a></td>
        </tr>
    </table>
</div>

</body>
</html>
