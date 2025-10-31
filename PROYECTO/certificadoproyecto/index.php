<!DOCTYPE html>
<html lang="es">
<head>
<body>
<img src="escudo.jpg" alt="logo" class="bg-logo">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>titulo</title> 
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            margin: auto;
            border-collapse: collapse;
        }
        td, th {
            padding: 10px;
            border: 1px solid black;
        }
        .bg-logo {
            position: absolute;
            top: 50px;
            right: 50px;
            width: 120px;
            opacity: 0.9;
            filter: brightness(1.4) contrast(1.2);
            z-index: 2;
        }
    </style>     
</head

    
    <form method="GET" action="">
        <table>
            <tr>
                <td>Grado:</td>
                <td>
                    <select name="grado" id="grado">
                        <option value="">seleccionar grado</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                        <option value="11">11</option>
                    </select>
                </td>
                <td><input type="submit" value="buscar"></td>
            </tr>
        </table>
    </form>

    <br><br>

    <?php
    include('conexion.php');

    
    $grado = isset($_GET['grado']) && $_GET['grado'] !== '' ? $_GET['grado'] : null;

  
   if ($grado) {
    $query = "SELECT documento, nombre, apellidos, grado, certificado FROM estudiantes WHERE grado = '$grado'";
} else {
    $query = "SELECT documento, nombre, apellidos, grado, certificado FROM estudiantes";
}

    $result = mysqli_query($conexion, $query) or die("Error en la consulta: " . mysqli_error($conexion));

    echo "<table border='1' width='70%'>\n";
    echo "<tr><th>Nombre Completo</th><th>Documento</th><th>Grado</th><th>Certificado</th></tr>\n";

    $hayResultados = false;
    while ($row = mysqli_fetch_array($result)) {
      $hayResultados = true;
      $nombrecompleto = $row['nombre'] . " " . $row['apellidos'];
      echo "<tr>
              <td>$nombrecompleto</td>
              <td>{$row['documento']}</td>
              <td>{$row['grado']}</td>
              <td><a href='certificado.php?certificado=" . urlencode($row['certificado']) . "&nombre=" . urlencode($row['nombre']) . "&apellidos=" . urlencode($row['apellidos']) . "&documento=" . urlencode($row['documento']) . "' target='_blank'>Ver certificado</a></td>
            </tr>\n";
  }
  

    if (!$hayResultados) {
        echo "<tr><td colspan='4' style='text-align: center;'>No esta incluida en la base de datos</td></tr>";
    }

    echo "</table>";
    ?>

</body>
</html>

