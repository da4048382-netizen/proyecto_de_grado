<?php
session_start();
include("conexion.php");

// Verificar que el usuario sea un maestro
if (!isset($_SESSION['cedula_maestro'])) {
    header("Location: loginmaes.php");
    exit();
}

$cedula_maestro = $_SESSION['cedula_maestro'];

// Obtener información del maestro
$query_maestro = "SELECT * FROM maestros WHERE cedula = '$cedula_maestro'";
$result_maestro = mysqli_query($conexion, $query_maestro);
$maestro = mysqli_fetch_array($result_maestro);

// Obtener lista de estudiantes
$query_estudiantes = "SELECT * FROM estudiantes ORDER BY apellidos, nombre";
$result_estudiantes = mysqli_query($conexion, $query_estudiantes);

// Obtener informes del maestro
$query_informes = "SELECT ia.*, e.nombre, e.apellidos, e.documento 
                   FROM informes_academicos ia 
                   JOIN estudiantes e ON ia.estudiante_id = e.ID 
                   WHERE ia.maestro_id = " . $maestro['ID'] . " 
                   ORDER BY ia.fecha_creacion DESC";
$result_informes = mysqli_query($conexion, $query_informes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informes Académicos - Sistema Educativo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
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

        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        .nav-tabs {
            display: flex;
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }

        .nav-tab {
            flex: 1;
            padding: 15px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            color: #6c757d;
            transition: all 0.3s ease;
        }

        .nav-tab.active {
            background: white;
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
        }

        .nav-tab:hover {
            background: #e9ecef;
        }

        .tab-content {
            display: none;
            padding: 30px;
        }

        .tab-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }

        .informes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .informe-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            border-left: 5px solid #3498db;
            transition: transform 0.3s ease;
        }

        .informe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .informe-card h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .informe-card .meta {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .informe-card .content {
            margin-bottom: 15px;
        }

        .informe-card .actions {
            display: flex;
            gap: 10px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .back-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(255,255,255,0.9);
            color: #2c3e50;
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .nav-tabs {
                flex-direction: column;
            }
            
            .informes-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <a href="adminmaes.php" class="back-btn">← Volver al Panel</a>
    
    <div class="container">
        <div class="header">
            <h1>📊 Informes Académicos</h1>
            <p>Gestión de informes detallados de rendimiento estudiantil</p>
            <p><strong>Maestro:</strong> <?php echo $maestro['nombre'] . ' ' . $maestro['apellidos']; ?></p>
        </div>

        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showTab('crear')">Crear Informe</button>
            <button class="nav-tab" onclick="showTab('mis-informes')">Mis Informes</button>
        </div>

        <!-- Tab: Crear Informe -->
        <div id="crear" class="tab-content active">
            <h2>📝 Crear Nuevo Informe Académico</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    ✅ Informe creado exitosamente
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    ❌ Error al crear el informe: <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="guardar_informe.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="estudiante_id">👨‍🎓 Estudiante:</label>
                        <select name="estudiante_id" id="estudiante_id" required>
                            <option value="">Seleccionar estudiante...</option>
                            <?php while ($estudiante = mysqli_fetch_array($result_estudiantes)): ?>
                                <option value="<?php echo $estudiante['ID']; ?>">
                                    <?php echo $estudiante['apellidos'] . ', ' . $estudiante['nombre'] . ' - ' . $estudiante['documento']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="materia">📚 Materia:</label>
                        <input type="text" name="materia" id="materia" required 
                               placeholder="Ej: Matemáticas, Español, Ciencias...">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="periodo">📅 Período Académico:</label>
                        <select name="periodo" id="periodo" required>
                            <option value="">Seleccionar período...</option>
                            <option value="Primer Período">Primer Período</option>
                            <option value="Segundo Período">Segundo Período</option>
                            <option value="Tercer Período">Tercer Período</option>
                            <option value="Cuarto Período">Cuarto Período</option>
                            <option value="Anual">Informe Anual</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="llegadas_tarde">⏰ Llegadas Tarde:</label>
                        <input type="number" name="llegadas_tarde" id="llegadas_tarde" 
                               min="0" value="0" placeholder="Número de llegadas tarde">
                    </div>
                </div>

                <div class="form-group">
                    <label for="rendimiento_academico">📈 Rendimiento Académico:</label>
                    <textarea name="rendimiento_academico" id="rendimiento_academico" required
                              placeholder="Describa detalladamente el rendimiento del estudiante en la materia..."></textarea>
                </div>

                <div class="form-group">
                    <label for="observaciones_tardanzas">⏱️ Observaciones sobre Tardanzas:</label>
                    <textarea name="observaciones_tardanzas" id="observaciones_tardanzas"
                              placeholder="Observaciones específicas sobre las llegadas tarde (opcional)..."></textarea>
                </div>

                <div class="form-group">
                    <label for="recomendaciones">💡 Recomendaciones:</label>
                    <textarea name="recomendaciones" id="recomendaciones" required
                              placeholder="Recomendaciones para mejorar el rendimiento del estudiante..."></textarea>
                </div>

                <div class="form-group">
                    <label for="consolidado_notas">📊 Consolidado de Notas:</label>
                    <textarea name="consolidado_notas" id="consolidado_notas" required
                              placeholder="Detalle las calificaciones obtenidas: evaluaciones, tareas, participación, etc..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">💾 Guardar Informe</button>
            </form>
        </div>

        <!-- Tab: Mis Informes -->
        <div id="mis-informes" class="tab-content">
            <h2>📋 Mis Informes Creados</h2>
            
            <div class="informes-grid">
                <?php if (mysqli_num_rows($result_informes) > 0): ?>
                    <?php while ($informe = mysqli_fetch_array($result_informes)): ?>
                        <div class="informe-card">
                            <h3><?php echo $informe['apellidos'] . ', ' . $informe['nombre']; ?></h3>
                            <div class="meta">
                                <strong>Materia:</strong> <?php echo $informe['materia']; ?><br>
                                <strong>Período:</strong> <?php echo $informe['periodo']; ?><br>
                                <strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($informe['fecha_creacion'])); ?><br>
                                <strong>Tardanzas:</strong> <?php echo $informe['llegadas_tarde']; ?>
                            </div>
                            <div class="content">
                                <strong>Rendimiento:</strong><br>
                                <?php echo substr($informe['rendimiento_academico'], 0, 150) . '...'; ?>
                            </div>
                            <div class="actions">
                                <a href="ver_informe.php?id=<?php echo $informe['id']; ?>" class="btn btn-primary">👁️ Ver</a>
                                <a href="editar_informe.php?id=<?php echo $informe['id']; ?>" class="btn btn-warning">✏️ Editar</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #6c757d;">
                        <h3>📝 No hay informes creados</h3>
                        <p>Comienza creando tu primer informe académico</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Ocultar todos los tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Remover clase active de todos los botones
            const buttons = document.querySelectorAll('.nav-tab');
            buttons.forEach(btn => btn.classList.remove('active'));
            
            // Mostrar el tab seleccionado
            document.getElementById(tabName).classList.add('active');
            
            // Activar el botón correspondiente
            event.target.classList.add('active');
        }
    </script>
</body>
</html>