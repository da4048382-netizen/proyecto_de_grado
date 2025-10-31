<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Estudiantes</title>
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
            padding: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 2em;
            color: #000;
        }

        .search-container {
            width: 80%;
            max-width: 1000px;
            margin: 0 auto 25px auto;
            display: flex;
            justify-content: flex-end;
        }

        .search-container input[type="text"] {
            padding: 10px;
            border: 2px solid #000;
            border-radius: 6px 0 0 6px;
            width: 250px;
            font-size: 1em;
        }

        .search-container button {
            padding: 10px 15px;
            border: 2px solid #000;
            background-color: #1e88e5;
            color: white;
            border-radius: 0 6px 6px 0;
            cursor: pointer;
        }

        .search-container button:hover {
            background-color: #1565c0;
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fffde7;
        }

        th, td {
            padding: 10px;
            border: 1px solid #000;
            text-align: center;
        }

        th {
            background-color: #fff9c4;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #fffde7;
        }

        tr:nth-child(odd) {
            background-color: #ffffff;
        }

        a {
            color: #1e88e5;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        img {
            border-radius: 6px;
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
    <img src="organizacion.JPEG" alt="logo" class="bg-logo">

<h2>Listado de Estudiantes</h2>

<div class="search-container">
    <input type="text" id="searchInput" placeholder="🔍 Buscar estudiante...">
    <button onclick="searchTable()">Buscar</button>
</div>

<?php
include('conexion.php');
$result = mysqli_query($conexion, "SELECT * FROM estudiantes") or die("Problemas en el select: " . mysqli_error($conexion));

echo "<table id='estudiantesTable'>";
echo "<tr>
        <th>ID</th>
        <th>Documento</th>
        <th>Nombre</th>
        <th>Apellidos</th>
        <th>Fecha Nacimiento</th>
        <th>Teléfono</th>
        <th>Correo</th>
        <th>Dirección</th>
        <th>Estrato</th>
        <th>Grado</th>
        <th>Matrícula</th>
        <th>Registro</th>
        <th>Acudiente</th>
        <th>Estado</th>
        <th>Población</th>
        <th>Horario</th>
        <th>Contraseña</th>
        <th>Foto</th>
        <th>Modificar</th>
        <th>Eliminar</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    $imgPath = '/definitivo/PROYECTO/images/' . $row['foto'];
    echo "<tr>
        <td>{$row['ID']}</td>
        <td>{$row['documento']}</td>
        <td>{$row['nombre']}</td>
        <td>{$row['apellidos']}</td>
        <td>{$row['fecha_nacimiento']}</td>
        <td>{$row['telefono']}</td>
        <td>{$row['correo']}</td>
        <td>{$row['direccion']}</td>
        <td>{$row['estrato']}</td>
        <td>{$row['grado']}</td>
        <td>{$row['matricula']}</td>
        <td>{$row['registro']}</td>
        <td>{$row['acudiente']}</td>
        <td>{$row['estado']}</td>
        <td>{$row['poblacion']}</td>
        <td>{$row['horario']}</td>
        <td>{$row['contrasena']}</td>
        <td><img src=\"$imgPath\" width=\"100\"></td>
        <td><a href=\"modificarEST.php?code={$row['ID']}\">Modificar</a></td>
        <td><a href=\"eliminarESTUDIANTE.php?code={$row['ID']}\">Eliminar</a></td>
    </tr>";
}
echo "</table>";
?>

<script>
    function searchTable() {
        const input = document.getElementById("searchInput").value.toLowerCase();
        const rows = document.querySelectorAll("#estudiantesTable tr:not(:first-child)");

        rows.forEach(row => {
            const cells = row.querySelectorAll("td");
            let found = false;

            cells.forEach(cell => {
                if (cell.textContent.toLowerCase().includes(input)) {
                    found = true;
                }
            });

            row.style.display = found ? "" : "none";
        });
    }
</script>

</body>
</html>
