<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/conexion.php';

function obtenerRolYDocumento(mysqli $conexion): array {
    $nombre = isset($_SESSION['nombre']) ? trim($_SESSION['nombre']) : '';
    $apellidos = isset($_SESSION['apellidos']) ? trim($_SESSION['apellidos']) : '';
    $rol = '';
    $documento = '';

    if ($nombre === '' && $apellidos === '') {
        return ['rol' => '', 'documento' => ''];
    }

    $candidatos = [
        ['tabla' => 'estudiantes', 'doc_col' => 'documento', 'nombre_col' => 'nombre', 'apellidos_col' => 'apellidos', 'rol' => 'estudiante'],
        ['tabla' => 'maestros', 'doc_col' => 'cedula', 'nombre_col' => 'nombre', 'apellidos_col' => 'apellidos', 'rol' => 'maestro'],
        ['tabla' => 'rector', 'doc_col' => 'cedula', 'nombre_col' => 'nombre', 'apellidos_col' => 'apellidos', 'rol' => 'rector'],
        ['tabla' => 'coordinadora', 'doc_col' => 'cedula', 'nombre_col' => 'nombre', 'apellidos_col' => 'apellidos', 'rol' => 'coordinadora'],
        ['tabla' => 'personal', 'doc_col' => 'cedula', 'nombre_col' => 'nombre', 'apellidos_col' => 'apellidos', 'rol' => 'personal'],
        ['tabla' => 'psicologo', 'doc_col' => 'cedula', 'nombre_col' => 'nombre', 'apellidos_col' => 'apellidos', 'rol' => 'psicologo'],
        ['tabla' => 'acudientes', 'doc_col' => 'cedula', 'nombre_col' => 'nombre', 'apellidos_col' => 'apellidos', 'rol' => 'acudiente'],
        ['tabla' => 'administradores', 'doc_col' => 'cedula', 'nombre_col' => 'nombre', 'apellidos_col' => 'apellidos', 'rol' => 'secretaria'],
    ];

    foreach ($candidatos as $c) {
        $stmt = $conexion->prepare("SELECT {$c['doc_col']} AS doc FROM {$c['tabla']} WHERE {$c['nombre_col']}=? AND {$c['apellidos_col']}=? LIMIT 1");
        if (!$stmt) continue;
        $stmt->bind_param('ss', $nombre, $apellidos);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $rol = $c['rol'];
            $documento = (string)$row['doc'];
            $stmt->close();
            break;
        }
        $stmt->close();
    }

    return ['rol' => $rol, 'documento' => $documento];
}

function esRolPermitidoParaSubir(): bool {
    global $conexion;
    $info = obtenerRolYDocumento($conexion);
    // Permitidos: coordinadora/secretaría (personal), maestros, psicólogo y rector
    return in_array($info['rol'], ['maestro','rector','coordinadora','psicologo','personal','secretaria'], true);
}

function obtenerCorreoPorRolDocumento(mysqli $conexion, string $rol, string $documento): string {
    if ($documento === '') return '';
    $tabla = '';
    $colId = '';
    switch ($rol) {
        case 'estudiante': $tabla='estudiantes'; $colId='documento'; break;
        case 'maestro': $tabla='maestros'; $colId='cedula'; break;
        case 'rector': $tabla='rector'; $colId='cedula'; break;
        case 'coordinadora': $tabla='coordinadora'; $colId='cedula'; break;
        case 'personal': $tabla='personal'; $colId='cedula'; break;
        case 'psicologo': $tabla='psicologo'; $colId='cedula'; break;
        case 'acudiente': $tabla='acudientes'; $colId='cedula'; break;
        case 'secretaria': $tabla='administradores'; $colId='cedula'; break;
        default: return '';
    }
    $stmt = $conexion->prepare("SELECT correo FROM {$tabla} WHERE {$colId}=? LIMIT 1");
    if (!$stmt) return '';
    $stmt->bind_param('s', $documento);
    $stmt->execute();
    $res = $stmt->get_result();
    $correo = '';
    if ($row = $res->fetch_assoc()) { $correo = (string)$row['correo']; }
    $stmt->close();
    return $correo;
}

function obtenerCorreoCoordinadora(mysqli $conexion): string {
    // Preferir coordinadora activa (estado='Trabajando'), si no hay, la última registrada
    $q1 = $conexion->query("SELECT correo FROM coordinadora WHERE estado='Trabajando' ORDER BY ID DESC LIMIT 1");
    if ($q1 && $q1->num_rows > 0) { $r = $q1->fetch_assoc(); return (string)$r['correo']; }
    $q2 = $conexion->query("SELECT correo FROM coordinadora ORDER BY ID DESC LIMIT 1");
    if ($q2 && $q2->num_rows > 0) { $r = $q2->fetch_assoc(); return (string)$r['correo']; }
    return '';
}

?>
