


<?php
include("../includes/conexion.php");

// ====================
// 1. Recibir datos
// ====================
$curso = $_POST['curso'];
$dia = $_POST['dia'];

$evento_nombre = ($_POST['hay_evento'] == "si") ? $_POST['evento_nombre'] : null;
$evento_inicio = $_POST['evento_inicio'] ?? null;
$evento_fin    = $_POST['evento_fin'] ?? null;

$profes_fuera = $_POST['profesores_fuera'] ?? [];

// ====================
// 2. Jornada fija
// ====================
$jornada_inicio = "12:00:00";
$jornada_fin    = "18:00:00";
$descanso_pred  = ["14:45:00","15:15:00"]; // default

// ====================
// 3. Cargar materias del curso
// ====================
$q = "SELECT m.id, m.nombre, p.nombre AS profesor
      FROM materias m
      JOIN profesores p ON m.profesor_id=p.id";
$res = mysqli_query($conexion,$q);
$materias = [];
while($row = mysqli_fetch_assoc($res)){
  if(!in_array($row['id'],$profes_fuera)){
    $materias[] = $row;
  }
}

// ====================
// 4. Construir bloques
// ====================
$bloques = [];

// 4.1 Agregar evento si existe
if($evento_nombre && $evento_inicio && $evento_fin){
  $bloques[] = [
    "inicio"=>$evento_inicio,
    "fin"=>$evento_fin,
    "tipo"=>"evento",
    "texto"=>"Evento: $evento_nombre"
  ];
}

// 4.2 Insertar descanso (si choca con evento se mueve)
$desc_ini = $descanso_pred[0];
$desc_fin = $descanso_pred[1];

// Revisa si choca con evento
if($evento_nombre && !($desc_fin <= $evento_inicio || $desc_ini >= $evento_fin)){
  // se mueve a después del evento
  $desc_ini = date("H:i:s", strtotime($evento_fin));
  $desc_fin = date("H:i:s", strtotime($evento_fin) + 30*60);
  // límite hasta las 18:00
  if($desc_fin > $jornada_fin){
    // si no cabe al final, lo mueve antes del evento
    $desc_ini = date("H:i:s", strtotime($evento_inicio) - 30*60);
    $desc_fin = $evento_inicio;
  }
}

$bloques[] = [
  "inicio"=>$desc_ini,
  "fin"=>$desc_fin,
  "tipo"=>"descanso",
  "texto"=>"Descanso"
];

// ====================
// 5. Generar clases en los huecos
// ====================

// Ordenar bloques fijos
usort($bloques,function($a,$b){return strcmp($a['inicio'],$b['inicio']);});

// Crear lista de huecos entre jornada_inicio y jornada_fin
$huecos = [];
$prev = $jornada_inicio;
foreach($bloques as $b){
  if($prev < $b['inicio']){
    $huecos[] = ["inicio"=>$prev,"fin"=>$b['inicio']];
  }
  $prev = $b['fin'];
}
if($prev < $jornada_fin){
  $huecos[] = ["inicio"=>$prev,"fin"=>$jornada_fin];
}

// Repartir materias en los huecos
$i = 0; // índice materia
foreach($huecos as $h){
  $inicio = strtotime($h['inicio']);
  $fin    = strtotime($h['fin']);
  $dur_total = $fin - $inicio;

  // Calcular cuántas clases caben
  $num_clases = floor($dur_total / (45*60)); // mínimo 45 min
  if($num_clases <= 0) continue;

  $duracion = floor($dur_total / $num_clases);

  for($j=0;$j<$num_clases;$j++){
    if(!isset($materias[$i])) break; // no más materias
    $ini = $inicio + $j*$duracion;
    $fin_b = $ini + $duracion;

    $bloques[] = [
      "inicio"=>date("H:i:s",$ini),
      "fin"=>date("H:i:s",$fin_b),
      "tipo"=>"clase",
      "texto"=>$materias[$i]['nombre']." (".$materias[$i]['profesor'].")"
    ];

    $i++;
  }
}

// ====================
// 6. Ordenar y mostrar
// ====================
usort($bloques,function($a,$b){return strcmp($a['inicio'],$b['inicio']);});

echo "<h2>Horario generado automáticamente ($curso - $dia)</h2>";
echo "<table border='1' width='80%'>";
echo "<tr><th>Inicio</th><th>Fin</th><th>Actividad</th></tr>";
foreach($bloques as $b){
  echo "<tr>";
  echo "<td>{$b['inicio']}</td><td>{$b['fin']}</td><td>{$b['texto']}</td>";
  echo "</tr>";
}
echo "</table>";

echo "<br><form method='POST' action='guardar.php'>";
echo "<input type='hidden' name='curso' value='$curso'>";
echo "<input type='hidden' name='dia' value='$dia'>";
foreach($bloques as $b){
  if($b['tipo']=="clase"){
    echo "<input type='hidden' name='materias[]' value='{$b['texto']}'>";
    echo "<input type='hidden' name='hora_inicio[]' value='{$b['inicio']}'>";
    echo "<input type='hidden' name='hora_fin[]' value='{$b['fin']}'>";
  }
}
echo "<button type='submit' name='accion' value='guardar'>📥 Cargar horario generado</button>";
echo "</form>";

echo "<br><a href='modificar.php?curso=$curso&dia=$dia'>⬅️ Volver al formulario</a>";
