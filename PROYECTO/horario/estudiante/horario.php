<?php
include("../includes/conexion.php");
// session_start(); // <- se activará cuando uses login

// =================================
// 1. (Modo prueba) curso fijo
// =================================
$curso_id = isset($_GET['curso_id']) ? intval($_GET['curso_id']) : 1;

// =================================
// 2. Fecha y día
// =================================
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date("Y-m-d");
$dias_trad = [
  "MONDAY" => "LUNES",
  "TUESDAY" => "MARTES",
  "WEDNESDAY" => "MIERCOLES",
  "THURSDAY" => "JUEVES",
  "FRIDAY" => "VIERNES",
  "SATURDAY" => "SABADO",
  "SUNDAY" => "DOMINGO"
];
$dia = $dias_trad[strtoupper(date("l", strtotime($fecha)))];

if($dia == "SABADO" || $dia == "DOMINGO"){
  die("<h2 align='center'>❌ Solo se muestran horarios de lunes a viernes</h2>");
}

// =================================
// 3. Datos del curso
// =================================
$c = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT * FROM cursos WHERE id=$curso_id"));

// =================================
// 4. Bloques fijos
// =================================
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
<title>Horario del Estudiante - <?= $c['nombre']; ?></title>
<style>
  body { font-family: Arial; text-align: center; }
  table { border-collapse: collapse; width: 85%; margin: auto; }
  th, td { border: 1px solid #333; padding: 8px; text-align: center; }
  th { background: rgba(241, 229, 49, 1); color: white; }
  .descanso { background: #fdd835; font-weight: bold; }
  button { margin: 10px; padding: 8px 15px; border: none; background: #0066cc; color: white; border-radius: 5px; cursor:pointer; }
  @media print { button, form { display: none; } }
</style>
</head>
<body>

<h1>Horario del Curso: <?= $c['nombre']; ?></h1>
<h3><?= $dia; ?> — <?= $fecha; ?></h3>

<form method="get">
  <label>Curso:</label>
  <select name="curso_id">
    <?php
    $cursos = mysqli_query($conexion,"SELECT * FROM cursos ORDER BY nombre");
    while($r = mysqli_fetch_assoc($cursos)){
      $sel = ($r['id']==$curso_id)?"selected":"";
      echo "<option value='{$r['id']}' $sel>{$r['nombre']}</option>";
    }
    ?>
  </select>
  <input type="date" name="fecha" value="<?= $fecha; ?>">
  <button type="submit">Ver</button>
</form>

<button onclick="window.print()">🖨️ Imprimir</button>

<table>
  <tr><th>Hora</th><th>Materia</th><th>Profesor</th></tr>
  <?php
  foreach($bloques as $b){
    $hi = $b[0];
    $hf = $b[1];
    $es_descanso = isset($b[2]) && $b[2]=="DESCANSO";

    echo "<tr>";
    echo "<td>".substr($hi,0,5)." - ".substr($hf,0,5)."</td>";

    if($es_descanso){
      echo "<td colspan='2' class='descanso'>DESCANSO</td>";
    } else {
      $q = mysqli_query($conexion, "
        SELECT m.nombre AS materia, p.nombre AS profesor
        FROM horarios h
        LEFT JOIN materias m ON h.materia_id = m.id
        LEFT JOIN profesores p ON m.profesor_id = p.id
        WHERE h.curso_id = $curso_id
        AND h.dia='$dia'
        AND h.hora_inicio='$hi' AND h.hora_fin='$hf'
        LIMIT 1
      ");
      if(mysqli_num_rows($q)>0){
        $row = mysqli_fetch_assoc($q);
        echo "<td>".$row['materia']."</td><td>".$row['profesor']."</td>";
      } else {
        echo "<td>-</td><td>-</td>";
      }
    }

    echo "</tr>";
  }
  ?>
</table>
</body>
</html>
