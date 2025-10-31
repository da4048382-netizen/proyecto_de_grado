<?php
session_start();
include("conexion.php");

// Verificar que el usuario sea un maestro
if (!isset($_SESSION['cedula_maestro'])) {
    header("Location: loginmaes.php");
    exit();
}

$cedula_maestro = $_SESSION['cedula_maestro'];

// Obtener información del maestro
$query_maestro = "SELECT * FROM maestros WHERE cedula = '$cedula_maestro'";
$result_maestro = mysqli_query($conexion, $query_maestro);
$maestro = mysqli_fetch_array($result_maestro);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibir datos del formulario
    $estudiante_id = mysqli_real_escape_string($conexion, $_POST['estudiante_id']);
    $materia = mysqli_real_escape_string($conexion, $_POST['materia']);
    $periodo = mysqli_real_escape_string($conexion, $_POST['periodo']);
    $rendimiento_academico = mysqli_real_escape_string($conexion, $_POST['rendimiento_academico']);
    $llegadas_tarde = intval($_POST['llegadas_tarde']);
    $observaciones_tardanzas = mysqli_real_escape_string($conexion, $_POST['observaciones_tardanzas']);
    $recomendaciones = mysqli_real_escape_string($conexion, $_POST['recomendaciones']);
    $consolidado_notas = mysqli_real_escape_string($conexion, $_POST['consolidado_notas']);
    $maestro_id = $maestro['ID'];

    // Validar que el estudiante existe
    $query_estudiante = "SELECT * FROM estudiantes WHERE ID = '$estudiante_id'";
    $result_estudiante = mysqli_query($conexion, $query_estudiante);
    
    if (mysqli_num_rows($result_estudiante) == 0) {
        header("Location: informes_academicos.php?error=Estudiante no encontrado");
        exit();
    }

    // Insertar el informe
    $query_insert = "INSERT INTO informes_academicos 
                     (estudiante_id, maestro_id, materia, periodo, rendimiento_academico, 
                      llegadas_tarde, observaciones_tardanzas, recomendaciones, consolidado_notas) 
                     VALUES 
                     ('$estudiante_id', '$maestro_id', '$materia', '$periodo', '$rendimiento_academico', 
                      '$llegadas_tarde', '$observaciones_tardanzas', '$recomendaciones', '$consolidado_notas')";

    if (mysqli_query($conexion, $query_insert)) {
        // Crear notificación para el estudiante
        $estudiante = mysqli_fetch_array($result_estudiante);
        $titulo_notif = "Nuevo informe académico disponible";
        $mensaje_notif = "Se ha creado un nuevo informe académico para la materia: $materia ($periodo)";
        
        $query_notif = "INSERT INTO notificaciones (usuario_tipo, usuario_id, titulo, mensaje, tipo) 
                        VALUES ('estudiante', '$estudiante_id', '$titulo_notif', '$mensaje_notif', 'info')";
        mysqli_query($conexion, $query_notif);

        // Crear notificación para el acudiente si existe
        if (!empty($estudiante['acudiente'])) {
            $query_acudiente = "SELECT ID FROM acudientes WHERE estudiantes LIKE '%{$estudiante['nombre']} {$estudiante['apellidos']}%'";
            $result_acudiente = mysqli_query($conexion, $query_acudiente);
            
            if ($acudiente = mysqli_fetch_array($result_acudiente)) {
                $query_notif_acu = "INSERT INTO notificaciones (usuario_tipo, usuario_id, titulo, mensaje, tipo) 
                                    VALUES ('acudiente', '{$acudiente['ID']}', '$titulo_notif', '$mensaje_notif', 'info')";
                mysqli_query($conexion, $query_notif_acu);
            }
        }

        header("Location: informes_academicos.php?success=1");
    } else {
        header("Location: informes_academicos.php?error=" . urlencode(mysqli_error($conexion)));
    }
} else {
    header("Location: informes_academicos.php");
}
?>