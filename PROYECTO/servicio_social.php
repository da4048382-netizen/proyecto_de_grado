<?php
session_start();
include("conexion.php");

// Verificar que el usuario sea administrador (secretaría)
if (!isset($_SESSION['cedula_admin'])) {
    header("Location: login.php");
    exit();
}

$cedula_admin = $_SESSION['cedula_admin'];

// Obtener información del administrador
$query_admin = "SELECT * FROM administradores WHERE cedula = '$cedula_admin'";
$result_admin = mysqli_query($conexion, $query_admin);
$admin = mysqli_fetch_array($result_admin);

// Obtener lista de estudiantes
$query_estudiantes = "SELECT * FROM estudiantes ORDER BY apellidos, nombre";
$result_estudiantes = mysqli_query($conexion, $query_estudiantes);

// Obtener registros de servicio social
$query_servicios = "SELECT ss.*, e.nombre, e.apellidos, e.documento, e.grado
                    FROM servicio_social ss 
                    JOIN estudiantes e ON ss.estudiante_id = e.ID 
                    ORDER BY ss.fecha_registro DESC";
$result_servicios = mysqli_query($conexion, $query_servicios);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicio Social - Sistema Educativo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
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
            color: #2d3436;
            border-bottom: 3px solid #6c5ce7;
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
            color: #2d3436;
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
            border-color: #6c5ce7;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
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
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
            color: white;
        }

        .btn-success {
            background: linear-gradient(135deg, #00b894, #00cec9);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(135deg, #fdcb6e, #e17055);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #e17055, #d63031);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .servicios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .servicio-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        .servicio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .servicio-card.pendiente {
            border-left: 5px solid #fdcb6e;
        }

        .servicio-card.en_proceso {
            border-left: 5px solid #74b9ff;
        }

        .servicio-card.completado {
            border-left: 5px solid #00b894;
        }

        .servicio-card.cancelado {
            border-left: 5px solid #e17055;
        }

        .servicio-header {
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

        .estado-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .estado-badge.pendiente {
            background: #fdcb6e;
            color: #2d3436;
        }

        .estado-badge.en_proceso {
            background: #74b9ff;
            color: white;
        }

        .estado-badge.completado {
            background: #00b894;
            color: white;
        }

        .estado-badge.cancelado {
            background: #e17055;
            color: white;
        }

        .institucion-info {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .institucion-info h4 {
            color: #2d3436;
            margin-bottom: 10px;
        }

        .progress-bar {
            background: #e9ecef;
            border-radius: 10px;
            height: 20px;
            margin: 15px 0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(135deg, #00b894, #00cec9);
            border-radius: 10px;
            transition: width 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: 600;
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

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #6c5ce7;
        }

        .stat-label {
            color: #636e72;
            font-size: 14px;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .form-row,
            .form-row-3 {
                grid-template-columns: 1fr;
            }
            
            .nav-tabs {
                flex-direction: column;
            }
            
            .servicios-grid {
                grid-template-columns: 1fr;
            }
            
            .servicio-header {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <a href="admin.php" class="back-btn">← Volver al Panel</a>
    
    <div class="container">
        <div class="header">
            <h1>🎓 Servicio Social</h1>
            <p>Gestión y seguimiento del servicio social estudiantil</p>
            <p><strong>Secretaría:</strong> <?php echo $admin['nombre'] . ' ' . $admin['apellidos']; ?></p>
        </div>

        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showTab('registrar')">Registrar Servicio</button>
            <button class="nav-tab" onclick="showTab('gestionar')">Gestionar Servicios</button>
            <button class="nav-tab" onclick="showTab('estadisticas')">Estadísticas</button>
        </div>

        <!-- Tab: Registrar Servicio -->
        <div id="registrar" class="tab-content active">
            <h2>📝 Registrar Nuevo Servicio Social</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    ✅ Servicio social registrado exitosamente
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    ❌ Error al registrar el servicio: <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="guardar_servicio_social.php" method="POST">
                <div class="form-group">
                    <label for="estudiante_id">👨‍🎓 Estudiante:</label>
                    <select name="estudiante_id" id="estudiante_id" required>
                        <option value="">Seleccionar estudiante...</option>
                        <?php 
                        mysqli_data_seek($result_estudiantes, 0);
                        while ($estudiante = mysqli_fetch_array($result_estudiantes)): 
                        ?>
                            <option value="<?php echo $estudiante['ID']; ?>">
                                <?php echo $estudiante['apellidos'] . ', ' . $estudiante['nombre'] . ' - ' . $estudiante['documento'] . ' (' . $estudiante['grado'] . ')'; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="institucion">🏢 Institución donde realizará el servicio:</label>
                    <input type="text" name="institucion" id="institucion" required 
                           placeholder="Nombre de la institución o entidad">
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label for="supervisor_institucion">👤 Supervisor de la institución:</label>
                        <input type="text" name="supervisor_institucion" id="supervisor_institucion" required 
                               placeholder="Nombre completo del supervisor">
                    </div>

                    <div class="form-group">
                        <label for="telefono_supervisor">📞 Teléfono del supervisor:</label>
                        <input type="tel" name="telefono_supervisor" id="telefono_supervisor" required 
                               placeholder="Número de contacto">
                    </div>

                    <div class="form-group">
                        <label for="correo_supervisor">📧 Correo del supervisor:</label>
                        <input type="email" name="correo_supervisor" id="correo_supervisor" required 
                               placeholder="correo@institucion.com">
                    </div>
                </div>

                <div class="form-row-3">
                    <div class="form-group">
                        <label for="fecha_inicio">📅 Fecha de inicio:</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" required>
                    </div>

                    <div class="form-group">
                        <label for="fecha_fin">📅 Fecha de finalización:</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" required>
                    </div>

                    <div class="form-group">
                        <label for="horas_requeridas">⏱️ Horas requeridas:</label>
                        <input type="number" name="horas_requeridas" id="horas_requeridas" 
                               min="1" value="80" required placeholder="80">
                    </div>
                </div>

                <div class="form-group">
                    <label for="observaciones">📝 Observaciones iniciales:</label>
                    <textarea name="observaciones" id="observaciones" 
                              placeholder="Observaciones o notas adicionales sobre el servicio social..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">💾 Registrar Servicio Social</button>
            </form>
        </div>

        <!-- Tab: Gestionar Servicios -->
        <div id="gestionar" class="tab-content">
            <h2>📋 Servicios Sociales Registrados</h2>
            
            <div class="servicios-grid">
                <?php if (mysqli_num_rows($result_servicios) > 0): ?>
                    <?php while ($servicio = mysqli_fetch_array($result_servicios)): ?>
                        <?php 
                        $porcentaje = ($servicio['horas_requeridas'] > 0) ? 
                                     round(($servicio['horas_completadas'] / $servicio['horas_requeridas']) * 100) : 0;
                        ?>
                        <div class="servicio-card <?php echo $servicio['estado']; ?>">
                            <div class="servicio-header">
                                <div class="estudiante-info">
                                    <h3><?php echo $servicio['apellidos'] . ', ' . $servicio['nombre']; ?></h3>
                                    <div class="meta">
                                        <strong>Documento:</strong> <?php echo $servicio['documento']; ?><br>
                                        <strong>Grado:</strong> <?php echo $servicio['grado']; ?>
                                    </div>
                                </div>
                                <div class="estado-badge <?php echo $servicio['estado']; ?>">
                                    <?php echo str_replace('_', ' ', $servicio['estado']); ?>
                                </div>
                            </div>

                            <div class="institucion-info">
                                <h4>🏢 <?php echo $servicio['institucion']; ?></h4>
                                <p><strong>Supervisor:</strong> <?php echo $servicio['supervisor_institucion']; ?></p>
                                <p><strong>Contacto:</strong> <?php echo $servicio['telefono_supervisor']; ?> | <?php echo $servicio['correo_supervisor']; ?></p>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <strong>📅 Período:</strong> 
                                <?php echo date('d/m/Y', strtotime($servicio['fecha_inicio'])); ?> - 
                                <?php echo date('d/m/Y', strtotime($servicio['fecha_fin'])); ?>
                            </div>

                            <div>
                                <strong>⏱️ Progreso de horas:</strong>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo min($porcentaje, 100); ?>%">
                                        <?php echo $servicio['horas_completadas']; ?>/<?php echo $servicio['horas_requeridas']; ?> horas (<?php echo $porcentaje; ?>%)
                                    </div>
                                </div>
                            </div>

                            <?php if (!empty($servicio['actividades_realizadas'])): ?>
                                <div style="margin-top: 15px;">
                                    <strong>📋 Actividades:</strong>
                                    <p style="font-size: 14px; color: #636e72; margin-top: 5px;">
                                        <?php echo substr($servicio['actividades_realizadas'], 0, 100) . '...'; ?>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <div style="margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                                <a href="editar_servicio_social.php?id=<?php echo $servicio['id']; ?>" class="btn btn-warning">✏️ Editar</a>
                                <a href="ver_servicio_social.php?id=<?php echo $servicio['id']; ?>" class="btn btn-primary">👁️ Ver Detalles</a>
                            </div>

                            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #dee2e6; font-size: 12px; color: #636e72;">
                                <strong>Registrado:</strong> <?php echo date('d/m/Y H:i', strtotime($servicio['fecha_registro'])); ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #636e72;">
                        <h3>🎓 No hay servicios sociales registrados</h3>
                        <p>Comienza registrando el primer servicio social</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Estadísticas -->
        <div id="estadisticas" class="tab-content">
            <h2>📊 Estadísticas de Servicio Social</h2>
            
            <?php
            // Obtener estadísticas
            $query_stats = "SELECT 
                                COUNT(*) as total,
                                SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
                                SUM(CASE WHEN estado = 'en_proceso' THEN 1 ELSE 0 END) as en_proceso,
                                SUM(CASE WHEN estado = 'completado' THEN 1 ELSE 0 END) as completados,
                                SUM(CASE WHEN estado = 'cancelado' THEN 1 ELSE 0 END) as cancelados,
                                AVG(horas_completadas) as promedio_horas
                            FROM servicio_social";
            $result_stats = mysqli_query($conexion, $query_stats);
            $stats = mysqli_fetch_array($result_stats);
            ?>
            
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total']; ?></div>
                    <div class="stat-label">Total Servicios</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['pendientes']; ?></div>
                    <div class="stat-label">Pendientes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['en_proceso']; ?></div>
                    <div class="stat-label">En Proceso</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['completados']; ?></div>
                    <div class="stat-label">Completados</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['cancelados']; ?></div>
                    <div class="stat-label">Cancelados</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo round($stats['promedio_horas'], 1); ?></div>
                    <div class="stat-label">Promedio Horas</div>
                </div>
            </div>

            <?php
            // Servicios próximos a vencer
            $query_proximos = "SELECT ss.*, e.nombre, e.apellidos, e.documento
                               FROM servicio_social ss 
                               JOIN estudiantes e ON ss.estudiante_id = e.ID 
                               WHERE ss.estado IN ('pendiente', 'en_proceso') 
                               AND ss.fecha_fin <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                               ORDER BY ss.fecha_fin ASC";
            $result_proximos = mysqli_query($conexion, $query_proximos);
            ?>

            <?php if (mysqli_num_rows($result_proximos) > 0): ?>
                <h3 style="margin-top: 30px; color: #e17055;">⚠️ Servicios próximos a vencer (30 días)</h3>
                <div class="servicios-grid">
                    <?php while ($proximo = mysqli_fetch_array($result_proximos)): ?>
                        <div class="servicio-card" style="border-left: 5px solid #e17055;">
                            <h4><?php echo $proximo['apellidos'] . ', ' . $proximo['nombre']; ?></h4>
                            <p><strong>Institución:</strong> <?php echo $proximo['institucion']; ?></p>
                            <p><strong>Vence:</strong> <?php echo date('d/m/Y', strtotime($proximo['fecha_fin'])); ?></p>
                            <p><strong>Progreso:</strong> <?php echo $proximo['horas_completadas']; ?>/<?php echo $proximo['horas_requeridas']; ?> horas</p>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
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

        // Validar fechas
        document.getElementById('fecha_inicio').addEventListener('change', function() {
            const fechaInicio = new Date(this.value);
            const fechaFin = document.getElementById('fecha_fin');
            
            // Establecer fecha mínima para fecha fin
            fechaFin.min = this.value;
            
            // Si la fecha fin es anterior a la de inicio, limpiarla
            if (fechaFin.value && new Date(fechaFin.value) < fechaInicio) {
                fechaFin.value = '';
            }
        });
    </script>
</body>
</html>