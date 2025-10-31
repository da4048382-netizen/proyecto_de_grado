<?php
session_start();
include("conexion.php");

function buscarUsuario($tipo, $identificacion, $conexion) {
    switch ($tipo) {
        case 'estudiante':
            $q = "SELECT ID, documento AS cedula, CONCAT(nombre,' ',apellidos) AS nombre, correo FROM estudiantes WHERE documento='".mysqli_real_escape_string($conexion,$identificacion)."'";
            break;
        case 'maestro':
            $q = "SELECT ID, cedula, CONCAT(nombre,' ',apellidos) AS nombre, correo FROM maestros WHERE cedula='".mysqli_real_escape_string($conexion,$identificacion)."'";
            break;
        case 'acudiente':
            $q = "SELECT ID, cedula, CONCAT(nombre,' ',apellidos) AS nombre, correo FROM acudientes WHERE cedula='".mysqli_real_escape_string($conexion,$identificacion)."'";
            break;
        case 'coordinadora':
            $q = "SELECT ID, cedula, CONCAT(nombre,' ',apellidos) AS nombre, correo FROM coordinadora WHERE cedula='".mysqli_real_escape_string($conexion,$identificacion)."'";
            break;
        case 'rector':
            $q = "SELECT ID, cedula, CONCAT(nombre,' ',apellidos) AS nombre, correo FROM rector WHERE cedula='".mysqli_real_escape_string($conexion,$identificacion)."'";
            break;
        case 'psicologo':
            $q = "SELECT ID, cedula, CONCAT(nombre,' ',apellidos) AS nombre, correo FROM psicologo WHERE cedula='".mysqli_real_escape_string($conexion,$identificacion)."'";
            break;
        case 'personal':
            $q = "SELECT ID, cedula, CONCAT(nombre,' ',apellidos) AS nombre, correo FROM personal WHERE cedula='".mysqli_real_escape_string($conexion,$identificacion)."'";
            break;
        default:
            return null;
    }
    $res = mysqli_query($conexion, $q);
    if ($res && mysqli_num_rows($res) > 0) {
        return mysqli_fetch_assoc($res);
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['usuario_tipo'] ?? '';
    $identificacion = $_POST['identificacion'] ?? '';
    $motivo = $_POST['motivo_solicitud'] ?? '';

    if (!$tipo || !$identificacion || !$motivo) {
        header("Location: olvidar_contrasena.php?error=".urlencode('Datos incompletos'));
        exit();
    }

    $usuario = buscarUsuario($tipo, $identificacion, $conexion);
    if (!$usuario) {
        header("Location: olvidar_contrasena.php?error=".urlencode('Usuario no encontrado'));
        exit();
    }

    // Insertar solicitud en la cola para Secretaría
    $usuario_id = $usuario['ID'];
    $cedula_usuario = $usuario['cedula'];
    $nombre_usuario = $usuario['nombre'];
    $correo_usuario = $usuario['correo'];

    $sql = "INSERT INTO solicitudes_password (usuario_tipo, usuario_id, cedula_usuario, nombre_usuario, correo_usuario, motivo_solicitud, estado) VALUES (?,?,?,?,?,?,'pendiente')";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'sissss', $tipo, $usuario_id, $cedula_usuario, $nombre_usuario, $correo_usuario, $motivo);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: olvidar_contrasena.php?ok=1");
    } else {
        header("Location: olvidar_contrasena.php?error=".urlencode(mysqli_error($conexion)));
    }
    exit();
}

header("Location: olvidar_contrasena.php");
exit();