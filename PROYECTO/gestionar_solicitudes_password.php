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

// Obtener solicitudes de recuperación de contraseña
$query_solicitudes = "SELECT * FROM solicitudes_password ORDER BY fecha_solicitud DESC";
$result_solicitudes = mysqli_query($conexion, $query_solicitudes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Solicitudes de Contraseña - Sistema Educativo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e17055 0%, #f39c12 100%);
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
            border-bottom: 3px solid #e17055;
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

        .solicitudes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .solicitud-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        .solicitud-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .solicitud-card.pendiente {
            border-left: 5px solid #fdcb6e;
        }

        .solicitud-card.aprobada {
            border-left: 5px solid #00b894;
        }

        .solicitud-card.rechazada {
            border-left: 5px solid #e17055;
        }

        .solicitud-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .usuario-info h3 {
            color: #2d3436;
            margin-bottom: 5px;
            font-size: 1.3em;
        }

        .usuario-info .meta {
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

        .estado-badge.aprobada {
            background: #00b894;
            color: white;
        }

        .estado-badge.rechazada {
            background: #e17055;
            color: white;
        }

        .solicitud-details {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            margin-right: 8px;
            margin-bottom: 8px;
        }

        .btn-success {
            background: linear-gradient(135deg, #00b894, #00cec9);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #e17055, #d63031);
            color: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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
            color: #e17055;
        }

        .stat-label {
            color: #636e72;
            font-size: 14px;
            margin-top: 5px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            position: relative;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 15px;
        }

        .close:hover {
            color: #000;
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
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        @media (max-width: 768px) {
            .nav-tabs {
                flex-direction: column;
            }
            
            .solicitudes-grid {
                grid-template-columns: 1fr;
            }
            
            .solicitud-header {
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
            <h1>🔐 Gestión de Solicitudes de Contraseña</h1>
            <p>Administración de solicitudes de recuperación de contraseña</p>
            <p><strong>Secretaría:</strong> <?php echo $admin['nombre'] . ' ' . $admin['apellidos']; ?></p>
        </div>

        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showTab('pendientes')">Solicitudes Pendientes</button>
            <button class="nav-tab" onclick="showTab('historial')">Historial</button>
            <button class="nav-tab" onclick="showTab('estadisticas')">Estadísticas</button>
        </div>

        <!-- Tab: Solicitudes Pendientes -->
        <div id="pendientes" class="tab-content active">
            <h2>⏳ Solicitudes Pendientes</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    ✅ Solicitud procesada exitosamente
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    ❌ Error: <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <div class="solicitudes-grid">
                <?php 
                mysqli_data_seek($result_solicitudes, 0);
                $hay_pendientes = false;
                while ($solicitud = mysqli_fetch_array($result_solicitudes)): 
                    if ($solicitud['estado'] == 'pendiente'):
                        $hay_pendientes = true;
                ?>
                    <div class="solicitud-card pendiente">
                        <div class="solicitud-header">
                            <div class="usuario-info">
                                <h3><?php echo $solicitud['nombre_completo']; ?></h3>
                                <div class="meta">
                                    <strong>Tipo:</strong> <?php echo ucfirst($solicitud['tipo_usuario']); ?><br>
                                    <strong>Documento:</strong> <?php echo $solicitud['documento_usuario']; ?><br>
                                    <strong>Correo:</strong> <?php echo $solicitud['correo_usuario']; ?>
                                </div>
                            </div>
                            <div class="estado-badge pendiente">Pendiente</div>
                        </div>

                        <div class="solicitud-details">
                            <p><strong>📅 Fecha de solicitud:</strong> <?php echo date('d/m/Y H:i', strtotime($solicitud['fecha_solicitud'])); ?></p>
                            
                            <?php if (!empty($solicitud['motivo'])): ?>
                                <p><strong>📝 Motivo:</strong> <?php echo $solicitud['motivo']; ?></p>
                            <?php endif; ?>
                            
                            <p><strong>🔑 Token:</strong> <code><?php echo substr($solicitud['token'], 0, 16) . '...'; ?></code></p>
                        </div>

                        <div style="margin-top: 20px;">
                            <button class="btn btn-success" onclick="aprobarSolicitud(<?php echo $solicitud['id']; ?>, '<?php echo $solicitud['nombre_completo']; ?>')">
                                ✅ Aprobar y Generar Contraseña
                            </button>
                            <button class="btn btn-danger" onclick="rechazarSolicitud(<?php echo $solicitud['id']; ?>, '<?php echo $solicitud['nombre_completo']; ?>')">
                                ❌ Rechazar Solicitud
                            </button>
                        </div>
                    </div>
                <?php 
                    endif;
                endwhile; 
                
                if (!$hay_pendientes):
                ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #636e72;">
                        <h3>✅ No hay solicitudes pendientes</h3>
                        <p>Todas las solicitudes han sido procesadas</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Historial -->
        <div id="historial" class="tab-content">
            <h2>📋 Historial de Solicitudes</h2>
            
            <div class="solicitudes-grid">
                <?php 
                mysqli_data_seek($result_solicitudes, 0);
                $hay_historial = false;
                while ($solicitud = mysqli_fetch_array($result_solicitudes)): 
                    if ($solicitud['estado'] != 'pendiente'):
                        $hay_historial = true;
                ?>
                    <div class="solicitud-card <?php echo $solicitud['estado']; ?>">
                        <div class="solicitud-header">
                            <div class="usuario-info">
                                <h3><?php echo $solicitud['nombre_completo']; ?></h3>
                                <div class="meta">
                                    <strong>Tipo:</strong> <?php echo ucfirst($solicitud['tipo_usuario']); ?><br>
                                    <strong>Documento:</strong> <?php echo $solicitud['documento_usuario']; ?>
                                </div>
                            </div>
                            <div class="estado-badge <?php echo $solicitud['estado']; ?>">
                                <?php echo ucfirst($solicitud['estado']); ?>
                            </div>
                        </div>

                        <div class="solicitud-details">
                            <p><strong>📅 Solicitado:</strong> <?php echo date('d/m/Y H:i', strtotime($solicitud['fecha_solicitud'])); ?></p>
                            
                            <?php if ($solicitud['fecha_procesamiento']): ?>
                                <p><strong>⚡ Procesado:</strong> <?php echo date('d/m/Y H:i', strtotime($solicitud['fecha_procesamiento'])); ?></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($solicitud['observaciones_admin'])): ?>
                                <p><strong>📝 Observaciones:</strong> <?php echo $solicitud['observaciones_admin']; ?></p>
                            <?php endif; ?>
                            
                            <?php if ($solicitud['estado'] == 'aprobada' && !empty($solicitud['nueva_password'])): ?>
                                <p><strong>🔑 Nueva contraseña:</strong> <code><?php echo $solicitud['nueva_password']; ?></code></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php 
                    endif;
                endwhile; 
                
                if (!$hay_historial):
                ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #636e72;">
                        <h3>📋 No hay historial disponible</h3>
                        <p>Aún no se han procesado solicitudes</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab: Estadísticas -->
        <div id="estadisticas" class="tab-content">
            <h2>📊 Estadísticas de Solicitudes</h2>
            
            <?php
            // Obtener estadísticas
            mysqli_data_seek($result_solicitudes, 0);
            $total = 0;
            $pendientes = 0;
            $aprobadas = 0;
            $rechazadas = 0;
            $por_tipo = array();
            
            while ($solicitud = mysqli_fetch_array($result_solicitudes)) {
                $total++;
                
                switch ($solicitud['estado']) {
                    case 'pendiente':
                        $pendientes++;
                        break;
                    case 'aprobada':
                        $aprobadas++;
                        break;
                    case 'rechazada':
                        $rechazadas++;
                        break;
                }
                
                $tipo = $solicitud['tipo_usuario'];
                if (!isset($por_tipo[$tipo])) {
                    $por_tipo[$tipo] = 0;
                }
                $por_tipo[$tipo]++;
            }
            ?>
            
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total; ?></div>
                    <div class="stat-label">Total Solicitudes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $pendientes; ?></div>
                    <div class="stat-label">Pendientes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $aprobadas; ?></div>
                    <div class="stat-label">Aprobadas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $rechazadas; ?></div>
                    <div class="stat-label">Rechazadas</div>
                </div>
            </div>

            <h3 style="margin-top: 30px;">📊 Solicitudes por Tipo de Usuario</h3>
            <div class="stats-row">
                <?php foreach ($por_tipo as $tipo => $cantidad): ?>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $cantidad; ?></div>
                        <div class="stat-label"><?php echo ucfirst($tipo); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Modal para aprobar solicitud -->
    <div id="modalAprobar" class="modal">
        <div class="modal-content">
            <span class="close" onclick="cerrarModal('modalAprobar')">&times;</span>
            <h2>✅ Aprobar Solicitud</h2>
            <form id="formAprobar" action="procesar_solicitud_password.php" method="POST">
                <input type="hidden" name="accion" value="aprobar">
                <input type="hidden" name="solicitud_id" id="aprobar_solicitud_id">
                
                <div class="form-group">
                    <label>👤 Usuario:</label>
                    <input type="text" id="aprobar_usuario" readonly>
                </div>
                
                <div class="form-group">
                    <label for="nueva_password">🔑 Nueva Contraseña:</label>
                    <input type="text" name="nueva_password" id="nueva_password" required>
                    <button type="button" onclick="generarPassword()" style="margin-top: 5px;" class="btn btn-primary">🎲 Generar Automáticamente</button>
                </div>
                
                <div class="form-group">
                    <label for="observaciones_aprobar">📝 Observaciones (opcional):</label>
                    <textarea name="observaciones" id="observaciones_aprobar" placeholder="Observaciones adicionales..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-success">✅ Aprobar y Enviar Contraseña</button>
            </form>
        </div>
    </div>

    <!-- Modal para rechazar solicitud -->
    <div id="modalRechazar" class="modal">
        <div class="modal-content">
            <span class="close" onclick="cerrarModal('modalRechazar')">&times;</span>
            <h2>❌ Rechazar Solicitud</h2>
            <form id="formRechazar" action="procesar_solicitud_password.php" method="POST">
                <input type="hidden" name="accion" value="rechazar">
                <input type="hidden" name="solicitud_id" id="rechazar_solicitud_id">
                
                <div class="form-group">
                    <label>👤 Usuario:</label>
                    <input type="text" id="rechazar_usuario" readonly>
                </div>
                
                <div class="form-group">
                    <label for="observaciones_rechazar">📝 Motivo del rechazo:</label>
                    <textarea name="observaciones" id="observaciones_rechazar" required placeholder="Explica por qué se rechaza la solicitud..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-danger">❌ Rechazar Solicitud</button>
            </form>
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

        function aprobarSolicitud(id, nombre) {
            document.getElementById('aprobar_solicitud_id').value = id;
            document.getElementById('aprobar_usuario').value = nombre;
            document.getElementById('nueva_password').value = '';
            document.getElementById('observaciones_aprobar').value = '';
            document.getElementById('modalAprobar').style.display = 'block';
        }

        function rechazarSolicitud(id, nombre) {
            document.getElementById('rechazar_solicitud_id').value = id;
            document.getElementById('rechazar_usuario').value = nombre;
            document.getElementById('observaciones_rechazar').value = '';
            document.getElementById('modalRechazar').style.display = 'block';
        }

        function cerrarModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function generarPassword() {
            const chars = 'ABCDEFGHJKMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
            let password = '';
            for (let i = 0; i < 8; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('nueva_password').value = password;
        }

        // Cerrar modal al hacer clic fuera de él
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>