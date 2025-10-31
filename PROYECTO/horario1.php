<?php
session_start();
include("conexion.php");

// Simulación de roles (en tu login real esto vendrá de BD)
if (!isset($_SESSION['rol'])) {
    $_SESSION['rol'] = "admin"; // cambiar a "estudiante" o "profesor" para probar
}
$rol = $_SESSION['rol'];

$diaSeleccionado = $_GET['dia'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horario Académico</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff9e6; margin: 0; }
        h1 { background: #f4a300; color: white; padding: 15px; text-align: center; }
        .calendar { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin: 20px; }
        .day { border: 2px solid black; padding: 20px; background: #fff; text-align: center; }
        .day button { margin-top: 10px; background: #f4a300; border: none; padding: 8px 12px; color: white; cursor: pointer; border-radius: 5px; }
        .container { display: flex; gap: 20px; margin: 20px; }
        .formulario, .vista { border: 2px solid black; padding: 15px; flex: 1; background: white; border-radius: 10px; }
        label { display: block; margin-top: 5px; }
        input, select { width: 100%; padding: 5px; margin: 5px 0; }
        button[type=submit] { background: #f4a300; border: none; color: white; padding: 8px 12px; cursor: pointer; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: center; }
    </style>
</head>
<body>

<h1>📅 HORARIO ACADÉMICO</h1>

<!-- Calendario (solo lunes a viernes) -->
<div class="calendar">
    <?php
    $dias = ["Lunes","Martes","Miércoles","Jueves","Viernes"];
    foreach ($dias as $dia) {
        echo "<div class='day'>
                <strong>$dia</strong><br>
                <a href='horario.php?dia=$dia'><button>Ver Horario</button></a>
              </div>";
    }
    ?>
</div>

<?php if ($diaSeleccionado): ?>
<div class="container">
    
    <!-- Formulario solo para ADMIN -->
    <?php if ($rol === "admin"): ?>
    <div class="formulario">
        <h2>📌 Formulario (<?php echo $diaSeleccionado; ?>)</h2>
        <form action="guardar_horario.php" method="POST">
            <input type="hidden" name="dia" value="<?php echo $diaSeleccionado; ?>">
            <label>Grado:</label>
            <select name="grado">
                <option>6°</option><option>7°</option><option>8°</option><option>9°</option><option>10°</option><option>11°</option>
            </select>
            <label>Materia:</label>
            <input type="text" name="materia" required>
            <label>Profesor:</label>
            <input type="text" name="profesor" required>
            <label>Hora Inicio:</label>
            <input type="time" name="hora_inicio" required>
            <label>Hora Fin:</label>
            <input type="time" name="hora_fin" required>
            <button type="submit">Guardar</button>
        </form>
    </div>
    <?php endif; ?>

    <!-- Vista de horario -->
    <div class="vista">
        <h2>📖 Horario del <?php echo $diaSeleccionado; ?></h2>
        <table>
            <tr><th>Grado</th><th>Materia</th><th>Profesor</th><th>Hora Inicio</th><th>Hora Fin</th></tr>
            <?php
            $sql = "SELECT * FROM horarios WHERE dia='$diaSeleccionado' ORDER BY hora_inicio";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($fila = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$fila['grado']}</td>
                            <td>{$fila['materia']}</td>
                            <td>{$fila['profesor']}</td>
                            <td>{$fila['hora_inicio']}</td>
                            <td>{$fila['hora_fin']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No hay clases registradas</td></tr>";
            }
            ?>
        </table>
        <br>
        <button onclick="window.print()">🖨 Imprimir</button>
    </div>
</div>
<?php endif; ?>

</body>
</html>
