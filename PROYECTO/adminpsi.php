<?php
    session_start();
    if(!isset($_SESSION["nombre"])){ 
        header("Location: loginpsi.php"); 
        exit(); 
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>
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
    </style>
</head>
<body>
    
    <a href="logoutpsi.php" class="logout-btn">Cerrar sesión</a>
    <img src="organizacion.JPEG" alt="logo" class="bg-logo">

    <h1>
        BIENVENIDO
        <span><?php echo $_SESSION["nombre"]." ".$_SESSION["apellidos"]; ?></span>
    </h1>

    <div class="content">
        
        <table>
            <tr>
                <th>Gestión  de  herramientas</th>
            </tr>
            <tr>
                <td><a href="horario/admin/horario.php">Ver horario</a></td>
            </tr>
            <tr>
                <td><a href="certificados.php">  Solicitar Certificados de incapacidad</a>  </td>
    </tr>
            
            <tr>
                <td><a href="noticias_subir.php">ver y subir noticias  institucionales</a></td>
            </tr>
            <tr><td><a href="noticias.php">ver noticias</a></td></tr>
            <tr>
                <td><a href="citas.php">Solicitar, agendar y formalizar citas </a></td>
            </tr>
           
        </table>

       
        
    </div>
</body>
</html>
