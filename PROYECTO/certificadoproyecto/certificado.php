<?php
    include("conexion.php");
if ((isset($_GET['documento']) && isset($_GET['nombre']) && isset($_GET['apellidos']) && isset($_GET['certificado']))) {
    
    $nombre = $_GET['nombre'];
    $apellido = $_GET['apellidos'];
    $documento = $_GET['documento'];
    $certificado = $_GET['certificado'];
} else {
    die("No se encontró el certificado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Certificados</title>
    <img src="escudo.jpg" alt="logo" class="bg-logo">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #000000ff, #294ef5ff);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: white;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        h1 {
            color: #0ca3a8;
            margin-bottom: 25px;
        }

        .info {
            background-color: #adadadff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-size: 18px;
            text-align: left;
        }

        .info p {
            margin: 10px 0;
        }

        .buttons-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .buttons-container a button {
            padding: 15px 25px;
            font-size: 16px;
            background-color: #0eb5bb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .buttons-container a button:hover {
            background-color: #0a9498;
        }

        @media (min-width: 480px) {
            .buttons-container {
                flex-direction: row;
                justify-content: center;
            }
        } 
        .bg-logo {
            position: absolute;
            top: 50px;
            right: 50px;
            width: 120px;
            opacity: 0.9;
            filter: brightness(1.4) contrast(1.2);
            z-index: 2;
        }

    </style>
</head>
<body>

<div class="container">
    <h1>Gestión de Certificados</h1>

    <div class="info">
       <p><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre . ' ' . $apellido, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Documento:</strong> <?php echo htmlspecialchars($documento, ENT_QUOTES, 'UTF-8'); ?></p>
    </div>

    <div class="buttons-container">
        <a href="certiestu.php?certificado=<?php echo urlencode($certificado); ?>&nombre=<?php echo urlencode($nombre); ?>&apellidos=<?php echo urlencode($apellido); ?>&documento=<?php echo urlencode($documento); ?>" target="_blank">
            <button>Ver Certificado de Estudio</button>
        </a>
        <a href="certiincapa.php?certificado=<?php echo urlencode($certificado); ?>&nombre=<?php echo urlencode($nombre); ?>&apellidos=<?php echo urlencode($apellido); ?>&documento=<?php echo urlencode($documento); ?>" target="_blank">
            <button>Ver Permiso de Incapacidad</button>
        </a>
        <a href="certiestu.php?certificado=<?php echo urlencode($certificado); ?>&nombre=<?php echo urlencode($nombre); ?>&apellidos=<?php echo urlencode($apellido); ?>&documento=<?php echo urlencode($documento); ?>&descargar=1">
            <button>Descargar Certificado de Estudio</button>
        </a>
        <a href="certiincapa.php?certificado=<?php echo urlencode($certificado); ?>&nombre=<?php echo urlencode($nombre); ?>&apellidos=<?php echo urlencode($apellido); ?>&documento=<?php echo urlencode($documento); ?>&descargar=1">
            <button>Descargar Permiso de Incapacidad</button>
        </a>
    </div>
</div>

</body>
</html>
