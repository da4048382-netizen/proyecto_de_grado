<?php
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo_usuario = mysqli_real_escape_string($conexion, $_POST['tipo_usuario']);
    $documento = mysqli_real_escape_string($conexion, $_POST['documento']);
    $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
    $motivo = mysqli_real_escape_string($conexion, $_POST['motivo']);
    
    // Validaciones básicas
    $errores = array();
    
    if (empty($tipo_usuario) || empty($documento) || empty($correo)) {
        $errores[] = "Todos los campos obligatorios deben ser completados";
    }
    
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido";
    }
    
    // Verificar que el usuario existe en la base de datos correspondiente
    $usuario_encontrado = false;
    $usuario_info = null;
    
    if (empty($errores)) {
        switch ($tipo_usuario) {
            case 'estudiante':
                $query = "SELECT ID, nombre, apellidos, correo, documento FROM estudiantes WHERE documento = '$documento'";
                break;
            case 'acudiente':
                $query = "SELECT ID, nombre, apellidos, correo, cedula as documento FROM acudientes WHERE cedula = '$documento'";
                break;
            case 'maestro':
                $query = "SELECT ID, nombre, apellidos, correo, cedula as documento FROM maestros WHERE cedula = '$documento'";
                break;
            case 'coordinadora':
                $query = "SELECT ID, nombre, apellidos, correo, cedula as documento FROM coordinadora WHERE cedula = '$documento'";
                break;
            case 'psicologo':
                $query = "SELECT ID, nombre, apellidos, correo, cedula as documento FROM psicologo WHERE cedula = '$documento'";
                break;
            case 'rector':
                $query = "SELECT ID, nombre, apellidos, correo, cedula as documento FROM rector WHERE cedula = '$documento'";
                break;
            default:
                $errores[] = "Tipo de usuario no válido";
                break;
        }
        
        if (!isset($errores[0])) {
            $result = mysqli_query($conexion, $query);
            
            if ($result && mysqli_num_rows($result) > 0) {
                $usuario_info = mysqli_fetch_array($result);
                $usuario_encontrado = true;
                
                // Verificar que el correo coincida (si está registrado)
                if (!empty($usuario_info['correo']) && strtolower($usuario_info['correo']) !== strtolower($correo)) {
                    $errores[] = "El correo electrónico no coincide con el registrado en el sistema";
                    $usuario_encontrado = false;
                }
            } else {
                $errores[] = "No se encontró un usuario con ese documento en el sistema";
            }
        }
    }
    
    // Verificar si ya existe una solicitud pendiente para este usuario
    if ($usuario_encontrado && empty($errores)) {
        $query_pendiente = "SELECT * FROM solicitudes_password 
                           WHERE tipo_usuario = '$tipo_usuario' 
                           AND documento_usuario = '$documento' 
                           AND estado = 'pendiente'
                           AND fecha_solicitud >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
        
        $result_pendiente = mysqli_query($conexion, $query_pendiente);
        
        if (mysqli_num_rows($result_pendiente) > 0) {
            $errores[] = "Ya tienes una solicitud pendiente. Espera 24 horas antes de hacer una nueva solicitud";
        }
    }
    
    if (empty($errores) && $usuario_encontrado) {
        // Generar token único para la solicitud
        $token = bin2hex(random_bytes(32));
        
        // Insertar la solicitud en la base de datos
        $query_insert = "INSERT INTO solicitudes_password (
                            tipo_usuario,
                            usuario_id,
                            documento_usuario,
                            correo_usuario,
                            nombre_completo,
                            motivo,
                            token,
                            estado,
                            fecha_solicitud
                        ) VALUES (
                            '$tipo_usuario',
                            '" . $usuario_info['ID'] . "',
                            '$documento',
                            '$correo',
                            '" . $usuario_info['nombre'] . " " . $usuario_info['apellidos'] . "',
                            '$motivo',
                            '$token',
                            'pendiente',
                            NOW()
                        )";
        
        if (mysqli_query($conexion, $query_insert)) {
            $solicitud_id = mysqli_insert_id($conexion);
            
            // Crear notificación para todos los administradores (secretaría)
            $query_admins = "SELECT * FROM administradores";
            $result_admins = mysqli_query($conexion, $query_admins);
            
            while ($admin = mysqli_fetch_array($result_admins)) {
                $mensaje_admin = "Nueva solicitud de recuperación de contraseña de: " . 
                               $usuario_info['nombre'] . " " . $usuario_info['apellidos'] . 
                               " (" . ucfirst($tipo_usuario) . " - " . $documento . "). " .
                               "Correo: " . $correo . 
                               (!empty($motivo) ? ". Motivo: " . $motivo : "");
                
                $query_notif = "INSERT INTO notificaciones (
                                  usuario_tipo,
                                  usuario_id,
                                  titulo,
                                  mensaje,
                                  fecha_creacion,
                                  leida
                              ) VALUES (
                                  'administrador',
                                  '" . $admin['ID'] . "',
                                  'Solicitud de Recuperación de Contraseña',
                                  '$mensaje_admin',
                                  NOW(),
                                  0
                              )";
                mysqli_query($conexion, $query_notif);
            }
            
            // Registrar en log de actividades (si existe la tabla)
            $query_log = "INSERT INTO logs_actividades (
                            usuario_tipo,
                            usuario_id,
                            accion,
                            descripcion,
                            fecha_hora
                        ) VALUES (
                            '$tipo_usuario',
                            '" . $usuario_info['ID'] . "',
                            'SOLICITUD_RECUPERACION_PASSWORD',
                            'Solicitó recuperación de contraseña. Token: $token',
                            NOW()
                        )";
            @mysqli_query($conexion, $query_log); // @ para evitar error si la tabla no existe
            
            header("Location: olvidar_contrasena.php?ok=1");
            exit();
        } else {
            $errores[] = "Error al procesar la solicitud: " . mysqli_error($conexion);
        }
    }
    
    if (!empty($errores)) {
        $error_message = implode(", ", $errores);
        header("Location: olvidar_contrasena.php?error=" . urlencode($error_message));
        exit();
    }
} else {
    header("Location: olvidar_contrasena.php");
    exit();
}
?>