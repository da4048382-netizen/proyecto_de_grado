<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #fff9c4, #fff176, #fffde7); 
            
            position: relative;
            overflow: hidden;
            border: 10px solid #000; 
        }

        
        .bg-logo {
            position: absolute;
            top: 30px;
            right: 30px;
            width: 100px;
            opacity: 1;
            z-index: 2;
        }

        
        .login-box {
            position: relative;
            width: 400px;
            padding: 40px;
            background: #ffffffcc; 
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            z-index: 3;
            border: 2px solid #000000; 
            backdrop-filter: blur(6px); 
        }

        h2 {
            color: #000000;
            text-align: center;
            margin-bottom: 35px;
            font-size: 2.2em;
            letter-spacing: 1px;
        }

        .form-group {
            position: relative;
            margin: 30px 0;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            background: #f9f9f9;
            border: 2px solid #000;
            color: #000;
            font-size: 1em;
            outline: none;
            border-radius: 6px;
        }

        .form-group label {
            position: absolute;
            left: 15px;
            top: -10px;
            background: #ffffff;
            padding: 0 5px;
            font-size: 0.85em;
            color: #333;
        }

        .input-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #000;
            cursor: help;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #1e88e5;
            color: #ffffff;
            border: 2px solid #000;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1em;
            margin-top: 25px;
            transition: 0.3s;
        }

        button:hover {
            background: #1565c0;
        }

        .links {
            margin-top: 25px;
            text-align: center;
        }

        .links a {
            color: #000;
            text-decoration: none;
            font-size: 0.95em;
            margin: 0 15px;
            transition: 0.3s;
        }

        .links a:hover {
            color: #1e88e5;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <img src="organizacion.JPEG" alt="logo" class="bg-logo">

    <div class="login-box">
    <h2>INICIO</h2>
    
    
    <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
        <p style="color: red; text-align:center; margin-bottom: 15px;">
            ⚠️ Usuario o contraseña incorrectos
        </p>
    <?php endif; ?>
    
    <form action="logearacudiente.php" method="POST">
        <div class="form-group">
            <input type="text" name="cedula" required>
            <label>Usuario</label>
        </div>
        
        <div class="form-group">
            <input type="password" name="contrasena" required>
            <label>Contraseña</label>
            <span class="input-icon">I</span>
        </div>
        
        <button type="submit">INGRESAR</button>
    </form>
    
    <div class="links">
        <a href="olvide_password.php">¿Olvidaste tu contraseña?</a>
    </div>
</div>
    </body>
    </html>