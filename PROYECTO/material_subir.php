<?php
session_start();
require_once __DIR__ . '/roles.php';

if (!esRolPermitidoParaSubir()) {
    http_response_code(403);
    echo 'No tiene permisos para subir noticias. Solo secretaría, maestros, rector, coordinadora y psicólogo.';
    exit;
}

$mensaje = '';

function ubicacionArchivo($posibles) {
    foreach ($posibles as $p) { if (file_exists($p)) return $p; }
    return $posibles[0];
}

$newsFile = ubicacionArchivo([__DIR__ . '/material.json', __DIR__ . '/data/material.json']);
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0777, true);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $archivoSubido = '';

    if ($titulo === '' || $descripcion === '') {
        $mensaje = 'Complete título y descripción.';
    } else {
        if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
            $nombreOriginal = basename($_FILES['archivo']['name']);
            $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
            
            $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
            if (in_array($extension, $permitidas)) {
                $nuevoNombre = uniqid('archivo_') . '.' . $extension;
                $rutaDestino = $uploadDir . $nuevoNombre;
                if (move_uploaded_file($_FILES['archivo']['tmp_name'], $rutaDestino)) {
                    $archivoSubido = 'uploads/' . $nuevoNombre;
                } else {
                    $mensaje = 'Error al guardar el archivo.';
                }
            } else {
                $mensaje = 'Tipo de archivo no permitido.';
            }
        }

        if ($mensaje === '') {
            $items = [];
            if (file_exists($newsFile)) {
                $raw = file_get_contents($newsFile);
                $items = json_decode($raw, true) ?: [];
            } else {
                if (!is_dir(dirname($newsFile))) @mkdir(dirname($newsFile), 0777, true);
            }

            $items[] = [
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'archivo' => $archivoSubido,
                'fecha' => date('Y-m-d H:i:s')
            ];
            file_put_contents($newsFile, json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            $mensaje = 'Material publicado correctamente.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir material</title>
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 600px; margin: auto; display: flex; flex-direction: column; gap: 10px; }
        input, textarea, button { padding: 8px; font-size: 16px; }
        .msg { color: #006600; font-weight: bold; margin-bottom: 10px; text-align: center; }
    </style>
</head>
<body>
    <h1>Publicar material para estudiar</h1>
    <div class="msg"><?= htmlspecialchars($mensaje) ?></div>

    <form method="post" enctype="multipart/form-data">
        <label>Título</label>
        <input type="text" name="titulo" required>

        <label>descripcion</label>
        <textarea name="descripcion" rows="6" required></textarea>

        <label>Imagen o documento (opcional)</label>
        <input type="file" name="archivo" accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx">

        <button type="submit">Publicar</button>
    </form>

    <p style="text-align:center; margin-top:20px;">Lo elementos serán visibles en la página de noticias existente.</p>
</body>
</html>