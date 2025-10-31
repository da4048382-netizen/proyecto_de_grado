<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingreso a la Plataforma</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #fff9c4, #fff176, #fffde7); 
            padding: 40px 20px;
            position: relative;
        }

        .bg-logo {
            position: absolute;
            top: 25px;
            right: 25px;
            width: 100px;
            opacity: 1;
            z-index: 2;
        }

        h1 {
            text-align: center;
            font-size: 2.4em;
            margin-bottom: 40px;
            color: #000;
            padding: 15px 25px;
            border: 2px solid #000;
            border-radius: 12px;
            background: #ffffffcc;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Contenedor de las tarjetas */
        .roles-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            width: 90%;
            max-width: 1000px;
        }

        /* Tarjeta individual */
        .role-card {
            background: #ffffffcc;
            border: 2px solid #000;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            transition: transform 0.3s, background 0.3s;
        }

        .role-card:hover {
            transform: translateY(-5px);
            background: #f1f8e9;
        }

        .role-card h2 {
            font-size: 1.3em;
            margin-bottom: 15px;
            color: #1e88e5;
        }

        .role-card a {
            display: inline-block;
            padding: 10px 20px;
            background: #1e88e5;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: 2px solid #000;
            font-weight: bold;
            transition: 0.3s;
        }

        .role-card a:hover {
            background: #1565c0;
        }
    </style>
</head>
<body>
    
    <img src="organizacion.JPEG" alt="logo" class="bg-logo">

    <h1>Selecciona tu forma de ingreso</h1>

    <div class="roles-container">
        <div class="role-card">
            <h2>Ingresar como Administrador</h2>
            <a href="login.php">Ingresar</a>
        </div>
        <div class="role-card">
            <h2>Ingresar como Estudiante</h2>
            <a href="loginest.php">Ingresar</a>
        </div>
        <div class="role-card">
            <h2>Ingresar como Maestro</h2>
            <a href="loginmaes.php">Ingresar</a>
        </div>
        <div class="role-card">
            <h2>Ingresar como Acudiente</h2>
            <a href="loginacudiente.php">Ingresar</a>
        </div>
        <div class="role-card">
            <h2>Ingresar como Rector(a)</h2>
            <a href="loginrector.php">Ingresar</a>
        </div>
        <div class="role-card">
            <h2>Ingresar como Coordinador(a)</h2>
            <a href="logincoo.php">Ingresar</a>
        </div>
        <div class="role-card">
            <h2>Ingresar como Personal</h2>
            <a href="loginper.php">Ingresar</a>
        </div>
        <div class="role-card">
            <h2>Ingresar como Psicólogo(a)</h2>
            <a href="loginpsi.php">Ingresar</a>
        </div>
    </div>
</body>
</html>
