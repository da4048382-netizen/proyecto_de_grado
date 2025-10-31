<?php
if (isset($_GET['certificado']) && isset($_GET['nombre'])  && isset($_GET['apellidos']) && isset($_GET['documento'])) {
    $certificado = $_GET['certificado'];
    $nombre = $_GET['nombre'];
    $apellido = $_GET['apellidos'];
    $documento = $_GET['documento'];
} else {
    die("No se encontró el certificado.");
}

// Descarga forzada opcional
$descargar = isset($_GET['descargar']) && $_GET['descargar'] === '1';
if ($descargar) {
    header('Content-Type: text/html; charset=UTF-8');
    $filename = 'certificado_incapacidad_' . preg_replace('/[^0-9A-Za-z_-]/','', $documento) . '_' . date('Ymd_His') . '.html';
    header('Content-Disposition: attachment; filename="' . $filename . '"');
}

date_default_timezone_set('America/Bogota');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificado de Incapacidad Médica</title>
    <img src="escudo.jpg" alt="logo" class="bg-logo">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        
        
        .institucion-header {
            font-size: 16px;
            line-height: 1.4;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .institucion-header span { display:block; }
        .certificado-header {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .certificado-body {
            font-size: 20px;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .certificado-footer {
            font-size: 18px;
            margin-top: 40px;
            text-align: center;
        }
        button {
            padding: 15px 30px;
            font-size: 16px;
            margin: 10px;
            cursor: pointer;
            background-color: #0a9cafff;
            color: white;
            border: none;
            border-radius: 5px;
        }
        button:hover {
            background-color: #0a9cafff;
        }
        .bg-logo {
            position: absolute;
            top: 30px;
            left: 30px;
            width: 90px;
            opacity: 0.95;
            filter: brightness(1.0) contrast(1.2);
            z-index: 2;
        }
        .firma {
            margin-top: 50px;
            text-align: center;
        }
        .firma .linea { width: 60%; height: 1px; background: #333; margin: 20px auto 6px; }
        .firma .texto { font-style: italic; color: #333; }
        @media print {
            body { background: #fff; }
            button, .acciones { display: none !important; }
            .certificado-container { margin: 0; }
        }
        
    </style>
</head>
<body>

    <div class="certificado-container">
    <div class="institucion-header">
        <span>INSTITUCION EDUCATIVA CONCEJO MUNICIPAL</span>
        <span>LA CEJA DE ANTIOQUIA</span>
        <span>NIT : 811029632-3</span>
    </div>
    <div class="certificado-header">
        CERTIFICADO DE INCAPACIDAD MÉDICA
    </div>

    <div class="certificado-body">
        <p>Se certifica que <strong><?php echo htmlspecialchars($nombre . ' ' . $apellido, ENT_QUOTES, 'UTF-8'); ?></strong>,
        con documento de identidad <strong><?php echo htmlspecialchars($documento, ENT_QUOTES, 'UTF-8'); ?></strong>,
        presenta una condición médica que le impide realizar sus actividades habituales por el período indicado por el profesional de salud.</p>

        <p>Este certificado se expide el día <strong><?php echo date('d/m/Y'); ?></strong> y es válido para justificar inasistencia ante la
        <strong><?php echo htmlspecialchars($certificado, ENT_QUOTES, 'UTF-8'); ?></strong>.</p>

        <p>Se emite a solicitud del interesado(a), para los fines que estime convenientes.</p>
    </div>

    <div class="certificado-footer">
        <p>Fecha de expedición: <?php echo date('d/m/Y'); ?></p>
        <div class="firma">
            <div class="linea"></div>
            <div class="texto">Firma del profesional y sello institucional</div>
        </div>
    </div>


        </div>

        <div class="acciones">
            <button onclick="window.print();">Descargar/Imprimir (PDF)</button>
        </div>
    </div>

</body>
</html>
