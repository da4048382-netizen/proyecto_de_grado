<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #fff9c4, #fff176, #fffde7);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 60px 20px 40px;
            position: relative;
        }

        .bg-logo {
            position: absolute;
            top: 30px;
            right: 30px;
            width: 120px;
            opacity: 0.95;
            z-index: 2;
        }

        .logout-btn {
            position: absolute;
            top: 20px;
            right: 170px; 
            padding: 10px 20px;
            background: #e53935;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            box-shadow: 0 5px 10px rgba(0,0,0,0.2);
        }

        .logout-btn:hover {
            background: #c62828;
        }

        h1 {
            text-align: center;
            font-size: 2.2em;
            color: #000;
            margin-bottom: 30px;
            padding: 15px 25px;
            border: 2px solid #000;
            border-radius: 12px;
            background: #fffde7cc;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            max-width: 700px;
        }

        h1 span {
            color: #1e88e5; 
        }

        
        .content {
            display: flex;
            gap: 40px;
            margin-top: 20px;
            width: 90%;
            justify-content: center;
        }

        table {
            width: 400px;
            border-collapse: collapse;
            background: #ffffffcc;
            border: 2px solid #000;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #1e88e5;
            color: #fff;
            padding: 15px;
            font-size: 1.2em;
            letter-spacing: 1px;
            text-align: center;
        }

        td {
            padding: 15px;
            text-align: center;
            border: 1px solid #000;
        }

        td a {
            text-decoration: none;
            color: #000;
            font-weight: bold;
            transition: 0.3s;
        }

        td a:hover {
            color: #1e88e5;
            text-decoration: underline;
        }

        
        .pendientes {
            width: 300px;
            background: #ffffffcc;
            border: 2px solid #000;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .pendientes h2 {
            text-align: center;
            margin-bottom: 15px;
            font-size: 1.5em;
            color: #1e88e5;
        }

        .pendientes ul {
            list-style: none;
        }

        .pendientes li {
            padding: 10px;
            margin-bottom: 8px;
            background: #f1f8e9;
            border-left: 5px solid #1e88e5;
            border-radius: 8px;
            font-weight: 500;
        }

        .pendientes li.done {
            background: #e0e0e0;
            text-decoration: line-through;
            color: #616161;
        }
    

<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/roles.php';

$yo = obtenerRolYDocumento($conexion);
$miRol = $yo['rol'];
$miDoc = $yo['documento'];
$miNombre = $_SESSION['nombre'] ?? '';
$miApellidos = $_SESSION['apellidos'] ?? '';

$mensaje = '';

// Crear nueva cita
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    if ($miRol === 'personal') {
        $mensaje = 'El rol de secretaría/personal no puede solicitar citas.';
    } else {
        $destRol = trim($_POST['destinatario_rol'] ?? '');
        $destDoc = trim($_POST['destinatario_documento'] ?? '');
        $motivo = trim($_POST['motivo'] ?? '');
        $fechaProg = trim($_POST['fecha_programada'] ?? '');

        if ($destRol === '' || $destDoc === '' || $motivo === '') {
            $mensaje = 'Por favor complete todos los campos requeridos.';
        } else {
            $stmt = $conexion->prepare('INSERT INTO citas (solicitante_documento, solicitante_nombre, solicitante_apellidos, solicitante_rol, destinatario_documento, destinatario_rol, motivo, estado, fecha_programada) VALUES (?,?,?,?,?,?,?,?,?)');
            $estado = 'pendiente';
            $stmt->bind_param('sssssssss', $miDoc, $miNombre, $miApellidos, $miRol, $destDoc, $destRol, $motivo, $estado, $fechaProg);
            if ($stmt->execute()) {
                $mensaje = 'Cita enviada correctamente.';
            } else {
                $mensaje = 'Error al guardar la cita: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Consultas de citas
$misSolicitudes = [];
$paraMi = [];
if ($miDoc !== '') {
    $q1 = $conexion->prepare('SELECT * FROM citas WHERE solicitante_documento=? ORDER BY fecha_solicitud DESC');
    $q1->bind_param('s', $miDoc);
    $q1->execute();
    $misSolicitudes = $q1->get_result()->fetch_all(MYSQLI_ASSOC);
    $q1->close();

    $q2 = $conexion->prepare('SELECT * FROM citas WHERE destinatario_documento=? ORDER BY fecha_solicitud DESC');
    $q2->bind_param('s', $miDoc);
    $q2->execute();
    $paraMi = $q2->get_result()->fetch_all(MYSQLI_ASSOC);
    $q2->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Citas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color:#222; }
        .wrap { max-width: 1000px; margin:auto; }
        h1 { text-align:center; }
        .msg { margin: 12px 0; color: #055; }
        .grid { display:grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { border:1px solid #ddd; padding:16px; border-radius:6px; }
        label { display:block; margin:8px 0 4px; }
        input[type=text], input[type=datetime-local], textarea, select { width:100%; padding:8px; }
        button { margin-top:10px; padding:8px 12px; }
        .estado { font-weight:bold; }
        .acciones small { display:block; margin-top:6px; color:#666; }
        .fila { border-top:1px dashed #ccc; padding-top:8px; margin-top:8px; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Gestión de Citas</h1>
    <div class="msg"><?= htmlspecialchars($mensaje) ?></div>

    <?php if ($miRol !== 'personal'): ?>
        <div class="card">
            <h2>Solicitar nueva cita</h2>
            <form method="post">
                <input type="hidden" name="accion" value="crear">
                <label>¿Con quién desea la cita?</label>
                <select name="destinatario_rol" required>
                    <option value="">Seleccione un rol</option>
                    <option value="maestro">Maestro</option>
                    <option value="estudiante">Estudiante</option>
                    <option value="rector">Rector</option>
                    <option value="coordinadora">Coordinadora/Secretaría</option>
                    <option value="psicologo">Psicólogo</option>
                    <option value="acudiente">Acudiente</option>
                </select>
                <label>Documento del destinatario</label>
                <input type="text" name="destinatario_documento" placeholder="Número de documento" required>
                <label>Motivo</label>
                <textarea name="motivo" rows="3" placeholder="Describa el motivo" required></textarea>
                <label>Proponer fecha y hora (opcional)</label>
                <input type="datetime-local" name="fecha_programada">
                <button type="submit">Enviar solicitud</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="grid">
        <div class="card">
            <h2>Mis solicitudes</h2>
            <?php if (!$misSolicitudes): ?>
                <div>No ha enviado solicitudes.</div>
            <?php else: foreach ($misSolicitudes as $c): ?>
                <div class="fila">
                    <div><strong>Para:</strong> <?= htmlspecialchars($c['destinatario_rol']) ?> (<?= htmlspecialchars($c['destinatario_documento']) ?>)</div>
                    <div><strong>Motivo:</strong> <?= htmlspecialchars($c['motivo']) ?></div>
                    <div><strong>Estado:</strong> <span class="estado"><?= htmlspecialchars($c['estado']) ?></span></div>
                    <?php if (!empty($c['fecha_programada'])): ?>
                        <div><strong>Fecha programada:</strong> <?= htmlspecialchars($c['fecha_programada']) ?></div>
                    <?php endif; ?>
                    <div><small>Enviada: <?= htmlspecialchars($c['fecha_solicitud']) ?></small></div>
                </div>
            <?php endforeach; endif; ?>
        </div>

        <div class="card">
            <h2>Solicitudes para mí</h2>
            <?php if (!$paraMi): ?>
                <div>No tiene solicitudes.</div>
            <?php else: foreach ($paraMi as $c): ?>
                <div class="fila">
                    <div><strong>De:</strong> <?= htmlspecialchars($c['solicitante_rol']) ?> (<?= htmlspecialchars($c['solicitante_documento']) ?>)</div>
                    <div><strong>Motivo:</strong> <?= htmlspecialchars($c['motivo']) ?></div>
                    <div><strong>Estado:</strong> <span class="estado"><?= htmlspecialchars($c['estado']) ?></span></div>
                    <?php if (!empty($c['fecha_programada'])): ?>
                        <div><strong>Fecha propuesta:</strong> <?= htmlspecialchars($c['fecha_programada']) ?></div>
                    <?php endif; ?>
                    <div><small>Recibida: <?= htmlspecialchars($c['fecha_solicitud']) ?></small></div>
                    <?php if (in_array($c['estado'], ['pendiente','reprogramada'], true)): ?>
                        <div class="acciones">
                            <form method="post" action="citas_acciones.php" style="display:inline-block">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="accion" value="aprobar">
                                <button type="submit">Aprobar</button>
                            </form>
                            <form method="post" action="citas_acciones.php" style="display:inline-block">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="accion" value="rechazar">
                                <button type="submit">Rechazar</button>
                            </form>
                            <form method="post" action="citas_acciones.php" style="display:inline-block">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="accion" value="reprogramar">
                                <input type="datetime-local" name="fecha_programada" required>
                                <button type="submit">Reprogramar</button>
                            </form>
                            <small>Las respuestas se reflejan en el estado y fecha programada.</small>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>
</body>
</html>