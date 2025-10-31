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
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validar datos requeridos
        $estudiante_id = $_POST['estudiante_id'] ?? '';
        $tipo_recomendacion = $_POST['tipo_recomendacion'] ?? '';
        $titulo = $_POST['titulo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $prioridad = $_POST['prioridad'] ?? 'media';
        
        // Validar campos requeridos
        if (empty($estudiante_id) || empty($tipo_recomendacion) || empty($titulo) || empty($descripcion)) {
            throw new Exception("Todos los campos obligatorios deben ser completados.");
        }
        
        // Validar valores permitidos
        $tipos_permitidos = ['academica', 'comportamental', 'general'];
        $prioridades_permitidas = ['baja', 'media', 'alta'];
        
        if (!in_array($tipo_recomendacion, $tipos_permitidos)) {
            throw new Exception("Tipo de recomendación no válido.");
        }
        
        if (!in_array($prioridad, $prioridades_permitidas)) {
            throw new Exception("Prioridad no válida.");
        }
        
        // Validar longitud de campos
        if (strlen($titulo) > 200) {
            throw new Exception("El título no puede exceder 200 caracteres.");
        }
        
        if (strlen($descripcion) > 1000) {
            throw new Exception("La descripción no puede exceder 1000 caracteres.");
        }
        
        // Verificar que el estudiante existe
        $stmt = $conn->prepare("SELECT id, nombre, apellidos FROM estudiantes WHERE id = ?");
        $stmt->execute([$estudiante_id]);
        $estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$estudiante) {
            throw new Exception("El estudiante seleccionado no existe.");
        }
        
        // Insertar la recomendación
        $stmt = $conn->prepare("
            INSERT INTO recomendaciones_estudiantes 
            (estudiante_id, maestro_id, tipo_recomendacion, titulo, descripcion, prioridad, estado) 
            VALUES (?, ?, ?, ?, ?, ?, 'activa')
        ");
        $stmt->execute([
            $estudiante_id, $maestro['id'], $tipo_recomendacion, 
            $titulo, $descripcion, $prioridad
        ]);
        
        $recomendacion_id = $conn->lastInsertId();
        
        // Registrar actividad en log (si existe tabla de logs)
        try {
            $stmt = $conn->prepare("
                INSERT INTO logs_actividad (usuario_tipo, usuario_id, accion, descripcion, fecha_accion) 
                VALUES ('maestro', ?, 'recomendacion_creada', ?, NOW())
            ");
            $descripcion_log = "Recomendación " . $tipo_recomendacion . " para " . 
                              $estudiante['nombre'] . " " . $estudiante['apellido'] . 
                              " - Título: " . $titulo;
            $stmt->execute([$maestro['id'], $descripcion_log]);
        } catch (Exception $e) {
            // Si no existe la tabla de logs, continuar sin error
        }
        
        // Crear notificación para el estudiante (si existe sistema de notificaciones)
        try {
            $stmt = $conn->prepare("
                INSERT INTO notificaciones (usuario_tipo, usuario_id, titulo, mensaje, tipo, fecha_creacion) 
                VALUES ('estudiante', ?, ?, ?, 'recomendacion', NOW())
            ");
            $titulo_notif = "Nueva recomendación " . $tipo_recomendacion;
            $mensaje_notif = "Tu maestro ha creado una nueva recomendación: " . $titulo;
            $stmt->execute([$estudiante_id, $titulo_notif, $mensaje_notif]);
        } catch (Exception $e) {
            // Si no existe la tabla de notificaciones, continuar sin error
        }
        
        $mensaje = "Recomendación creada exitosamente para " . $estudiante['nombre'] . " " . $estudiante['apellido'] . ".";
        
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