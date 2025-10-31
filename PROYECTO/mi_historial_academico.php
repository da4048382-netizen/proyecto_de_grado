<?php
session_start();

// Verificar si el usuario está logueado y es estudiante
if (!isset($_SESSION['documento']) || $_SESSION['tipo_usuario'] !== 'estudiante') {
    header("Location: loginest.php");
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

// Obtener información del estudiante (alias ID para consistencia)
$stmt = $conn->prepare("SELECT ID AS id, nombre, apellidos, documento, grado FROM estudiantes WHERE documento = ?");
$stmt->execute([$_SESSION['documento']]);
$estudiante = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$estudiante) {
    header("Location: loginest.php");
    exit();
}

// Obtener consolidados del estudiante
$stmt = $conn->prepare("
    SELECT c.*, m.nombre as maestro_nombre, m.apellidos as maestro_apellidos 
    FROM consolidados_estudiantes c
    LEFT JOIN maestros m ON c.maestro_id = m.id
    WHERE c.estudiante_id = ?
    ORDER BY c.fecha_actualizacion DESC
");
$stmt->execute([$estudiante['id']]);
$consolidados = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener recomendaciones del estudiante
$stmt = $conn->prepare("
    SELECT r.*, m.nombre as maestro_nombre, m.apellidos as maestro_apellidos 
    FROM recomendaciones_estudiantes r
    LEFT JOIN maestros m ON r.maestro_id = m.id
    WHERE r.estudiante_id = ?
    ORDER BY r.fecha_creacion DESC
");
$stmt->execute([$estudiante['id']]);
$recomendaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener anotaciones del estudiante
$stmt = $conn->prepare("
    SELECT a.*, m.nombre as maestro_nombre, m.apellidos as maestro_apellidos 
    FROM anotaciones_estudiantes a
    LEFT JOIN maestros m ON a.maestro_id = m.id
    WHERE a.estudiante_id = ?
    ORDER BY a.fecha_incidente DESC
");
$stmt->execute([$estudiante['id']]);
$anotaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener llegadas tarde del estudiante
$stmt = $conn->prepare("
    SELECT l.*, m.nombre as maestro_nombre, m.apellidos as maestro_apellidos 
    FROM llegadas_tarde l
    LEFT JOIN maestros m ON l.maestro_id = m.id
    WHERE l.estudiante_id = ?
    ORDER BY l.fecha_llegada_tarde DESC
");
$stmt->execute([$estudiante['id']]);
$llegadas_tarde = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener horas de labor social del estudiante
$stmt = $conn->prepare("
    SELECT h.*, m.nombre as maestro_nombre, m.apellidos as maestro_apellidos 
    FROM horas_labor_social h
    LEFT JOIN maestros m ON h.maestro_supervisor_id = m.id
    WHERE h.estudiante_id = ?
    ORDER BY h.fecha_actividad DESC
");
$stmt->execute([$estudiante['id']]);
$horas_labor_social = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcular estadísticas
$total_horas_labor = array_sum(array_column($horas_labor_social, 'horas_completadas'));
$total_llegadas_tarde = count($llegadas_tarde);
$total_anotaciones_positivas = count(array_filter($anotaciones, function($a) { return $a['tipo_anotacion'] === 'positiva'; }));
$total_anotaciones_negativas = count(array_filter($anotaciones, function($a) { return $a['tipo_anotacion'] === 'negativa'; }));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Historial Académico</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .student-info {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .student-info h2 {
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 30px;
            background: #f8f9fa;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 0.9em;
        }

        .positive { color: #27ae60; }
        .negative { color: #e74c3c; }
        .neutral { color: #3498db; }
        .warning { color: #f39c12; }

        .tabs {
            display: flex;
            background: #ecf0f1;
            border-bottom: 1px solid #bdc3c7;
        }

        .tab {
            flex: 1;
            padding: 15px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1em;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .tab.active {
            background: white;
            border-bottom-color: #3498db;
            color: #3498db;
            font-weight: bold;
        }

        .tab:hover {
            background: #d5dbdb;
        }

        .tab-content {
            display: none;
            padding: 30px;
        }

        .tab-content.active {
            display: block;
        }

        .record-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .record-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .record-title {
            font-size: 1.2em;
            font-weight: bold;
            color: #2c3e50;
        }

        .record-date {
            color: #7f8c8d;
            font-size: 0.9em;
        }

        .record-teacher {
            color: #3498db;
            font-size: 0.9em;
            margin-bottom: 10px;
        }

        .record-content {
            line-height: 1.6;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge.positiva { background: #d5f4e6; color: #27ae60; }
        .badge.negativa { background: #fadbd8; color: #e74c3c; }
        .badge.informativa { background: #d6eaf8; color: #3498db; }
        .badge.alta { background: #fadbd8; color: #e74c3c; }
        .badge.media { background: #fdeaa7; color: #f39c12; }
        .badge.baja { background: #d5f4e6; color: #27ae60; }

        .no-records {
            text-align: center;
            color: #7f8c8d;
            font-style: italic;
            padding: 40px;
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            text-decoration: none;
            font-size: 1em;
            transition: background 0.3s ease;
        }

        .back-button:hover {
            background: #2980b9;
        }

        .grade-display {
            display: flex;
            gap: 15px;
            margin: 10px 0;
        }

        .grade-item {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            flex: 1;
        }

        .grade-label {
            font-size: 0.8em;
            color: #666;
            margin-bottom: 5px;
        }

        .grade-value {
            font-size: 1.2em;
            font-weight: bold;
            color: #2c3e50;
        }

        @media (max-width: 768px) {
            .tabs {
                flex-direction: column;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .record-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <a href="javascript:history.back()" class="back-button">← Volver</a>
    
    <div class="container">
        <div class="header">
            <h1>Mi Historial Académico</h1>
            <div class="student-info">
                <h2><?php echo htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellidos']); ?></h2>
                <p>Documento: <?php echo htmlspecialchars($estudiante['documento']); ?></p>
                <p>Grado: <?php echo htmlspecialchars($estudiante['grado'] ?? 'No especificado'); ?></p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number positive"><?php echo number_format($total_horas_labor, 1); ?></div>
                <div class="stat-label">Horas Labor Social</div>
            </div>
            <div class="stat-card">
                <div class="stat-number neutral"><?php echo count($consolidados); ?></div>
                <div class="stat-label">Consolidados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number positive"><?php echo $total_anotaciones_positivas; ?></div>
                <div class="stat-label">Anotaciones Positivas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number negative"><?php echo $total_anotaciones_negativas; ?></div>
                <div class="stat-label">Anotaciones Negativas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number warning"><?php echo $total_llegadas_tarde; ?></div>
                <div class="stat-label">Llegadas Tarde</div>
            </div>
            <div class="stat-card">
                <div class="stat-number neutral"><?php echo count($recomendaciones); ?></div>
                <div class="stat-label">Recomendaciones</div>
            </div>
        </div>

        <div class="tabs">
            <button class="tab active" onclick="showTab('consolidados')">Consolidados</button>
            <button class="tab" onclick="showTab('recomendaciones')">Recomendaciones</button>
            <button class="tab" onclick="showTab('anotaciones')">Anotaciones</button>
            <button class="tab" onclick="showTab('llegadas-tarde')">Llegadas Tarde</button>
            <button class="tab" onclick="showTab('labor-social')">Labor Social</button>
        </div>

        <!-- Tab Consolidados -->
        <div id="consolidados" class="tab-content active">
            <?php if (empty($consolidados)): ?>
                <div class="no-records">No tienes consolidados registrados aún.</div>
            <?php else: ?>
                <?php foreach ($consolidados as $consolidado): ?>
                    <div class="record-card">
                        <div class="record-header">
                            <div class="record-title">Consolidado - Período <?php echo htmlspecialchars($consolidado['periodo']); ?></div>
                            
                        </div>
                        <div class="record-teacher">Registrado por: <?php echo htmlspecialchars($consolidado['maestro_nombre'] . ' ' . $consolidado['maestro_apellidos']); ?></div>
                        
                        <div class="grade-display">
                            <div class="grade-item">
                                <div class="grade-label">Nota 1</div>
                                <div class="grade-value"><?php echo isset($consolidado['nota_periodo1']) ? number_format($consolidado['nota_periodo1'], 1) : '-'; ?></div>
                            </div>
                            <div class="grade-item">
                                <div class="grade-label">Nota 2</div>
                                <div class="grade-value"><?php echo isset($consolidado['nota_periodo2']) ? number_format($consolidado['nota_periodo2'], 1) : '-'; ?></div>
                            </div>
                            <div class="grade-item">
                                <div class="grade-label">Nota 3</div>
                                <div class="grade-value"><?php echo isset($consolidado['nota_periodo3']) ? number_format($consolidado['nota_periodo3'], 1) : '-'; ?></div>
                            </div>
                            <div class="grade-item">
                                <div class="grade-label">Nota 4</div>
                                <div class="grade-value"><?php echo isset($consolidado['nota_periodo4']) ? number_format($consolidado['nota_periodo4'], 1) : '-'; ?></div>
                            </div>
                            <div class="grade-item">
                                <div class="grade-label">Nota final</div>
                                <div class="grade-value"><?php echo isset($consolidado['nota_final']) ? number_format($consolidado['nota_final'], 1) : '-'; ?></div>
                            </div>
                        </div>
                        
                        <?php if ($consolidado['observaciones']): ?>
                            <div class="record-content">
                                <strong>Observaciones:</strong><br>
                                <?php echo nl2br(htmlspecialchars($consolidado['observaciones'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Tab Recomendaciones -->
        <div id="recomendaciones" class="tab-content">
            <?php if (empty($recomendaciones)): ?>
                <div class="no-records">No tienes recomendaciones registradas aún.</div>
            <?php else: ?>
                <?php foreach ($recomendaciones as $recomendacion): ?>
                    <div class="record-card">
                        <div class="record-header">
                            <div class="record-title"><?php echo htmlspecialchars($recomendacion['titulo']); ?></div>
                            <div>
                                <span class="badge <?php echo $recomendacion['prioridad']; ?>"><?php echo ucfirst($recomendacion['prioridad']); ?></span>
                                <div class="record-date"><?php echo date('d/m/Y', strtotime($recomendacion['fecha_creacion'])); ?></div>
                            </div>
                        </div>
                        <div class="record-teacher">Por: <?php echo htmlspecialchars($recomendacion['maestro_nombre'] . ' ' . $recomendacion['maestro_apellidos']); ?></div>
                        <div class="record-content">
                            <strong>Tipo:</strong> <?php echo ucfirst(htmlspecialchars($recomendacion['tipo_recomendacion'])); ?><br>
                            <strong>Descripción:</strong><br>
                            <?php echo nl2br(htmlspecialchars($recomendacion['descripcion'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Tab Anotaciones -->
        <div id="anotaciones" class="tab-content">
            <?php if (empty($anotaciones)): ?>
                <div class="no-records">No tienes anotaciones registradas aún.</div>
            <?php else: ?>
                <?php foreach ($anotaciones as $anotacion): ?>
                    <div class="record-card">
                        <div class="record-header">
                            <div class="record-title"><?php echo htmlspecialchars($anotacion['titulo']); ?></div>
                            <div>
                                
                                <div class="record-date"><?php echo date('d/m/Y', strtotime($anotacion['fecha_incidente'])); ?></div>
                            
                        </div>
                        <div class="record-teacher">Por: <?php echo htmlspecialchars($anotacion['maestro_nombre'] . ' ' . $anotacion['maestro_apellidos']); ?></div>
                        <div class="record-content">
                            <strong>Categoría:</strong> <?php echo ucfirst(htmlspecialchars($anotacion['categoria'])); ?><br>
                            <?php if (!empty($anotacion['gravedad'])): ?>
                                <strong>Gravedad:</strong> <span class="badge <?php echo $anotacion['gravedad']; ?>"><?php echo ucfirst($anotacion['gravedad']); ?></span><br>
                            <?php endif; ?>
                            <strong>Descripción:</strong><br>
                            <?php echo nl2br(htmlspecialchars($anotacion['descripcion'])); ?>
                            
                            <?php if ($anotacion['acciones_tomadas']): ?>
                                <br><br><strong>Acciones tomadas:</strong><br>
                                <?php echo nl2br(htmlspecialchars($anotacion['acciones_tomadas'])); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Tab Llegadas Tarde -->
        <div id="llegadas-tarde" class="tab-content">
            <?php if (empty($llegadas_tarde)): ?>
                <div class="no-records">No tienes llegadas tarde registradas.</div>
            <?php else: ?>
                <?php foreach ($llegadas_tarde as $llegada): ?>
                    <div class="record-card">
                        <div class="record-header">
                            <div class="record-title">Llegada Tarde - <?php echo htmlspecialchars($llegada['materia']); ?></div>
                            <div class="record-date"><?php echo date('d/m/Y', strtotime($llegada['fecha_llegada_tarde'])); ?></div>
                        </div>
                        <div class="record-teacher">Reportado por: <?php echo htmlspecialchars($llegada['maestro_nombre'] . ' ' . $llegada['maestro_apellido']); ?></div>
                        <div class="record-content">
                            <strong>Hora de llegada:</strong> <?php echo date('H:i', strtotime($llegada['hora_llegada'])); ?><br>
                            <strong>Hora de inicio de clase:</strong> <?php echo date('H:i', strtotime($llegada['hora_inicio_clase'])); ?><br>
                            <strong>Minutos de retraso:</strong> <?php echo $llegada['minutos_tarde']; ?> minutos<br>
                            
                            <?php if ($llegada['motivo_reportado']): ?>
                                <strong>Motivo reportado:</strong> <?php echo htmlspecialchars($llegada['motivo_reportado']); ?><br>
                            <?php endif; ?>
                            
                            <strong>Justificación:</strong> 
                            <span class="badge <?php echo $llegada['justificacion_aceptada'] ? 'positiva' : 'negativa'; ?>">
                                <?php echo $llegada['justificacion_aceptada'] ? 'Aceptada' : 'No aceptada'; ?>
                            </span><br>
                            
                            <?php if ($llegada['observaciones']): ?>
                                <strong>Observaciones:</strong><br>
                                <?php echo nl2br(htmlspecialchars($llegada['observaciones'])); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Tab Labor Social -->
        <div id="labor-social" class="tab-content">
            <?php if (empty($horas_labor_social)): ?>
                <div class="no-records">No tienes horas de labor social registradas aún.</div>
            <?php else: ?>
                <?php foreach ($horas_labor_social as $labor): ?>
                    <div class="record-card">
                        <div class="record-header">
                            <div class="record-title"><?php echo htmlspecialchars($labor['actividad']); ?></div>
                            <div>
                                <strong><?php echo number_format($labor['horas_completadas'], 1); ?> horas</strong>
                                <div class="record-date"><?php echo date('d/m/Y', strtotime($labor['fecha_actividad'])); ?></div>
                            </div>
                        </div>
                        <div class="record-teacher">Supervisado por: <?php echo htmlspecialchars($labor['maestro_nombre'] . ' ' . $labor['maestro_apellido']); ?></div>
                        <div class="record-content">
                            <strong>Lugar:</strong> <?php echo htmlspecialchars($labor['lugar_actividad']); ?><br>
                            <strong>Horario:</strong> <?php echo date('H:i', strtotime($labor['hora_inicio'])); ?> - <?php echo date('H:i', strtotime($labor['hora_fin'])); ?><br>
                            <strong>Estado:</strong> <span class="badge <?php echo $labor['estado'] === 'validada' ? 'positiva' : 'neutral'; ?>"><?php echo ucfirst($labor['estado']); ?></span><br>
                            
                            <strong>Descripción de la actividad:</strong><br>
                            <?php echo nl2br(htmlspecialchars($labor['descripcion_actividad'])); ?>
                            
                            <?php if ($labor['observaciones_maestro']): ?>
                                <br><br><strong>Observaciones del supervisor:</strong><br>
                                <?php echo nl2br(htmlspecialchars($labor['observaciones_maestro'])); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Ocultar todos los contenidos de tabs
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => {
                content.classList.remove('active');
            });
            
            // Remover clase active de todos los tabs
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Mostrar el contenido del tab seleccionado
            document.getElementById(tabName).classList.add('active');
            
            // Agregar clase active al tab clickeado
            event.target.classList.add('active');
        }
    </script>
</body>
</html>