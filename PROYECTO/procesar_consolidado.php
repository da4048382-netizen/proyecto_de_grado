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
        $periodo = $_POST['periodo'] ?? '';
        $materia = $_POST['materia'] ?? '';
        $observaciones = $_POST['observaciones'] ?? '';
        
        // Notas de períodos (pueden ser opcionales)
        $nota_periodo1 = !empty($_POST['nota_periodo1']) ? floatval($_POST['nota_periodo1']) : null;
        $nota_periodo2 = !empty($_POST['nota_periodo2']) ? floatval($_POST['nota_periodo2']) : null;
        $nota_periodo3 = !empty($_POST['nota_periodo3']) ? floatval($_POST['nota_periodo3']) : null;
        $nota_periodo4 = !empty($_POST['nota_periodo4']) ? floatval($_POST['nota_periodo4']) : null;
        
        // Validar campos requeridos
        if (empty($estudiante_id) || empty($periodo) || empty($materia)) {
            throw new Exception("Todos los campos obligatorios deben ser completados.");
        }
        
        // Validar que las notas estén en el rango correcto
        $notas = [$nota_periodo1, $nota_periodo2, $nota_periodo3, $nota_periodo4];
        foreach ($notas as $nota) {
            if ($nota !== null && ($nota < 0 || $nota > 5)) {
                throw new Exception("Las notas deben estar entre 0.0 y 5.0");
            }
        }
        
        // Calcular nota final (promedio de las notas ingresadas)
        $notas_validas = array_filter($notas, function($nota) { return $nota !== null; });
        $nota_final = !empty($notas_validas) ? array_sum($notas_validas) / count($notas_validas) : null;
        
        // Verificar si ya existe un consolidado para este estudiante, período y materia
        $stmt = $conn->prepare("SELECT id FROM consolidados_estudiantes WHERE estudiante_id = ? AND maestro_id = ? AND periodo = ? AND materia = ?");
        $stmt->execute([$estudiante_id, $maestro['id'], $periodo, $materia]);
        $consolidado_existente = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($consolidado_existente) {
            // Actualizar consolidado existente
            $stmt = $conn->prepare("
                UPDATE consolidados_estudiantes 
                SET nota_periodo1 = ?, nota_periodo2 = ?, nota_periodo3 = ?, nota_periodo4 = ?, 
                    nota_final = ?, observaciones = ?, fecha_actualizacion = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            $stmt->execute([
                $nota_periodo1, $nota_periodo2, $nota_periodo3, $nota_periodo4,
                $nota_final, $observaciones, $consolidado_existente['id']
            ]);
            
            $mensaje = "Consolidado actualizado exitosamente.";
        } else {
            // Crear nuevo consolidado
            $stmt = $conn->prepare("
                INSERT INTO consolidados_estudiantes 
                (estudiante_id, maestro_id, periodo, materia, nota_periodo1, nota_periodo2, 
                 nota_periodo3, nota_periodo4, nota_final, observaciones) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $estudiante_id, $maestro['id'], $periodo, $materia,
                $nota_periodo1, $nota_periodo2, $nota_periodo3, $nota_periodo4,
                $nota_final, $observaciones
            ]);
            
            $mensaje = "Consolidado creado exitosamente.";
        }
        
        // Obtener información del estudiante para el log
        $stmt = $conn->prepare("SELECT nombre, apellidos FROM estudiantes WHERE id = ?");
        $stmt->execute([$estudiante_id]);
        $estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
        
        
        try {
            $stmt = $conn->prepare("
                INSERT INTO logs_actividad (usuario_tipo, usuario_id, accion, descripcion, fecha_accion) 
                VALUES ('maestro', ?, 'consolidado_creado', ?, NOW())
            ");
            $descripcion = "Consolidado para " . $estudiante['nombre'] . " " . $estudiante['apellido'] . 
                          " - Período: " . $periodo . " - Materia: " . $materia;
            $stmt->execute([$maestro['id'], $descripcion]);
        } catch (Exception $e) {
        }
        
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