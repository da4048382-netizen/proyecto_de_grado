<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/roles.php';

$info = obtenerRolYDocumento($conexion);
$rol = $info['rol'];


if (!in_array($rol, ['estudiante','maestro','rector','coordinadora','psicologo','personal','secretaria'], true)) {
    http_response_code(403);
    echo 'No tiene permisos para generar este certificado.';
    exit;
}

$nombre = isset($_GET['nombre']) ? $_GET['nombre'] : ($_SESSION['nombre'] ?? '');
$apellidos = isset($_GET['apellidos']) ? $_GET['apellidos'] : ($_SESSION['apellidos'] ?? '');
$documento = isset($_GET['documento']) ? $_GET['documento'] : $info['documento'];
$fechaExpedicion = isset($_GET['fecha']) ? $_GET['fecha'] : date('d/m/Y');
$dias = isset($_GET['dias']) ? $_GET['dias'] : 'N';


$descargar = isset($_GET['descargar']) && $_GET['descargar'] === '1';
if ($descargar) {
    header('Content-Type: text/html; charset=UTF-8');
    $filename = 'certificado_incapacidad_' . preg_replace('/[^0-9A-Za-z_-]/','', $documento) . '_' . date('Ymd_His') . '.html';
    header('Content-Disposition: attachment; filename="' . $filename . '"');
}

$escudoPaths = [__DIR__ . '/escudo.jpg', __DIR__ . '/certificadoproyecto/escudo.jpg'];
$escudoSrc = '';
foreach ($escudoPaths as $p) { if (file_exists($p)) { $escudoSrc = str_replace(__DIR__.'/', '', $p); break; } }

$firmaPaths = [__DIR__ . '/firma.jpeg', __DIR__ . '/certificadoproyecto/firma.jpeg'];
$firmaSrc = '';
foreach ($firmaPaths as $p) { if (file_exists($p)) { $firmaSrc = str_replace(__DIR__.'/', '', $p); break; } }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificado de Incapacidad</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; color: #222; }
        .container { max-width: 800px; margin: auto; border: 1px solid #ddd; padding: 24px; }
        .top { display: flex; align-items: center; gap: 16px; }
        .top img { width: 70px; height: 70px; object-fit: contain; }
        .institucion-header { text-align: center; font-size: 14px; line-height: 1.4; margin-top: 8px; }
        .title { text-align: center; margin: 16px 0; font-size: 22px; }
        .content { font-size: 16px; line-height: 1.7; text-align: justify; }
        .nota { margin-top: 10px; font-size: 14px; }
        .firma-block { margin-top: 40px; text-align: center; }
        .firma-img { max-width: 300px; height: auto; display: block; margin: 0 auto 8px auto; }
        .firma-line { margin-top: 6px; border-top: 1px solid #333; width: 320px; margin-left: auto; margin-right: auto; }
        .acciones { margin-top: 24px; text-align: center; }
        .acciones button { padding: 8px 14px; font-size: 14px; }
        @media print { .acciones { display:none; } .container { border:none; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="top">
            <?php if ($escudoSrc): ?>
                <img src="<?= htmlspecialchars($escudoSrc) ?>" alt="Escudo">
            <?php endif; ?>
            <div style="flex:1">
                <div class="institucion-header">
                    <strong>INSTITUCIÓN EDUCATIVA CONCEJO MUNICIPAL LA CEJA DE ANTIOQUIA</strong><br>
                    NIT: 811029632-3 &nbsp; | &nbsp; DANE: 105376000571
                </div>
            </div>
        </div>

        <div class="title"><strong>CERTIFICADO DE INCAPACIDAD</strong></div>

        <div class="content">
            Por medio de la presente se certifica que <strong><?= htmlspecialchars($nombre . ' ' . $apellidos) ?></strong>,
            identificado(a) con documento <strong><?= htmlspecialchars($documento) ?></strong>, ha presentado incapacidad médica
            por <strong><?= htmlspecialchars($dias) ?></strong> día(s). Se solicita a quien corresponda tener en cuenta esta excusa institucional
            para efectos académicos y/o laborales según aplique.
        </div>

        <div class="nota">Se expide en La Ceja de Antioquia a los <strong><?= htmlspecialchars($fechaExpedicion) ?></strong>.</div>

        <div class="firma-block">
            <div>Atentamente,</div>
            <?php if ($firmaSrc): ?>
                <img class="firma-img" src="<?= htmlspecialchars($firmaSrc) ?>" alt="Firma">
            <?php endif; ?>
            <div class="firma-line"></div>
            <div><strong>Coordinación Académica</strong></div>
        </div>

        <div class="acciones">
            <button onclick="window.print()">Descargar / Imprimir PDF</button>
        </div>
    </div>
</body>
</html>