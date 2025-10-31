<?php
include("../includes/conexion.php");

// Día seleccionado por fecha
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date("Y-m-d");
$dia_semana = strtoupper(date("l", strtotime($fecha))); // en inglés
$dias_trad = [
  "MONDAY" => "LUNES",
  "TUESDAY" => "MARTES",
  "WEDNESDAY" => "MIERCOLES",
  "THURSDAY" => "JUEVES",
  "FRIDAY" => "VIERNES",
  "SATURDAY" => "SABADO",
  "SUNDAY" => "DOMINGO"
];
$dia = $dias_trad[$dia_semana];

// Si es sábado o domingo
if($dia=="SABADO" || $dia=="DOMINGO"){
  die("<h2 align='center'>❌ Los horarios solo están disponibles de lunes a viernes</h2>
       <p align='center'><a href='horario.php'>↩️ Volver</a></p>");
}

// Cursos
$cursos = mysqli_query($conexion, "SELECT * FROM cursos ORDER BY id");

// Bloques fijos
$bloques = [
  ["12:00:00","12:55:00"],
  ["12:55:00","13:50:00"],
  ["13:50:00","14:45:00"],
  ["14:45:00","15:15:00","DESCANSO"],
  ["15:15:00","16:10:00"],
  ["16:10:00","17:05:00"],
  ["17:05:00","18:00:00"]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Horario Institucional - <?php echo $dia; ?></title>
  <style>
    table { border-collapse: collapse; width: 100%; margin: 20px auto; }
    th, td { border: 1px solid #333; padding: 8px; text-align: center; }
    th { background: #ddd01bff; color: #fff; }
    .descanso { background: #fdd835; font-weight: bold; }
  </style>
</head>
<body>
  <h1 align="center">Horario Institucional - <?php echo ucfirst(strtolower($dia)); ?></h1>

  <!-- Selector de fecha -->
  <form method="get" align="center">
    <label for="fecha">Selecciona una fecha:</label>
    <input type="date" name="fecha" id="fecha" value="<?php echo $fecha; ?>">
    <button type="submit">Ver</button>
  </form>

  <!-- Tabla -->
  <table>
    <tr>
      <th>Hora</th>
      <?php while($curso = mysqli_fetch_assoc($cursos)): ?>
        <th><?php echo $curso['nombre']; ?></th>
      <?php endwhile; ?>
    </tr>

    <?php
    mysqli_data_seek($cursos, 0);
    foreach($bloques as $b){
      $hi = $b[0];
      $hf = $b[1];
      $es_descanso = isset($b[2]) && $b[2]=="DESCANSO";

      echo "<tr>";
      echo "<td>".substr($hi,0,5)." - ".substr($hf,0,5)."</td>";

      mysqli_data_seek($cursos, 0);
      while($curso = mysqli_fetch_assoc($cursos)){
        if($es_descanso){
          echo "<td class='descanso'>DESCANSO</td>";
        } else {
          $cid = $curso['id'];
          $q = mysqli_query($conexion,"SELECT m.nombre AS materia,p.nombre AS profesor 
                                        FROM horarios h
                                        LEFT JOIN materias m ON h.materia_id=m.id
                                        LEFT JOIN profesores p ON m.profesor_id=p.id
                                        WHERE h.curso_id='$cid' AND h.dia='$dia'
                                        AND h.hora_inicio='$hi' AND h.hora_fin='$hf'
                                        LIMIT 1");
          if(mysqli_num_rows($q)>0){
            $row = mysqli_fetch_assoc($q);
            echo "<td>".$row['materia']."<br><small>(".$row['profesor'].")</small></td>";
          } else {
            echo "<td>-</td>";
          }
        }
      }
      echo "</tr>";
    }
    ?>

    <!-- Botones Modificar -->
    <tr>
      <td></td>
      <?php
      mysqli_data_seek($cursos, 0);
      while($curso = mysqli_fetch_assoc($cursos)){
        echo "<td><a href='modificar.php?curso_id=".$curso['id']."&dia=$dia'>Modificar</a></td>";
      }
      ?>
    </tr>
  </table>
</body>
</html>
