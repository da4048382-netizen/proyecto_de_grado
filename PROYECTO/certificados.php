<?php
    session_start();
    if (!isset($_SESSION["nombre"]) || !isset($_SESSION["apellidos"])) {
        header("Location: login.php");
        exit();
    }

    include("conexion.php");

    $nombre = $_SESSION["nombre"];
    $apellidos = $_SESSION["apellidos"];

    
    $institucion = "INSTITUCION EDUCATIVA CONCEJO MUNICIPAL LA CEJA DE ANTIOQUIA NIT :811029632-3";

    
    $documento = null;
    $rol = null;

    
    function buscarDocumento($conexion, $tabla, $campoId, $nombre, $apellidos) {
        $nombreEsc = mysqli_real_escape_string($conexion, $nombre);
        $apEsc = mysqli_real_escape_string($conexion, $apellidos);
        $sql = "SELECT `$campoId` FROM `$tabla` WHERE nombre='$nombreEsc' AND apellidos='$apEsc' LIMIT 1";
        $res = mysqli_query($conexion, $sql);
        if ($res && mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
            return $row[$campoId];
        }
        return null;
    }

    
    $documento = buscarDocumento($conexion, 'estudiantes', 'documento', $nombre, $apellidos);
    if ($documento) {
        $rol = 'estudiante';
    } else {
        $documento = buscarDocumento($conexion, 'maestros', 'cedula', $nombre, $apellidos);
        if ($documento) {
            $rol = 'maestro';
        } else {
            $documento = buscarDocumento($conexion, 'rector', 'cedula', $nombre, $apellidos);
            if ($documento) {
                $rol = 'rector';
            } else {
                $documento = buscarDocumento($conexion, 'coordinadora', 'cedula', $nombre, $apellidos);
                if ($documento) {
                    $rol = 'coordinadora';
                } else {
                    $documento = buscarDocumento($conexion, 'personal', 'cedula', $nombre, $apellidos);
                    if ($documento) {
                        $rol = 'personal';
                    } else {
                        $documento = buscarDocumento($conexion, 'psicologo', 'cedula', $nombre, $apellidos);
                        if ($documento) {
                            $rol = 'psicologo';
                        }
                    }
                }
            }
        }
    }

    
    if (!$rol) {
        $documento = 'N/A';
        $rol = 'desconocido';
    }
        require_once __DIR__ . '/roles.php';
    $info = obtenerRolYDocumento($conexion);
    if (!empty($info['rol'])) {
        $rol = $info['rol'];
        $documento = $info['documento'];
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificados</title>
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

      
        .info-table {
            width: 100%;
            max-width: 750px;
            margin-top: 120px;
            border-collapse: collapse;
            background: #ffffffcc;
            border: 2px solid #000;
            border-radius: 12px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .info-table th {
            background: #1e88e5;
            color: white;
            font-size: 1.3em;
            padding: 15px;
            text-align: center;
        }

        .info-table td {
            border: 1px solid #000;
            padding: 12px 20px;
            font-size: 1em;
        }

        .info-table .title-row td {
            text-align: center;
            background: #fffde7cc;
            font-size: 1.5em;
            font-weight: bold;
            color: #0ca3a8;
        }

        
        .buttons {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .buttons a {
            background: #1e88e5;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .buttons a:hover {
            background: #1565c0;
        }

        .tag {
            background: #ffc107;
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: bold;
        }

    </style>
</head>
<body>
    
    <a href="logout.php" class="logout-btn">Cerrar sesión</a>


    <table class="info-table">
        <tr class="title-row">
            <td colspan="2">GESTIÓN DE CERTIFICADOS</td>
        </tr>
        <tr>
            <th colspan="2">INSTITUCIÓN EDUCATIVA CONCEJO MUNICIPAL<br>LA CEJA DE ANTIOQUIA<br>NIT: 811029632-3</th>
        </tr>
        <tr>
            <td><strong>Nombre:</strong></td>
            <td><?php echo htmlspecialchars($nombre . ' ' . $apellidos, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <tr>
            <td><strong>Documento:</strong></td>
            <td><?php echo htmlspecialchars($documento, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <tr>
            <td><strong>Rol detectado:</strong></td>
            <td><?php echo htmlspecialchars(ucfirst($rol), ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
    </table>

    <div class="buttons">
        <?php if ($rol === 'estudiante'): ?>
            <a href="certiestu.php?certificado=<?php echo urlencode($institucion); ?>&nombre=<?php echo urlencode($nombre); ?>&apellidos=<?php echo urlencode($apellidos); ?>&documento=<?php echo urlencode($documento); ?>" target="_blank">
                Certificado de estudio
            </a>
            <a href="certiincapa.php?certificado=<?php echo urlencode($institucion); ?>&nombre=<?php echo urlencode($nombre); ?>&apellidos=<?php echo urlencode($apellidos); ?>&documento=<?php echo urlencode($documento); ?>" target="_blank">
                Incapacidad médica
            </a>
        <?php elseif (in_array($rol, ['maestro','rector','coordinadora','personal','psicologo','secretaria'])): ?>
            <a href="certiincapa.php?certificado=<?php echo urlencode($institucion); ?>&nombre=<?php echo urlencode($nombre); ?>&apellidos=<?php echo urlencode($apellidos); ?>&documento=<?php echo urlencode($documento); ?>" target="_blank">
                Incapacidad médica
            </a>
        <?php else: ?>
            <p>No se pudo determinar el rol. <span class="tag">Contactar administración</span></p>
        <?php endif; ?>
    </div>
</body>
</html>
