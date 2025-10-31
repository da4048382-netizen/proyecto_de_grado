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
        $fecha_llegada_tarde = $_POST['fecha_llegada_tarde'] ?? '';
        $hora_llegada = $_POST['hora_llegada'] ?? '';
        $hora_inicio_clase = $_POST['hora_inicio_clase'] ?? '';
        $materia = $_POST['materia'] ?? '';
        $motivo_reportado = $_POST['motivo_reportado'] ?? '';
        $justificacion_aceptada = isset($_POST['justificacion_aceptada']) ? intval($_POST['justificacion_aceptada']) : 0;
        $observaciones = $_POST['observaciones'] ?? '';
        
        // Validar campos requeridos
        if (empty($estudiante_id) || empty($fecha_llegada_tarde) || empty($hora_llegada) || empty($hora_inicio_clase)) {
            throw new Exception("Todos los campos obligatorios deben ser completados.");
        }
        
        // Validar fecha
        $fecha_obj = DateTime::createFromFormat('Y-m-d', $fecha_llegada_tarde);
        if (!$fecha_obj) {
            throw new Exception("Fecha no válida.");
        }
        
        // Validar que la fecha no sea futura
        $hoy = new DateTime();
        if ($fecha_obj > $hoy) {
            throw new Exception("La fecha no puede ser futura.");
        }
        
        // Validar horas
        $hora_llegada_obj = DateTime::createFromFormat('H:i', $hora_llegada);
        $hora_inicio_obj = DateTime::createFromFormat('H:i', $hora_inicio_clase);
        
        if (!$hora_llegada_obj || !$hora_inicio_obj) {
            throw new Exception("Formato de hora no válido.");
        }
        
        // Calcular minutos tarde
        $llegada_timestamp = strtotime($hora_llegada);
        $inicio_timestamp = strtotime($hora_inicio_clase);
        
        if ($llegada_timestamp <= $inicio_timestamp) {
            throw new Exception("La hora de llegada debe ser posterior a la hora de inicio de clase.");
        }
        
        $minutos_tarde = ($llegada_timestamp - $inicio_timestamp) / 60;
        
        // Validar longitud de campos
        if (strlen($materia) > 100) {
            throw new Exception("La materia no puede exceder 100 caracteres.");
        }
        
        if (strlen($motivo_reportado) > 500) {
            throw new Exception("El motivo reportado no puede exceder 500 caracteres.");
        }
        
        if (strlen($observaciones) > 1000) {
            throw new Exception("Las observaciones no pueden exceder 1000 caracteres.");
        }
        
        // Verificar que el estudiante existe
        $stmt = $conn->prepare("SELECT id, nombre, apellidos FROM estudiantes WHERE id = ?");
        $stmt->execute([$estudiante_id]);
        $estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$estudiante) {
            throw new Exception("El estudiante seleccionado no existe.");
        }
        
        // Verificar si ya existe un registro para este estudiante en esta fecha y hora
        $stmt = $conn->prepare("
            SELECT id FROM llegadas_tarde 
            WHERE estudiante_id = ? AND fecha_llegada_tarde = ? AND hora_llegada = ?
        ");
        $stmt->execute([$estudiante_id, $fecha_llegada_tarde, $hora_llegada]);
        $registro_existente = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($registro_existente) {
            throw new Exception("Ya existe un registro de llegada tarde para este estudiante en esta fecha y hora.");
        }
        
        // Insertar el registro de llegada tarde
        $stmt = $conn->prepare("
            INSERT INTO llegadas_tarde 
            (estudiante_id, maestro_id, fecha_llegada_tarde, hora_llegada, hora_inicio_clase, 
             minutos_tarde, materia, motivo_reportado, justificacion_aceptada, observaciones) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $estudiante_id, $maestro['id'], $fecha_llegada_tarde, $hora_llegada,
            $hora_inicio_clase, $minutos_tarde, $materia, $motivo_reportado,
            $justificacion_aceptada, $observaciones
        ]);
        
        $llegada_tarde_id = $conn->lastInsertId();
        
        
        try {
            $stmt = $conn->prepare("
                INSERT INTO logs_actividad (usuario_tipo, usuario_id, accion, descripcion, fecha_accion) 
                VALUES ('maestro', ?, 'llegada_tarde_registrada', ?, NOW())
            ");
            $descripcion_log = "Llegada tarde registrada para " . $estudiante['nombre'] . " " . $estudiante['apellido'] . 
                              " - Fecha: " . $fecha_llegada_tarde . " - Minutos tarde: " . $minutos_tarde;
            $stmt->execute([$maestro['id'], $descripcion_log]);
        } catch (Exception $e) {
        }
        
        
        try {
            $stmt = $conn->prepare("
                INSERT INTO notificaciones (usuario_tipo, usuario_id, titulo, mensaje, tipo, fecha_creacion) 
                VALUES ('estudiante', ?, ?, ?, 'llegada_tarde', NOW())
            ");
            $titulo_notif = "Registro de llegada tarde";
            $mensaje_notif = "Se ha registrado una llegada tarde el " . $fecha_llegada_tarde . 
                           " con " . $minutos_tarde . " minutos de retraso.";
            $stmt->execute([$estudiante_id, $titulo_notif, $mensaje_notif]);
        } catch (Exception $e) {
            // Si no existe la tabla de notificaciones, continuar sin error
        }
        
        // Verificar si el estudiante tiene muchas llegadas tarde este mes (alerta)
        $stmt = $conn->prepare("
            SELECT COUNT(*) as total FROM llegadas_tarde 
            WHERE estudiante_id = ? AND MONTH(fecha_llegada_tarde) = MONTH(CURRENT_DATE()) 
            AND YEAR(fecha_llegada_tarde) = YEAR(CURRENT_DATE())
        ");
        $stmt->execute([$estudiante_id]);
        $llegadas_mes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        if ($llegadas_mes >= 3) {
            try {
                $stmt = $conn->prepare("
                    INSERT INTO alertas_coordinacion (estudiante_id, maestro_id, tipo_alerta, descripcion, fecha_creacion) 
                    VALUES (?, ?, 'llegadas_tarde_frecuentes', ?, NOW())
                ");
                $descripcion_alerta = "El estudiante " . $estudiante['nombre'] . " " . $estudiante['apellido'] . 
                                    " tiene " . $llegadas_mes . " llegadas tarde este mes.";
                $stmt->execute([$estudiante_id, $maestro['id'], $descripcion_alerta]);
            } catch (Exception $e) {
                // Si no existe la tabla de alertas, continuar sin error
            }
        }
        
        $mensaje = "Llegada tarde registrada exitosamente para " . $estudiante['nombre'] . " " . $estudiante['apellido'] . 
                  " (" . $minutos_tarde . " minutos tarde).";
        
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