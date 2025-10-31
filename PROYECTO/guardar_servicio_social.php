<?php
session_start();
include("conexion.php");

// Verificar que el usuario sea administrador (secretaría)
if (!isset($_SESSION['cedula_admin'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cedula_admin = $_SESSION['cedula_admin'];
    
    // Obtener datos del formulario
    $estudiante_id = mysqli_real_escape_string($conexion, $_POST['estudiante_id']);
    $institucion = mysqli_real_escape_string($conexion, $_POST['institucion']);
    $supervisor_institucion = mysqli_real_escape_string($conexion, $_POST['supervisor_institucion']);
    $telefono_supervisor = mysqli_real_escape_string($conexion, $_POST['telefono_supervisor']);
    $correo_supervisor = mysqli_real_escape_string($conexion, $_POST['correo_supervisor']);
    $fecha_inicio = mysqli_real_escape_string($conexion, $_POST['fecha_inicio']);
    $fecha_fin = mysqli_real_escape_string($conexion, $_POST['fecha_fin']);
    $horas_requeridas = mysqli_real_escape_string($conexion, $_POST['horas_requeridas']);
    $observaciones = mysqli_real_escape_string($conexion, $_POST['observaciones']);
    
    // Validaciones
    $errores = array();
    
    // Verificar que el estudiante existe
    $query_estudiante = "SELECT * FROM estudiantes WHERE ID = '$estudiante_id'";
    $result_estudiante = mysqli_query($conexion, $query_estudiante);
    if (mysqli_num_rows($result_estudiante) == 0) {
        $errores[] = "El estudiante seleccionado no existe";
    }
    
    // Verificar que no tenga un servicio social activo
    $query_activo = "SELECT * FROM servicio_social WHERE estudiante_id = '$estudiante_id' AND estado IN ('pendiente', 'en_proceso')";
    $result_activo = mysqli_query($conexion, $query_activo);
    if (mysqli_num_rows($result_activo) > 0) {
        $errores[] = "El estudiante ya tiene un servicio social activo";
    }
    
    // Validar fechas
    if (strtotime($fecha_inicio) >= strtotime($fecha_fin)) {
        $errores[] = "La fecha de inicio debe ser anterior a la fecha de finalización";
    }
    
    if (strtotime($fecha_inicio) < strtotime(date('Y-m-d'))) {
        $errores[] = "La fecha de inicio no puede ser anterior a hoy";
    }
    
    // Validar horas requeridas
    if ($horas_requeridas < 1 || $horas_requeridas > 500) {
        $errores[] = "Las horas requeridas deben estar entre 1 y 500";
    }
    
    // Validar email
    if (!filter_var($correo_supervisor, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo del supervisor no es válido";
    }
    
    if (empty($errores)) {
        // Insertar el servicio social
        $query_insert = "INSERT INTO servicio_social (
                            estudiante_id, 
                            institucion, 
                            supervisor_institucion, 
                            telefono_supervisor, 
                            correo_supervisor, 
                            fecha_inicio, 
                            fecha_fin, 
                            horas_requeridas, 
                            horas_completadas, 
                            estado, 
                            observaciones, 
                            fecha_registro, 
                            registrado_por
                        ) VALUES (
                            '$estudiante_id',
                            '$institucion',
                            '$supervisor_institucion',
                            '$telefono_supervisor',
                            '$correo_supervisor',
                            '$fecha_inicio',
                            '$fecha_fin',
                            '$horas_requeridas',
                            0,
                            'pendiente',
                            '$observaciones',
                            NOW(),
                            '$cedula_admin'
                        )";
        
        if (mysqli_query($conexion, $query_insert)) {
            $servicio_id = mysqli_insert_id($conexion);
            
            // Obtener información del estudiante para la notificación
            $estudiante = mysqli_fetch_array($result_estudiante);
            
            // Crear notificación para el estudiante
            $mensaje_estudiante = "Se ha registrado tu servicio social en: $institucion. Período: " . 
                                date('d/m/Y', strtotime($fecha_inicio)) . " - " . 
                                date('d/m/Y', strtotime($fecha_fin)) . ". Horas requeridas: $horas_requeridas.";
            
            $query_notif_estudiante = "INSERT INTO notificaciones (
                                        usuario_tipo, 
                                        usuario_id, 
                                        titulo, 
                                        mensaje, 
                                        fecha_creacion, 
                                        leida
                                    ) VALUES (
                                        'estudiante',
                                        '$estudiante_id',
                                        'Servicio Social Registrado',
                                        '$mensaje_estudiante',
                                        NOW(),
                                        0
                                    )";
            mysqli_query($conexion, $query_notif_estudiante);
            
            // Crear notificación para el acudiente si existe
            if (!empty($estudiante['acudiente'])) {
                $query_acudiente = "SELECT * FROM acudientes WHERE cedula = '" . $estudiante['acudiente'] . "'";
                $result_acudiente = mysqli_query($conexion, $query_acudiente);
                
                if (mysqli_num_rows($result_acudiente) > 0) {
                    $acudiente = mysqli_fetch_array($result_acudiente);
                    $acudiente_id = $acudiente['ID'];
                    
                    $mensaje_acudiente = "Se ha registrado el servicio social de " . $estudiante['nombre'] . " " . $estudiante['apellidos'] . 
                                       " en: $institucion. Período: " . 
                                       date('d/m/Y', strtotime($fecha_inicio)) . " - " . 
                                       date('d/m/Y', strtotime($fecha_fin)) . ".";
                    
                    $query_notif_acudiente = "INSERT INTO notificaciones (
                                                usuario_tipo, 
                                                usuario_id, 
                                                titulo, 
                                                mensaje, 
                                                fecha_creacion, 
                                                leida
                                            ) VALUES (
                                                'acudiente',
                                                '$acudiente_id',
                                                'Servicio Social Registrado',
                                                '$mensaje_acudiente',
                                                NOW(),
                                                0
                                            )";
                    mysqli_query($conexion, $query_notif_acudiente);
                }
            }
            
            // Registrar en log de actividades (si existe la tabla)
            $query_log = "INSERT INTO logs_actividades (
                            usuario_tipo, 
                            usuario_id, 
                            accion, 
                            descripcion, 
                            fecha_hora
                        ) VALUES (
                            'administrador',
                            '$cedula_admin',
                            'REGISTRO_SERVICIO_SOCIAL',
                            'Registró servicio social para estudiante ID: $estudiante_id en $institucion',
                            NOW()
                        )";
            @mysqli_query($conexion, $query_log); // @ para evitar error si la tabla no existe
            
            header("Location: servicio_social.php?success=1");
            exit();
        } else {
            $error = "Error al registrar el servicio social: " . mysqli_error($conexion);
            header("Location: servicio_social.php?error=" . urlencode($error));
            exit();
        }
    } else {
        $error = implode(", ", $errores);
        header("Location: servicio_social.php?error=" . urlencode($error));
        exit();
    }
} else {
    header("Location: servicio_social.php");
    exit();
}
?>