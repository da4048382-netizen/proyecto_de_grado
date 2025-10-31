<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminación de  rector(a)</title>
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

        .message-box {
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
            margin-top: 15px;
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

<div class="message-box">
    <h2>Resultado de la Eliminación</h2>
    <table>
        <tr>
            <td>
                <?php
                include('conexion.php');

                if (isset($_GET['id'])) {
                    $id = $_GET['id'];

                    $res = mysqli_query($conexion, "SELECT foto FROM rector WHERE ID='$id'")
                           or die("<span style='color:red;'>❌ Error al consultar rector(a): " . mysqli_error($conexion) . "</span>");

                    if ($row = mysqli_fetch_assoc($res)) {
                        $foto = $row['foto'];

                        mysqli_query($conexion, "DELETE FROM rector   
                        
                 WHERE ID='$id'")
                            or die("<span style='color:red;'>❌ Error al eliminar coordinador(a): " . mysqli_error($conexion) . "</span>");

                        $ruta = $_SERVER['DOCUMENT_ROOT']."/definitivo/PROYECTO/images/".$foto;
                        if (!empty($foto) && file_exists($ruta)) {
                            unlink($ruta);
                        }

                        echo "✅ <strong>El rector fue eliminado correctamente.</strong>";
                    } else {
                        echo "⚠️ <strong>No se encontro el rector(a) con ID $id.</strong>";
                    }
                } else {
                    echo "⚠️ <strong>No se recibió el ID.</strong>";
                }
                ?>
            </td>
        </tr>
        <tr>
            <td>
                <a class="button" href="listarrectora.php">Volver  a mostrar el listado</a>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
