<?php
session_start();

// Verificar si el usuario está logueado y es maestro
if (!isset($_SESSION['cedula']) || $_SESSION['tipo_usuario'] !== 'maestro') {
    header("Location: loginmaes.php");
    exit();
}

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "plataforma";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Obtener información del maestro
$stmt = $conn->prepare("SELECT id FROM maestros WHERE cedula = ?");
$stmt->execute([$_SESSION['cedula']]);
$maestro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$maestro) {
    header("Location: loginmaes.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validar datos requeridos
        $estudiante_id = $_POST['estudiante_id'] ?? '';
        $actividad = $_POST['actividad'] ?? '';
        $descripcion_actividad = $_POST['descripcion_actividad'] ?? '';
        $lugar_actividad = $_POST['lugar_actividad'] ?? '';
        $fecha_actividad = $_POST['fecha_actividad'] ?? '';
        $hora_inicio = $_POST['hora_inicio'] ?? '';
        $hora_fin = $_POST['hora_fin'] ?? '';
        $observaciones_maestro = $_POST['observaciones_maestro'] ?? '';
        
        // Validar campos requeridos
        if (empty($estudiante_id) || empty($actividad) || empty($descripcion_actividad) || 
            empty($lugar_actividad) || empty($fecha_actividad) || empty($hora_inicio) || empty($hora_fin)) {
            throw new Exception("Todos los campos obligatorios deben ser completados.");
        }
        
        // Validar fecha
        $fecha_obj = DateTime::createFromFormat('Y-m-d', $fecha_actividad);
        if (!$fecha_obj) {
            throw new Exception("Fecha no válida.");
        }
        
        // Validar que la fecha no sea futura
        $hoy = new DateTime();
        if ($fecha_obj > $hoy) {
            throw new Exception("La fecha de la actividad no puede ser futura.");
        }
        
        // Validar horas
        $hora_inicio_obj = DateTime::createFromFormat('H:i', $hora_inicio);
        $hora_fin_obj = DateTime::createFromFormat('H:i', $hora_fin);
        
        if (!$hora_inicio_obj || !$hora_fin_obj) {
            throw new Exception("Formato de hora no válido.");
        }
        
        // Calcular horas completadas
        $inicio_timestamp = strtotime($hora_inicio);
        $fin_timestamp = strtotime($hora_fin);
        
        if ($fin_timestamp <= $inicio_timestamp) {
            throw new Exception("La hora de fin debe ser posterior a la hora de inicio.");
        }
        
        $horas_completadas = ($fin_timestamp - $inicio_timestamp) / 3600; // Convertir a horas
        
        // Validar que las horas sean razonables (máximo 12 horas por día)
        if ($horas_completadas > 12) {
            throw new Exception("Las horas de actividad no pueden exceder 12 horas por día.");
        }
        
        // Validar longitud de campos
        if (strlen($actividad) > 200) {
            throw new Exception("El nombre de la actividad no puede exceder 200 caracteres.");
        }
        
        if (strlen($descripcion_actividad) > 1000) {
            throw new Exception("La descripción de la actividad no puede exceder 1000 caracteres.");
        }
        
        if (strlen($lugar_actividad) > 200) {
            throw new Exception("El lugar de la actividad no puede exceder 200 caracteres.");
        }
        
        if (strlen($observaciones_maestro) > 1000) {
            throw new Exception("Las observaciones no pueden exceder 1000 caracteres.");
        }
        
        // Verificar que el estudiante existe
        $stmt = $conn->prepare("SELECT id, nombre, apellidos FROM estudiantes WHERE id = ?");
        $stmt->execute([$estudiante_id]);
        $estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$estudiante) {
            throw new Exception("El estudiante seleccionado no existe.");
        }
        
        // Verificar si ya existe un registro para este estudiante en esta fecha y horario
        $stmt = $conn->prepare("
            SELECT id FROM horas_labor_social 
            WHERE estudiante_id = ? AND fecha_actividad = ? 
            AND ((hora_inicio <= ? AND hora_fin > ?) OR (hora_inicio < ? AND hora_fin >= ?))
        ");
        $stmt->execute([$estudiante_id, $fecha_actividad, $hora_inicio, $hora_inicio, $hora_fin, $hora_fin]);
        $registro_existente = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($registro_existente) {
            throw new Exception("Ya existe un registro de labor social para este estudiante que se superpone con este horario.");
        }
        
        // Insertar el registro de horas de labor social
        $stmt = $conn->prepare("
            INSERT INTO horas_labor_social 
            (estudiante_id, maestro_supervisor_id, actividad, descripcion_actividad, lugar_actividad, 
             fecha_actividad, hora_inicio, hora_fin, horas_completadas, estado, observaciones_maestro) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'registrada', ?)
        ");
        $stmt->execute([
            $estudiante_id, $maestro['id'], $actividad, $descripcion_actividad, $lugar_actividad,
            $fecha_actividad, $hora_inicio, $hora_fin, $horas_completadas, $observaciones_maestro
        ]);
        
        $labor_social_id = $conn->lastInsertId();
        
        // Registrar actividad en log (si existe tabla de logs)
        try {
            $stmt = $conn->prepare("
                INSERT INTO logs_actividad (usuario_tipo, usuario_id, accion, descripcion, fecha_accion) 
                VALUES ('maestro', ?, 'labor_social_registrada', ?, NOW())
            ");
            $descripcion_log = "Horas de labor social registradas para " . $estudiante['nombre'] . " " . $estudiante['apellido'] . 
                              " - Actividad: " . $actividad . " - Horas: " . number_format($horas_completadas, 2);
            $stmt->execute([$maestro['id'], $descripcion_log]);
        } catch (Exception $e) {
            // Si no existe la tabla de logs, continuar sin error
        }
        
        // Crear notificación para el estudiante (si existe sistema de notificaciones)
        try {
            $stmt = $conn->prepare("
                INSERT INTO notificaciones (usuario_tipo, usuario_id, titulo, mensaje, tipo, fecha_creacion) 
                VALUES ('estudiante', ?, ?, ?, 'labor_social', NOW())
            ");
            $titulo_notif = "Horas de labor social registradas";
            $mensaje_notif = "Se han registrado " . number_format($horas_completadas, 2) . 
                           " horas de labor social por la actividad: " . $actividad;
            $stmt->execute([$estudiante_id, $titulo_notif, $mensaje_notif]);
        } catch (Exception $e) {
            // Si no existe la tabla de notificaciones, continuar sin error
        }
        
        // Calcular total de horas del estudiante
        $stmt = $conn->prepare("
            SELECT COALESCE(SUM(horas_completadas), 0) as total_horas 
            FROM horas_labor_social 
            WHERE estudiante_id = ? AND estado IN ('registrada', 'validada')
        ");
        $stmt->execute([$estudiante_id]);
        $total_horas = $stmt->fetch(PDO::FETCH_ASSOC)['total_horas'];
        
        // Si el estudiante ha completado las horas requeridas (ejemplo: 80 horas), crear alerta
        if ($total_horas >= 80) {
            try {
                $stmt = $conn->prepare("
                    INSERT INTO alertas_coordinacion (estudiante_id, maestro_id, tipo_alerta, descripcion, fecha_creacion) 
                    VALUES (?, ?, 'labor_social_completada', ?, NOW())
                ");
                $descripcion_alerta = "El estudiante " . $estudiante['nombre'] . " " . $estudiante['apellido'] . 
                                    " ha completado " . number_format($total_horas, 2) . " horas de labor social.";
                $stmt->execute([$estudiante_id, $maestro['id'], $descripcion_alerta]);
            } catch (Exception $e) {
                // Si no existe la tabla de alertas, continuar sin error
            }
        }
        
        $mensaje = "Horas de labor social registradas exitosamente para " . $estudiante['nombre'] . " " . $estudiante['apellido'] . 
                  " (" . number_format($horas_completadas, 2) . " horas). Total acumulado: " . number_format($total_horas, 2) . " horas.";
        
        // Redireccionar con mensaje de éxito
        header("Location: gestion_academica_maestros.php?success=" . urlencode($mensaje));
        exit();
        
    } catch (Exception $e) {
        // Redireccionar con mensaje de error
        header("Location: gestion_academica_maestros.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    // Si no es POST, redireccionar
    header("Location: gestion_academica_maestros.php");
    exit();
}
?>