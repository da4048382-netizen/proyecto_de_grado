<?php
session_start();
include("conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Olvidé mi contraseña</title>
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
            padding: 40px 20px;
            position: relative;
        }

        
        .logout-btn {
            position: absolute;
            top: 25px;
            right: 40px;
            background: #e53935;
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #c62828;
        }

        
        .bg-logo {
            position: absolute;
            top: 25px;
            left: 40px;
            width: 100px;
            opacity: 0.95;
        }

        
        .welcome-table {
            width: 100%;
            max-width: 700px;
            margin-top: 100px;
            border-collapse: collapse;
            background: #fffde7cc;
            border: 2px solid #000;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .welcome-table th {
            padding: 25px;
            font-size: 2em;
            text-align: center;
            color: #000;
            background: #fffde7cc;
        }

        .welcome-table th span {
            color: #1e88e5;
        }

        
        .main-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 30px;
            width: 100%;
            max-width: 1100px;
            margin-top: 40px;
        }

        
        table {
            width: 60%;
            border-collapse: collapse;
            background: #ffffffcc;
            border: 2px solid #000;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        th {
            background: #1e88e5;
            color: #fff;
            padding: 15px;
            font-size: 1.2em;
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

        
        .pending-list {
            width: 40%;
            background: #ffffffcc;
            border: 2px solid #000;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .pending-list h2 {
            text-align: center;
            font-size: 1.6em;
            margin-bottom: 15px;
            color: #000;
        }

        .pending-item {
            background: #fffde7;
            border: 1px solid #ccc;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        .pending-item strong {
            display: block;
            color: #1e88e5;
            margin-bottom: 6px;
        }

        .pending-item p {
            margin: 0;
            font-size: 0.95em;
            color: #333;
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Olvidé mi contraseña</h1>

        <?php if (isset($_GET['ok'])): ?>
            <div class="alert alert-success">✅ Tu solicitud fue enviada a Secretaría. Recibirás el cambio en tu correo oficial.</div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="alert alert-error">❌ Error: <?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <form action="guardar_solicitud_password.php" method="POST">
            <div class="form-group">
                <label>Tipo de usuario</label>
                <select name="usuario_tipo" required>
                    <option value="">Seleccionar...</option>
                    <option value="estudiante">Estudiante</option>
                    <option value="maestro">Maestro</option>
                    <option value="acudiente">Acudiente</option>
                    <option value="coordinadora">Coordinadora</option>
                    <option value="rector">Rector</option>
                    <option value="psicologo">Psicólogo</option>
                    <option value="personal">Personal</option>
                </select>
            </div>

            <div class="form-group">
                <label>Cédula o Documento</label>
                <input type="text" name="identificacion" required placeholder="Ingresa tu cédula o documento">
            </div>

            <div class="form-group">
                <label>Motivo de la solicitud</label>
                <textarea name="motivo_solicitud" required placeholder="Explica por qué necesitas recuperar tu contraseña"></textarea>
            </div>

            <button type="submit" class="btn">Enviar solicitud</button>
        </form>

        <a href="index.php" class="back">← Volver</a>
    </div>
</body>
</html>