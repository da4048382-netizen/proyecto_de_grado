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
        $tipo_anotacion = $_POST['tipo_anotacion'] ?? '';
        $categoria = $_POST['categoria'] ?? '';
        $titulo = $_POST['titulo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $fecha_incidente = $_POST['fecha_incidente'] ?? '';
        $gravedad = $_POST['gravedad'] ?? 'leve';
        $acciones_tomadas = $_POST['acciones_tomadas'] ?? '';
        $requiere_seguimiento = isset($_POST['requiere_seguimiento']) ? intval($_POST['requiere_seguimiento']) : 0;
        
        // Validar campos requeridos
        if (empty($estudiante_id) || empty($tipo_anotacion) || empty($categoria) || 
            empty($titulo) || empty($descripcion) || empty($fecha_incidente)) {
            throw new Exception("Todos los campos obligatorios deben ser completados.");
        }
        
        // Validar valores permitidos
        $tipos_permitidos = ['positiva', 'negativa', 'neutral'];
        $categorias_permitidas = ['academico', 'disciplinario', 'participacion', 'asistencia', 'otro'];
        $gravedades_permitidas = ['leve', 'moderada', 'grave'];
        
        if (!in_array($tipo_anotacion, $tipos_permitidos)) {
            throw new Exception("Tipo de anotación no válido.");
        }
        
        if (!in_array($categoria, $categorias_permitidas)) {
            throw new Exception("Categoría no válida.");
        }
        
        if (!in_array($gravedad, $gravedades_permitidas)) {
            throw new Exception("Gravedad no válida.");
        }
        
        // Validar fecha
        $fecha_obj = DateTime::createFromFormat('Y-m-d', $fecha_incidente);
        if (!$fecha_obj) {
            throw new Exception("Fecha de incidente no válida.");
        }
        
        // Validar que la fecha no sea futura
        $hoy = new DateTime();
        if ($fecha_obj > $hoy) {
            throw new Exception("La fecha del incidente no puede ser futura.");
        }
        
        // Validar longitud de campos
        if (strlen($titulo) > 200) {
            throw new Exception("El título no puede exceder 200 caracteres.");
        }
        
        if (strlen($descripcion) > 1000) {
            throw new Exception("La descripción no puede exceder 1000 caracteres.");
        }
        
        if (strlen($acciones_tomadas) > 1000) {
            throw new Exception("Las acciones tomadas no pueden exceder 1000 caracteres.");
        }
        
        // Verificar que el estudiante existe
        $stmt = $conn->prepare("SELECT id, nombre, apellidos FROM estudiantes WHERE id = ?");
        $stmt->execute([$estudiante_id]);
        $estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$estudiante) {
            throw new Exception("El estudiante seleccionado no existe.");
        }
        
        // Insertar la anotación
        $stmt = $conn->prepare("
            INSERT INTO anotaciones_estudiantes 
            (estudiante_id, maestro_id, tipo_anotacion, categoria, titulo, descripcion, 
             fecha_incidente, gravedad, acciones_tomadas, requiere_seguimiento) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $estudiante_id, $maestro['id'], $tipo_anotacion, $categoria,
            $titulo, $descripcion, $fecha_incidente, $gravedad,
            $acciones_tomadas, $requiere_seguimiento
        ]);
        
        $anotacion_id = $conn->lastInsertId();
        
        
        try {
            $stmt = $conn->prepare("
                INSERT INTO logs_actividad (usuario_tipo, usuario_id, accion, descripcion, fecha_accion) 
                VALUES ('maestro', ?, 'anotacion_creada', ?, NOW())
            ");
            $descripcion_log = "Anotación " . $tipo_anotacion . " (" . $categoria . ") para " . 
                              $estudiante['nombre'] . " " . $estudiante['apellidos'] . 
                              " - Título: " . $titulo;
            $stmt->execute([$maestro['id'], $descripcion_log]);
        } catch (Exception $e) {
        }
        
        
        try {
            $stmt = $conn->prepare("
                INSERT INTO notificaciones (usuario_tipo, usuario_id, titulo, mensaje, tipo, fecha_creacion) 
                VALUES ('estudiante', ?, ?, ?, 'anotacion', NOW())
            ");
            $titulo_notif = "Nueva anotación " . $tipo_anotacion;
            $mensaje_notif = "Se ha registrado una anotación " . $tipo_anotacion . " en tu expediente: " . $titulo;
            $stmt->execute([$estudiante_id, $titulo_notif, $mensaje_notif]);
        } catch (Exception $e) {
        }
        
        // Si es una anotación negativa grave, crear alerta para coordinación
        if ($tipo_anotacion === 'negativa' && $gravedad === 'grave') {
            try {
                $stmt = $conn->prepare("
                    INSERT INTO alertas_coordinacion (estudiante_id, maestro_id, tipo_alerta, descripcion, fecha_creacion) 
                    VALUES (?, ?, 'anotacion_grave', ?, NOW())
                ");
                $descripcion_alerta = "Anotación grave registrada: " . $titulo . " - " . $descripcion;
                $stmt->execute([$estudiante_id, $maestro['id'], $descripcion_alerta]);
            } catch (Exception $e) {
            }
        }
        
        $mensaje = "Anotación registrada exitosamente para " . $estudiante['nombre'] . " " . $estudiante['apellido'] . ".";
        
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