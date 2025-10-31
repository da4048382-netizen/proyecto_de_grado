<?php
session_start();
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/roles.php';

$yo = obtenerRolYDocumento($conexion);
$miDoc = $yo['documento'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: citas.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$accion = isset($_POST['accion']) ? trim($_POST['accion']) : '';
$fechaProg = isset($_POST['fecha_programada']) ? trim($_POST['fecha_programada']) : '';

if ($id <= 0 || $accion === '') {
    header('Location: citas.php');
    exit;
}

// Verificar que la cita corresponde al usuario como destinatario
$stmt = $conexion->prepare('SELECT destinatario_documento FROM citas WHERE id=? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row || $row['destinatario_documento'] !== $miDoc) {
    header('Location: citas.php');
    exit;
}

if ($accion === 'aprobar') {
    $u = $conexion->prepare('UPDATE citas SET estado="aprobada" WHERE id=?');
    $u->bind_param('i', $id);
    $u->execute();
    $u->close();
} elseif ($accion === 'rechazar') {
    $u = $conexion->prepare('UPDATE citas SET estado="rechazada" WHERE id=?');
    $u->bind_param('i', $id);
    $u->execute();
    $u->close();
} elseif ($accion === 'reprogramar') {
    if ($fechaProg === '') { header('Location: citas.php'); exit; }
    $u = $conexion->prepare('UPDATE citas SET estado="reprogramada", fecha_programada=? WHERE id=?');
    $u->bind_param('si', $fechaProg, $id);
    $u->execute();
    $u->close();
}

header('Location: citas.php');
exit;
?>