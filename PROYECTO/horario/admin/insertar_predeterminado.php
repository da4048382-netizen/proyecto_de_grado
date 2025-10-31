<?php
include("../includes/conexion.php");

// Definir cursos de prueba
$cursos = ["6°A","7°A","8°A","9°A","10°A","11°A"];

// Definir bloques (6 clases + descanso)
$bloques = [
  ["12:00","12:55"],
  ["12:55","13:50"],
  ["13:50","14:45"],
  ["14:45","15:15","DESCANSO"], // descanso fijo
  ["15:15","16:10"],
  ["16:10","17:05"],
  ["17:05","18:00"]
];

// Materias de prueba (6 materias distintas)
$materias_demo = ["Matemáticas","Español","Inglés","Ciencias","Sociales","Arte"];

// Limpiar horarios previos
mysqli_query($conexion,"DELETE FROM horarios");

// Insertar predeterminado para cada curso y cada día (Lunes-Viernes)
$dias = ["LUNES","MARTES","MIERCOLES","JUEVES","VIERNES"];

foreach($dias as $dia){
  foreach($cursos as $curso){
    // Buscar ID curso
    $qcurso = mysqli_query($conexion,"SELECT id FROM cursos WHERE nombre='$curso' LIMIT 1");
    if(mysqli_num_rows($qcurso)==0) continue;
    $curso_row = mysqli_fetch_assoc($qcurso);
    $curso_id = $curso_row['id'];

    $materia_index = 0;

    foreach($bloques as $b){
      $hi = $b[0];
      $hf = $b[1];

      // Caso descanso
      if(isset($b[2]) && $b[2]=="DESCANSO"){
        // guardamos como evento especial
        mysqli_query($conexion,"INSERT INTO eventos (curso_id,dia,hora_inicio,hora_fin,descripcion)
          VALUES('$curso_id','$dia','$hi','$hf','DESCANSO')");
        continue;
      }

      // Materia asignada (rotamos las de prueba)
      $mat_nombre = $materias_demo[$materia_index % count($materias_demo)];

      // Buscar materia_id
      $qmat = mysqli_query($conexion,"SELECT id FROM materias WHERE nombre='$mat_nombre' LIMIT 1");
      if(mysqli_num_rows($qmat)==0){
        // Si no existe, la creamos y le asignamos un profe random
        $qprofe = mysqli_query($conexion,"SELECT id FROM profesores ORDER BY RAND() LIMIT 1");
        $profe = mysqli_fetch_assoc($qprofe);
        $profe_id = $profe['id'];
        mysqli_query($conexion,"INSERT INTO materias(nombre,horas_semana,profesor_id) 
          VALUES('$mat_nombre',4,'$profe_id')");
        $mat_id = mysqli_insert_id($conexion);
      } else {
        $m = mysqli_fetch_assoc($qmat);
        $mat_id = $m['id'];
      }

      // Insertamos la clase
      mysqli_query($conexion,"INSERT INTO horarios (dia,curso_id,hora_inicio,hora_fin,materia_id)
        VALUES('$dia','$curso_id','$hi','$hf','$mat_id')");

      $materia_index++;
    }
  }
}

echo "✅ Horarios predeterminados insertados en la BD con descanso y 6 materias por curso.";
?>
