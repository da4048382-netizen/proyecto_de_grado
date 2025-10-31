<?php
include("../includes/conexion.php");

$dia = $_GET['dia'];

$query = "SELECT h.hora, c.nombre AS curso, m.nombre AS materia, p.nombre AS profesor
          FROM horarios h
          JOIN cursos c ON h.curso_id=c.id
          JOIN materias m ON h.materia_id=m.id
          JOIN profesores p ON h.profesor_id=p.id
          WHERE h.dia='$dia'
          ORDER BY h.hora, c.nombre";
$res = mysqli_query($conexion,$query);

$horario = [];
while($row = mysqli_fetch_assoc($res)){
    $horario[$row['hora']][$row['curso']] = $row['materia']." (".$row['profesor'].")";
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Horario <?php echo $dia; ?></title>
  <style>
    body{font-family:Arial;}
    table {border-collapse: collapse; width:100%;}
    th,td {border:1px solid black; padding:5px; text-align:center;}
  </style>
</head>
<body onload="window.print()">
  <h2>Horario del día <?php echo $dia; ?></h2>
  <table>
    <tr>
      <th>Hora</th>
      <?php
      $cursos = mysqli_query($conexion,"SELECT nombre FROM cursos ORDER BY nombre");
      while($c = mysqli_fetch_assoc($cursos)) echo "<th>".$c['nombre']."</th>";
      ?>
    </tr>
    <?php foreach($horario as $hora=>$materias): ?>
    <tr>
      <td><?php echo $hora; ?></td>
      <?php
      $cursos2 = mysqli_query($conexion,"SELECT nombre FROM cursos ORDER BY nombre");
      while($c = mysqli_fetch_assoc($cursos2)){
        echo "<td>".($materias[$c['nombre']] ?? "")."</td>";
      }
      ?>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
