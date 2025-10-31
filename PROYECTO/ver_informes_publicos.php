<?php
session_start();
include("conexion.php");

// Verificar que el usuario esté logueado (cualquier tipo de usuario)
$usuario_logueado = false;
$tipo_usuario = '';
$usuario_info = null;

if (isset($_SESSION['cedula_estudiante'])) {
    $usuario_logueado = true;
    $tipo_usuario = 'estudiante';
    $cedula = $_SESSION['cedula_estudiante'];
    $query = "SELECT * FROM estudiantes WHERE documento = '$cedula'";
    $result = mysqli_query($conexion, $query);
    $usuario_info = mysqli_fetch_array($result);
} elseif (isset($_SESSION['cedula_acudiente'])) {
    $usuario_logueado = true;
    $tipo_usuario = 'acudiente';
    $cedula = $_SESSION['cedula_acudiente'];
    $query = "SELECT * FROM acudientes WHERE cedula = '$cedula'";
    $result = mysqli_query($conexion, $query);
    $usuario_info = mysqli_fetch_array($result);
} elseif (isset($_SESSION['cedula_maestro'])) {
    $usuario_logueado = true;
    $tipo_usuario = 'maestro';
    $cedula = $_SESSION['cedula_maestro'];
    $query = "SELECT * FROM maestros WHERE cedula = '$cedula'";
    $result = mysqli_query($conexion, $query);
    $usuario_info = mysqli_fetch_array($result);
} elseif (isset($_SESSION['cedula_coordinadora'])) {
    $usuario_logueado = true;
    $tipo_usuario = 'coordinadora';
    $cedula = $_SESSION['cedula_coordinadora'];
    $query = "SELECT * FROM coordinadora WHERE cedula = '$cedula'";
    $result = mysqli_query($conexion, $query);
    $usuario_info = mysqli_fetch_array($result);
} elseif (isset($_SESSION['cedula_rector'])) {
    $usuario_logueado = true;
    $tipo_usuario = 'rector';
    $cedula = $_SESSION['cedula_rector'];
    $query = "SELECT * FROM rector WHERE cedula = '$cedula'";
    $result = mysqli_query($conexion, $query);
    $usuario_info = mysqli_fetch_array($result);
} elseif (isset($_SESSION['cedula_psicologo'])) {
    $usuario_logueado = true;
    $tipo_usuario = 'psicologo';
    $cedula = $_SESSION['cedula_psicologo'];
    $query = "SELECT * FROM psicologo WHERE cedula = '$cedula'";
    $result = mysqli_query($conexion, $query);
    $usuario_info = mysqli_fetch_array($result);
} elseif (isset($_SESSION['cedula_personal'])) {
    $usuario_logueado = true;
    $tipo_usuario = 'personal';
    $cedula = $_SESSION['cedula_personal'];
    $query = "SELECT * FROM personal WHERE cedula = '$cedula'";
    $result = mysqli_query($conexion, $query);
    $usuario_info = mysqli_fetch_array($result);
} elseif (isset($_SESSION['cedula_admin'])) {
    $usuario_logueado = true;
    $tipo_usuario = 'administrador';
    $cedula = $_SESSION['cedula_admin'];
    $query = "SELECT * FROM administradores WHERE cedula = '$cedula'";
    $result = mysqli_query($conexion, $query);
    $usuario_info = mysqli_fetch_array($result);
}

if (!$usuario_logueado) {
    header("Location: login.php");
    exit();
}

// Obtener filtros
$filtro_estudiante = isset($_GET['estudiante']) ? $_GET['estudiante'] : '';
$filtro_materia = isset($_GET['materia']) ? $_GET['materia'] : '';
$filtro_periodo = isset($_GET['periodo']) ? $_GET['periodo'] : '';

// Construir consulta con filtros
$where_conditions = [];
if (!empty($filtro_estudiante)) {
    $where_conditions[] = "(e.nombre LIKE '%$filtro_estudiante%' OR e.apellidos LIKE '%$filtro_estudiante%' OR e.documento LIKE '%$filtro_estudiante%')";
}
if (!empty($filtro_materia)) {
    $where_conditions[] = "ia.materia LIKE '%$filtro_materia%'";
}
if (!empty($filtro_periodo)) {
    $where_conditions[] = "ia.periodo = '$filtro_periodo'";
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Obtener informes académicos
$query_informes = "SELECT ia.*, e.nombre, e.apellidos, e.documento, e.grado,
                          m.nombre as maestro_nombre, m.apellidos as maestro_apellidos
                   FROM informes_academicos ia 
                   JOIN estudiantes e ON ia.estudiante_id = e.ID 
                   JOIN maestros m ON ia.maestro_id = m.ID 
                   $where_clause
                   ORDER BY ia.fecha_creacion DESC";
$result_informes = mysqli_query($conexion, $query_informes);

// Obtener listas para filtros
$query_materias = "SELECT DISTINCT materia FROM informes_academicos ORDER BY materia";
$result_materias = mysqli_query($conexion, $query_materias);

$query_periodos = "SELECT DISTINCT periodo FROM informes_academicos ORDER BY periodo";
$result_periodos = mysqli_query($conexion, $query_periodos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informes Académicos - Consulta Pública</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2d3436, #636e72);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .user-info {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .filters {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 2px solid #dee2e6;
        }

        .filters h3 {
            margin-bottom: 15px;
            color: #2d3436;
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-weight: 600;
            margin-bottom: 5px;
            color: #2d3436;
        }

        .filter-group input,
        .filter-group select {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #74b9ff, #0984e3);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #a29bfe, #6c5ce7);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .informes-container {
            padding: 30px;
        }

        .informes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 25px;
        }

        .informe-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            border-left: 5px solid #74b9ff;
            transition: all 0.3s ease;
            position: relative;
        }

        .informe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .informe-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .estudiante-info h3 {
            color: #2d3436;
            margin-bottom: 5px;
            font-size: 1.3em;
        }

        .estudiante-info .meta {
            color: #636e72;
            font-size: 14px;
        }

        .periodo-badge {
            background: linear-gradient(135deg, #00b894, #00a085);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .materia-info {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .materia-info h4 {
            color: #2d3436;
            margin-bottom: 5px;
        }

        .maestro-info {
            color: #636e72;
            font-size: 14px;
        }

        .informe-content {
            margin-bottom: 15px;
        }

        .content-section {
            margin-bottom: 15px;
        }

        .content-section h5 {
            color: #2d3436;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .content-section p {
            color: #636e72;
            line-height: 1.5;
            font-size: 14px;
        }

        .tardanzas-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff3cd;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .tardanzas-count {
            background: #ffc107;
            color: #856404;
            padding: 5px 10px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 14px;
        }

        .fecha-info {
            text-align: right;
            color: #636e72;
            font-size: 12px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }

        .no-informes {
            text-align: center;
            padding: 60px 20px;
            color: #636e72;
        }

        .no-informes h3 {
            margin-bottom: 15px;
            font-size: 1.5em;
        }

        .back-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(255,255,255,0.9);
            color: #2d3436;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .back-btn:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        @media (max-width: 768px) {
            .filter-row {
                grid-template-columns: 1fr;
            }
            
            .informes-grid {
                grid-template-columns: 1fr;
            }
            
            .informe-header {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <?php
    $back_url = 'inicio.php';
    switch($tipo_usuario) {
        case 'estudiante': $back_url = 'adminest.php'; break;
        case 'acudiente': $back_url = 'adminacudientes.php'; break;
        case 'maestro': $back_url = 'adminmaes.php'; break;
        case 'coordinadora': $back_url = 'admincoo.php'; break;
        case 'rector': $back_url = 'adminrect.php'; break;
        case 'psicologo': $back_url = 'adminpsi.php'; break;
        case 'personal': $back_url = 'adminper.php'; break;
        case 'administrador': $back_url = 'admin.php'; break;
    }
    ?>
    <a href="<?php echo $back_url; ?>" class="back-btn">← Volver al Panel</a>
    
    <div class="container">
        <div class="header">
            <h1>📊 Informes Académicos</h1>
            <p>Consulta pública de informes de rendimiento estudiantil</p>
            <div class="user-info">
                <strong>Usuario:</strong> <?php echo $usuario_info['nombre'] . ' ' . $usuario_info['apellidos']; ?> 
                (<?php echo ucfirst($tipo_usuario); ?>)
            </div>
        </div>

        <div class="filters">
            <h3>🔍 Filtros de Búsqueda</h3>
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>👨‍🎓 Estudiante:</label>
                        <input type="text" name="estudiante" value="<?php echo htmlspecialchars($filtro_estudiante); ?>" 
                               placeholder="Nombre, apellido o documento...">
                    </div>
                    
                    <div class="filter-group">
                        <label>📚 Materia:</label>
                        <select name="materia">
                            <option value="">Todas las materias</option>
                            <?php while ($materia = mysqli_fetch_array($result_materias)): ?>
                                <option value="<?php echo $materia['materia']; ?>" 
                                        <?php echo ($filtro_materia == $materia['materia']) ? 'selected' : ''; ?>>
                                    <?php echo $materia['materia']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label>📅 Período:</label>
                        <select name="periodo">
                            <option value="">Todos los períodos</option>
                            <?php while ($periodo = mysqli_fetch_array($result_periodos)): ?>
                                <option value="<?php echo $periodo['periodo']; ?>" 
                                        <?php echo ($filtro_periodo == $periodo['periodo']) ? 'selected' : ''; ?>>
                                    <?php echo $periodo['periodo']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">🔍 Buscar</button>
                    <a href="ver_informes_publicos.php" class="btn btn-secondary">🔄 Limpiar Filtros</a>
                </div>
            </form>
        </div>

        <div class="informes-container">
            <?php if (mysqli_num_rows($result_informes) > 0): ?>
                <div class="informes-grid">
                    <?php while ($informe = mysqli_fetch_array($result_informes)): ?>
                        <div class="informe-card">
                            <div class="informe-header">
                                <div class="estudiante-info">
                                    <h3><?php echo $informe['apellidos'] . ', ' . $informe['nombre']; ?></h3>
                                    <div class="meta">
                                        <strong>Documento:</strong> <?php echo $informe['documento']; ?><br>
                                        <strong>Grado:</strong> <?php echo $informe['grado']; ?>
                                    </div>
                                </div>
                                <div class="periodo-badge">
                                    <?php echo $informe['periodo']; ?>
                                </div>
                            </div>

                            <div class="materia-info">
                                <h4>📚 <?php echo $informe['materia']; ?></h4>
                                <div class="maestro-info">
                                    <strong>Maestro:</strong> <?php echo $informe['maestro_nombre'] . ' ' . $informe['maestro_apellidos']; ?>
                                </div>
                            </div>

                            <?php if ($informe['llegadas_tarde'] > 0): ?>
                                <div class="tardanzas-info">
                                    <span class="tardanzas-count">⏰ <?php echo $informe['llegadas_tarde']; ?> tardanza(s)</span>
                                    <?php if (!empty($informe['observaciones_tardanzas'])): ?>
                                        <span style="font-size: 12px; color: #856404;">Ver observaciones</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div class="informe-content">
                                <div class="content-section">
                                    <h5>📈 Rendimiento Académico</h5>
                                    <p><?php echo nl2br(htmlspecialchars($informe['rendimiento_academico'])); ?></p>
                                </div>

                                <?php if (!empty($informe['observaciones_tardanzas'])): ?>
                                    <div class="content-section">
                                        <h5>⏱️ Observaciones sobre Tardanzas</h5>
                                        <p><?php echo nl2br(htmlspecialchars($informe['observaciones_tardanzas'])); ?></p>
                                    </div>
                                <?php endif; ?>

                                <div class="content-section">
                                    <h5>💡 Recomendaciones</h5>
                                    <p><?php echo nl2br(htmlspecialchars($informe['recomendaciones'])); ?></p>
                                </div>

                                <div class="content-section">
                                    <h5>📊 Consolidado de Notas</h5>
                                    <p><?php echo nl2br(htmlspecialchars($informe['consolidado_notas'])); ?></p>
                                </div>
                            </div>

                            <div class="fecha-info">
                                <strong>Fecha de creación:</strong> <?php echo date('d/m/Y H:i', strtotime($informe['fecha_creacion'])); ?><br>
                                <?php if ($informe['fecha_actualizacion'] != $informe['fecha_creacion']): ?>
                                    <strong>Última actualización:</strong> <?php echo date('d/m/Y H:i', strtotime($informe['fecha_actualizacion'])); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-informes">
                    <h3>📝 No se encontraron informes</h3>
                    <p>No hay informes académicos que coincidan con los filtros seleccionados.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>