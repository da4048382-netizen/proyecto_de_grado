<?php
session_start();


if (!isset($_SESSION['cedula']) || $_SESSION['tipo_usuario'] !== 'maestro') {
    header("Location: loginmaes.php");
    exit();
}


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


$stmt = $conn->prepare("SELECT ID as id, nombre, apellidos FROM maestros WHERE cedula = ?");
$stmt->execute([$_SESSION['cedula']]);
$maestro = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$maestro) {
    header("Location: loginmaes.php");
    exit();
}


$stmt = $conn->query("SELECT ID as id, nombre, apellidos, documento FROM estudiantes ORDER BY nombre, apellidos");
$estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);

function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión Académica - Maestro</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #fffde7; margin: 0; padding: 0; }
        header { display:flex; align-items:center; justify-content:space-between; padding:16px 24px; background:#ffecb3; border-bottom: 1px solid #f0e68c; }
        header h1 { margin:0; font-size:20px; }
        .actions a { margin-left: 12px; text-decoration:none; padding:8px 12px; border-radius:8px; }
        .btn { background:#1e88e5; color:#fff; }
        .btn-outline { background:#fff; border:1px solid #1e88e5; color:#1e88e5; }
        .container { max-width: 1100px; margin: 24px auto; background:#fff; border:1px solid #eee; border-radius:12px; padding:20px; box-shadow:0 6px 16px rgba(0,0,0,0.08); }
        .msg { padding:12px 16px; border-radius:8px; margin-bottom: 16px; }
        .msg.success { background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; }
        .msg.error { background:#ffebee; color:#c62828; border:1px solid #ffcdd2; }
        .tabs { display:flex; gap:8px; flex-wrap:wrap; margin-bottom: 12px; }
        .tab-button { padding:10px 14px; border-radius:8px; border:1px solid #ddd; background:#fafafa; cursor:pointer; }
        .tab-button.active { background:#1e88e5; color:#fff; border-color:#1e88e5; }
        .tab { display:none; }
        .tab.active { display:block; }
        form { display:grid; grid-template-columns: 1fr 1fr; gap: 12px 16px; margin-top: 10px; }
        form .full { grid-column: 1 / -1; }
        label { font-weight: 600; margin-bottom:4px; display:block; }
        input[type="text"], input[type="date"], input[type="time"], select, textarea, input[type="number"] { width:100%; padding:8px 10px; border-radius:8px; border:1px solid #ccc; }
        textarea { min-height: 90px; }
        .form-actions { grid-column: 1 / -1; display:flex; gap: 10px; justify-content:flex-end; margin-top: 6px; }
        .submit { background:#43a047; color:#fff; padding:10px 16px; border:none; border-radius:8px; cursor:pointer; }
        .reset { background:#f5f5f5; color:#333; padding:10px 16px; border:1px solid #ddd; border-radius:8px; cursor:pointer; }
        .meta { font-size:13px; color:#555; margin-top:4px; }
    </style>
    <script>
        function setActiveTab(id){
            document.querySelectorAll('.tab-button').forEach(b=>b.classList.remove('active'));
            document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
            document.querySelector('[data-tab="'+id+'"]').classList.add('active');
            document.getElementById(id).classList.add('active');
        }
        document.addEventListener('DOMContentLoaded', ()=>{
            setActiveTab('consolidados');
            const today = new Date().toISOString().split('T')[0];
            document.querySelectorAll('input[type="date"]').forEach(el=>{ if(!el.value) el.value = today; });
        });
    </script>
    </head>
<body>
    <header>
        <h1>Gestión Académica - Maestro: <?php echo h($maestro['nombre'].' '.$maestro['apellidos']); ?></h1>
        <div class="actions">
            <a class="btn-outline" href="adminmaes.php">Volver al panel</a>
            <a class="btn" href="logoutmaes.php">Cerrar sesión</a>
        </div>
    </header>
    <div class="container">
        <?php if (isset($_GET['success'])): ?>
            <div class="msg success">✅ <?php echo h($_GET['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="msg error">⚠️ <?php echo h($_GET['error']); ?></div>
        <?php endif; ?>

        <div class="tabs">
            <button type="button" class="tab-button active" data-tab="consolidados" onclick="setActiveTab('consolidados')">Consolidados</button>
            <button type="button" class="tab-button" data-tab="recomendaciones" onclick="setActiveTab('recomendaciones')">Recomendaciones</button>
            <button type="button" class="tab-button" data-tab="anotaciones" onclick="setActiveTab('anotaciones')">Anotaciones</button>
            <button type="button" class="tab-button" data-tab="tardanzas" onclick="setActiveTab('tardanzas')">Llegadas Tarde</button>
            <button type="button" class="tab-button" data-tab="labor" onclick="setActiveTab('labor')">Labor Social</button>
        </div>

        <!-- Consolidados -->
        <section id="consolidados" class="tab active">
            <form action="procesar_consolidado.php" method="POST">
                <div class="full">
                    <label>Estudiante</label>
                    <select name="estudiante_id" required>
                        <option value="">Seleccione…</option>
                        <?php foreach ($estudiantes as $e): ?>
                            <option value="<?php echo (int)$e['id']; ?>">
                                <?php echo h($e['apellidos'].' '.$e['nombre'].' ('.$e['documento'].')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Período</label>
                    <input type="text" name="periodo" placeholder="Ej: 2025-P1" required>
                </div>
                <div>
                    <label>Materia</label>
                    <input type="text" name="materia" required>
                </div>
                <div>
                    <label>Nota período 1</label>
                    <input type="number" name="nota_periodo1" step="0.01" min="0" max="5">
                </div>
                <div>
                    <label>Nota período 2</label>
                    <input type="number" name="nota_periodo2" step="0.01" min="0" max="5">
                </div>
                <div>
                    <label>Nota período 3</label>
                    <input type="number" name="nota_periodo3" step="0.01" min="0" max="5">
                </div>
                <div class="full">
                    <label>Observaciones</label>
                    <textarea name="observaciones" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="reset" class="reset">Limpiar</button>
                    <button type="submit" class="submit">Guardar consolidado</button>
                </div>
            </form>
        </section>

        <!-- Recomendaciones -->
        <section id="recomendaciones" class="tab">
            <form action="procesar_recomendacion.php" method="POST">
                <div class="full">
                    <label>Estudiante</label>
                    <select name="estudiante_id" required>
                        <option value="">Seleccione…</option>
                        <?php foreach ($estudiantes as $e): ?>
                            <option value="<?php echo (int)$e['id']; ?>">
                                <?php echo h($e['apellidos'].' '.$e['nombre'].' ('.$e['documento'].')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Tipo de recomendación</label>
                    <select name="tipo_recomendacion" required>
                        <option value="">Seleccione…</option>
                        <option value="academica">Académica</option>
                        <option value="convivencia">Convivencia</option>
                        <option value="personal">Personal</option>
                    </select>
                </div>
                <div>
                    <label>Prioridad</label>
                    <select name="prioridad" required>
                        <option value="baja">Baja</option>
                        <option value="media" selected>Media</option>
                        <option value="alta">Alta</option>
                    </select>
                </div>
                <div class="full">
                    <label>Título</label>
                    <input type="text" name="titulo" required>
                </div>
                <div class="full">
                    <label>Descripción</label>
                    <textarea name="descripcion" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="reset" class="reset">Limpiar</button>
                    <button type="submit" class="submit">Guardar recomendación</button>
                </div>
            </form>
        </section>

        <!-- Anotaciones -->
        <section id="anotaciones" class="tab">
            <form action="procesar_anotacion.php" method="POST">
                <div class="full">
                    <label>Estudiante</label>
                    <select name="estudiante_id" required>
                        <option value="">Seleccione…</option>
                        <?php foreach ($estudiantes as $e): ?>
                            <option value="<?php echo (int)$e['id']; ?>">
                                <?php echo h($e['apellidos'].' '.$e['nombre'].' ('.$e['documento'].')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Tipo de anotación</label>
                    <select name="tipo_anotacion" required>
                        <option value="positiva">Positiva</option>
                        <option value="negativa">Negativa</option>
                    </select>
                </div>
                <div>
                    <label>Categoría</label>
                    <input type="text" name="categoria" placeholder="Ej: disciplina, respeto, rendimiento" required>
                </div>
                <div class="full">
                    <label>Título</label>
                    <input type="text" name="titulo" required>
                </div>
                <div class="full">
                    <label>Descripción</label>
                    <textarea name="descripcion" required></textarea>
                </div>
                <div>
                    <label>Fecha del incidente</label>
                    <input type="date" name="fecha_incidente" required>
                </div>
                <div>
                    <label>Gravedad</label>
                    <select name="gravedad" required>
                        <option value="leve">Leve</option>
                        <option value="moderada">Moderada</option>
                        <option value="grave">Grave</option>
                    </select>
                </div>
                <div class="full">
                    <label>Acciones tomadas</label>
                    <textarea name="acciones_tomadas"></textarea>
                </div>
                <div class="full">
                    <label><input type="checkbox" name="requiere_seguimiento" value="1"> Requiere seguimiento</label>
                </div>
                <div class="form-actions">
                    <button type="reset" class="reset">Limpiar</button>
                    <button type="submit" class="submit">Guardar anotación</button>
                </div>
            </form>
        </section>

        <!-- Llegadas tarde -->
        <section id="tardanzas" class="tab">
            <form action="procesar_llegada_tarde.php" method="POST">
                <div class="full">
                    <label>Estudiante</label>
                    <select name="estudiante_id" required>
                        <option value="">Seleccione…</option>
                        <?php foreach ($estudiantes as $e): ?>
                            <option value="<?php echo (int)$e['id']; ?>">
                                <?php echo h($e['apellidos'].' '.$e['nombre'].' ('.$e['documento'].')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Fecha de llegada tarde</label>
                    <input type="date" name="fecha_llegada_tarde" required>
                </div>
                <div>
                    <label>Hora de llegada</label>
                    <input type="time" name="hora_llegada" required>
                </div>
                <div>
                    <label>Hora inicio de clase</label>
                    <input type="time" name="hora_inicio_clase" required>
                </div>
                <div>
                    <label>Materia</label>
                    <input type="text" name="materia" required>
                </div>
                <div class="full">
                    <label>Motivo reportado</label>
                    <input type="text" name="motivo_reportado" required>
                </div>
                <div>
                    <label>Justificación aceptada</label>
                    <select name="justificacion_aceptada" required>
                        <option value="0">No</option>
                        <option value="1">Sí</option>
                    </select>
                </div>
                <div class="full">
                    <label>Observaciones</label>
                    <textarea name="observaciones"></textarea>
                </div>
                <div class="form-actions">
                    <button type="reset" class="reset">Limpiar</button>
                    <button type="submit" class="submit">Registrar llegada tarde</button>
                </div>
            </form>
        </section>

        <!-- Labor Social -->
        <section id="labor" class="tab">
            <form action="procesar_labor_social.php" method="POST">
                <div class="full">
                    <label>Estudiante</label>
                    <select name="estudiante_id" required>
                        <option value="">Seleccione…</option>
                        <?php foreach ($estudiantes as $e): ?>
                            <option value="<?php echo (int)$e['id']; ?>">
                                <?php echo h($e['apellidos'].' '.$e['nombre'].' ('.$e['documento'].')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Actividad</label>
                    <input type="text" name="actividad" required>
                </div>
                <div>
                    <label>Lugar de la actividad</label>
                    <input type="text" name="lugar_actividad" required>
                </div>
                <div>
                    <label>Fecha de la actividad</label>
                    <input type="date" name="fecha_actividad" required>
                </div>
                <div>
                    <label>Hora inicio</label>
                    <input type="time" name="hora_inicio" required>
                </div>
                <div>
                    <label>Hora fin</label>
                    <input type="time" name="hora_fin" required>
                </div>
                <div class="full">
                    <label>Descripción de la actividad</label>
                    <textarea name="descripcion_actividad" required></textarea>
                </div>
                <div class="full">
                    <label>Observaciones del maestro</label>
                    <textarea name="observaciones_maestro"></textarea>
                </div>
                <div class="form-actions">
                    <button type="reset" class="reset">Limpiar</button>
                    <button type="submit" class="submit">Guardar labor social</button>
                </div>
            </form>
        </section>

    </div>
</body>
</html>