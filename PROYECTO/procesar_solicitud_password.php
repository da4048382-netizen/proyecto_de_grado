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
    $accion = mysqli_real_escape_string($conexion, $_POST['accion']);
    $solicitud_id = mysqli_real_escape_string($conexion, $_POST['solicitud_id']);
    $observaciones = mysqli_real_escape_string($conexion, $_POST['observaciones']);
    
    // Obtener información de la solicitud
    $query_solicitud = "SELECT * FROM solicitudes_password WHERE id = '$solicitud_id' AND estado = 'pendiente'";
    $result_solicitud = mysqli_query($conexion, $query_solicitud);
    
    if (mysqli_num_rows($result_solicitud) == 0) {
        header("Location: gestionar_solicitudes_password.php?error=Solicitud no encontrada o ya procesada");
        exit();
    }
    
    $solicitud = mysqli_fetch_array($result_solicitud);
    
    if ($accion == 'aprobar') {
        $nueva_password = mysqli_real_escape_string($conexion, $_POST['nueva_password']);
        
        if (empty($nueva_password)) {
            header("Location: gestionar_solicitudes_password.php?error=Debe proporcionar una nueva contraseña");
            exit();
        }
        
        // Actualizar la contraseña en la tabla correspondiente según el tipo de usuario
        $password_hash = md5($nueva_password); // Usando MD5 como en el sistema original
        $tabla_usuario = '';
        $campo_password = 'password';
        $campo_id = '';
        
        switch ($solicitud['tipo_usuario']) {
            case 'estudiante':
                $tabla_usuario = 'estudiantes';
                $campo_id = 'documento';
                break;
            case 'acudiente':
                $tabla_usuario = 'acudientes';
                $campo_id = 'cedula';
                break;
            case 'maestro':
                $tabla_usuario = 'maestros';
                $campo_id = 'cedula';
                break;
            case 'coordinadora':
                $tabla_usuario = 'coordinadora';
                $campo_id = 'cedula';
                break;
            case 'psicologo':
                $tabla_usuario = 'psicologo';
                $campo_id = 'cedula';
                break;
            case 'rector':
                $tabla_usuario = 'rector';
                $campo_id = 'cedula';
                break;
            default:
                header("Location: gestionar_solicitudes_password.php?error=Tipo de usuario no válido");
                exit();
        }
        
        // Actualizar la contraseña del usuario
        $query_update_password = "UPDATE $tabla_usuario SET $campo_password = '$password_hash' WHERE $campo_id = '" . $solicitud['documento_usuario'] . "'";
        
        if (mysqli_query($conexion, $query_update_password)) {
            // Actualizar el estado de la solicitud
            $query_update_solicitud = "UPDATE solicitudes_password SET 
                                        estado = 'aprobada',
                                        nueva_password = '$nueva_password',
                                        observaciones_admin = '$observaciones',
                                        procesado_por = '$cedula_admin',
                                        fecha_procesamiento = NOW()
                                      WHERE id = '$solicitud_id'";
            
            if (mysqli_query($conexion, $query_update_solicitud)) {
                // Crear notificación para el usuario
                $mensaje_usuario = "Tu solicitud de recuperación de contraseña ha sido aprobada. " .
                                 "Tu nueva contraseña temporal es: $nueva_password. " .
                                 "Te recomendamos cambiarla una vez que ingreses al sistema.";
                
                $query_notif = "INSERT INTO notificaciones (
                                  usuario_tipo,
                                  usuario_id,
                                  titulo,
                                  mensaje,
                                  fecha_creacion,
                                  leida
                              ) VALUES (
                                  '" . $solicitud['tipo_usuario'] . "',
                                  '" . $solicitud['usuario_id'] . "',
                                  'Contraseña Actualizada',
                                  '$mensaje_usuario',
                                  NOW(),
                                  0
                              )";
                mysqli_query($conexion, $query_notif);
                
                // Simular envío de email (en un sistema real, aquí se enviaría el email)
                // Por ahora, solo registramos en el log
                $query_log = "INSERT INTO logs_actividades (
                                usuario_tipo,
                                usuario_id,
                                accion,
                                descripcion,
                                fecha_hora
                            ) VALUES (
                                'administrador',
                                '$cedula_admin',
                                'APROBAR_RECUPERACION_PASSWORD',
                                'Aprobó solicitud de recuperación de contraseña para: " . $solicitud['nombre_completo'] . " (" . $solicitud['tipo_usuario'] . ")',
                                NOW()
                            )";
                @mysqli_query($conexion, $query_log);
                
                header("Location: gestionar_solicitudes_password.php?success=Solicitud aprobada y contraseña actualizada");
                exit();
            } else {
                header("Location: gestionar_solicitudes_password.php?error=Error al actualizar el estado de la solicitud");
                exit();
            }
        } else {
            header("Location: gestionar_solicitudes_password.php?error=Error al actualizar la contraseña del usuario");
            exit();
        }
        
    } elseif ($accion == 'rechazar') {
        if (empty($observaciones)) {
            header("Location: gestionar_solicitudes_password.php?error=Debe proporcionar un motivo para el rechazo");
            exit();
        }
        
        // Actualizar el estado de la solicitud a rechazada
        $query_update_solicitud = "UPDATE solicitudes_password SET 
                                    estado = 'rechazada',
                                    observaciones_admin = '$observaciones',
                                    procesado_por = '$cedula_admin',
                                    fecha_procesamiento = NOW()
                                  WHERE id = '$solicitud_id'";
        
        if (mysqli_query($conexion, $query_update_solicitud)) {
            // Crear notificación para el usuario
            $mensaje_usuario = "Tu solicitud de recuperación de contraseña ha sido rechazada. " .
                             "Motivo: $observaciones. " .
                             "Si consideras que esto es un error, contacta directamente con la secretaría del colegio.";
            
            $query_notif = "INSERT INTO notificaciones (
                              usuario_tipo,
                              usuario_id,
                              titulo,
                              mensaje,
                              fecha_creacion,
                              leida
                          ) VALUES (
                              '" . $solicitud['tipo_usuario'] . "',
                              '" . $solicitud['usuario_id'] . "',
                              'Solicitud de Contraseña Rechazada',
                              '$mensaje_usuario',
                              NOW(),
                              0
                          )";
            mysqli_query($conexion, $query_notif);
            
            // Registrar en log de actividades
            $query_log = "INSERT INTO logs_actividades (
                            usuario_tipo,
                            usuario_id,
                            accion,
                            descripcion,
                            fecha_hora
                        ) VALUES (
                            'administrador',
                            '$cedula_admin',
                            'RECHAZAR_RECUPERACION_PASSWORD',
                            'Rechazó solicitud de recuperación de contraseña para: " . $solicitud['nombre_completo'] . " (" . $solicitud['tipo_usuario'] . "). Motivo: $observaciones',
                            NOW()
                        )";
            @mysqli_query($conexion, $query_log);
            
            header("Location: gestionar_solicitudes_password.php?success=Solicitud rechazada correctamente");
            exit();
        } else {
            header("Location: gestionar_solicitudes_password.php?error=Error al procesar el rechazo de la solicitud");
            exit();
        }
    } else {
        header("Location: gestionar_solicitudes_password.php?error=Acción no válida");
        exit();
    }
} else {
    header("Location: gestionar_solicitudes_password.php");
    exit();
}
?>