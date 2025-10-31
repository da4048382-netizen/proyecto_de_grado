<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recuperar Contraseña - Sistema Educativo</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", sans-serif;
    }

    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #fff9c4, #fff176, #fffde7);
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 40px 20px;
    }

    .container {
        background: #ffffffdd;
        border: 2px solid #000;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.25);
        width: 100%;
        max-width: 850px;
        padding: 30px 40px;
    }

    h1 {
        text-align: center;
        font-size: 2em;
        margin-bottom: 10px;
        color: #1e88e5;
    }

    p.subtitulo {
        text-align: center;
        font-size: 1.1em;
        margin-bottom: 25px;
        color: #444;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fffde7cc;
        border: 2px solid #000;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 25px;
    }

    th {
        background: #1e88e5;
        color: #fff;
        font-size: 1.1em;
        padding: 14px;
        text-align: left;
    }

    td {
        padding: 12px 14px;
        border-bottom: 1px solid #ccc;
        vertical-align: middle;
    }

    label {
        font-weight: bold;
        color: #000;
    }

    input, select {
        width: 100%;
        padding: 10px;
        font-size: 1em;
        border: 1px solid #aaa;
        border-radius: 8px;
        background: #fff;
        transition: border-color 0.3s;
    }

    input:focus, select:focus {
        border-color: #1e88e5;
        outline: none;
    }

    .info-box {
        background: #fffde7;
        border: 1px solid #000;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 25px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    }

    .info-box h3 {
        color: #1e88e5;
        margin-bottom: 10px;
        text-align: center;
    }

    .btn {
        display: block;
        width: 100%;
        background: #1e88e5;
        color: white;
        font-weight: bold;
        font-size: 1.1em;
        padding: 12px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: background 0.3s;
        margin-top: 10px;
    }

    .btn:hover {
        background: #1565c0;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #000;
        font-weight: bold;
        text-decoration: none;
    }

    .back-link:hover {
        color: #1e88e5;
        text-decoration: underline;
    }

    .user-type-info {
        display: none;
        background: #e3f2fd;
        border: 1px solid #90caf9;
        padding: 10px;
        border-radius: 8px;
        font-size: 0.95em;
        margin-top: 8px;
    }

    .alert {
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: center;
    }

    .alert-success {
        background: #c8e6c9;
        border: 1px solid #2e7d32;
        color: #1b5e20;
    }

    .alert-error {
        background: #ffcdd2;
        border: 1px solid #c62828;
        color: #b71c1c;
    }

</style>
</head>
<body>
    <div class="container">
        <h1>🔐 Recuperar Contraseña</h1>
        <p class="subtitulo">Solicita el restablecimiento de tu contraseña</p>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                ✅ Tu solicitud fue enviada correctamente. La secretaría verificará tu identidad y te contactará.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                ❌ <?= htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <h3>📋 Proceso de Recuperación</h3>
            <p>• Selecciona tu tipo de usuario y completa tus datos.</p>
            <p>• La secretaría validará tu solicitud.</p>
            <p>• Recibirás la nueva contraseña en tu correo institucional.</p>
        </div>

        <form action="procesar_olvide_password.php" method="POST" id="recoveryForm">
            <table>
                <tr>
                    <th colspan="2">Datos del Usuario</th>
                </tr>
                <tr>
                    <td><label for="tipo_usuario">👤 Tipo de Usuario:</label></td>
                    <td>
                        <select name="tipo_usuario" id="tipo_usuario" required onchange="showUserInfo()">
                            <option value="">Seleccionar...</option>
                            <option value="estudiante">🎓 Estudiante</option>
                            <option value="acudiente">👨‍👩‍👧‍👦 Acudiente</option>
                            <option value="maestro">👨‍🏫 Maestro/Profesor</option>
                            <option value="coordinadora">👩‍💼 Coordinadora</option>
                            <option value="psicologo">🧠 Psicólogo</option>
                            <option value="rector">🏛️ Rector</option>
                        </select>
                        <div id="estudiante-info" class="user-type-info">
                            <strong>Estudiante:</strong> Ingresa tu documento y correo institucional.
                        </div>
                        <div id="acudiente-info" class="user-type-info">
                            <strong>Acudiente:</strong> Ingresa tu cédula y correo registrado.
                        </div>
                        <div id="maestro-info" class="user-type-info">
                            <strong>Maestro:</strong> Ingresa tu cédula y correo institucional.
                        </div>
                        <div id="coordinadora-info" class="user-type-info">
                            <strong>Coordinadora:</strong> Ingresa tu cédula y correo institucional.
                        </div>
                        <div id="psicologo-info" class="user-type-info">
                            <strong>Psicólogo:</strong> Ingresa tu cédula y correo institucional.
                        </div>
                        <div id="rector-info" class="user-type-info">
                            <strong>Rector:</strong> Ingresa tu cédula y correo institucional.
                        </div>
                    </td>
                </tr>

                <tr>
                    <td><label for="documento">📄 Documento/Cédula:</label></td>
                    <td><input type="text" name="documento" id="documento" required placeholder="Número de documento"></td>
                </tr>

                <tr>
                    <td><label for="correo">📧 Correo Electrónico:</label></td>
                    <td><input type="email" name="correo" id="correo" required placeholder="correo@ejemplo.com"></td>
                </tr>

                <tr>
                    <td><label for="motivo">📝 Motivo (opcional):</label></td>
                    <td><input type="text" name="motivo" id="motivo" placeholder="Ej: Olvidé mi contraseña, cuenta bloqueada..."></td>
                </tr>
            </table>

            <button type="submit" class="btn">📤 Enviar Solicitud</button>
        </form>

        <a href="login.php" class="back-link">← Volver al Login</a>
    </div>

<script>
function showUserInfo() {
    document.querySelectorAll('.user-type-info').forEach(b => b.style.display = 'none');
    const tipo = document.getElementById('tipo_usuario').value;
    if (tipo) {
        const box = document.getElementById(tipo + '-info');
        if (box) box.style.display = 'block';
    }
}

document.getElementById('recoveryForm').addEventListener('submit', e => {
    const tipo = document.getElementById('tipo_usuario').value;
    const doc = document.getElementById('documento').value.trim();
    const correo = document.getElementById('correo').value.trim();
    if (!tipo || !doc || !correo) {
        e.preventDefault();
        alert("Por favor completa todos los campos obligatorios.");
        return;
    }
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regex.test(correo)) {
        e.preventDefault();
        alert("Ingresa un correo válido.");
    }
});
document.getElementById('documento').addEventListener('input', e => {
    e.target.value = e.target.value.replace(/[^0-9]/g, '');
});
</script>
</body>
</html>

