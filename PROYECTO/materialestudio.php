<?php
$archivo = __DIR__ . '/material.json';
$materiales = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Material de Estudio</title>
<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: "Segoe UI", Arial, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #fff9c4, #fff176, #fffde7);
        padding: 40px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    h1 {
        color: #000;
        font-size: 2.2em;
        margin-bottom: 30px;
        background: #fffde7cc;
        padding: 15px 25px;
        border: 2px solid #000;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .volver {
        display: inline-block;
        margin-bottom: 25px;
        background: #1e88e5;
        color: #fff;
        padding: 10px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        transition: background 0.3s;
    }

    .volver:hover {
        background: #1565c0;
    }

    table {
        width: 95%;
        max-width: 1100px;
        border-collapse: collapse;
        background: #fffde7ee;
        border: 2px solid #000;
        box-shadow: 0 5px 20px rgba(0,0,0,0.25);
        border-radius: 12px;
        overflow: hidden;
    }

    th {
        background-color: #1e88e5;
        color: white;
        text-transform: uppercase;
        font-size: 0.9em;
        letter-spacing: 0.5px;
        padding: 14px;
        border-bottom: 2px solid #000;
    }

    td {
        padding: 14px;
        text-align: center;
        border-bottom: 1px solid #ccc;
        vertical-align: middle;
    }

    tr:hover {
        background-color: #fff59d;
        transition: 0.3s;
    }

    img.preview {
        width: 100px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #000;
    }

    a.archivo {
        display: inline-block;
        background: #1e88e5;
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.9em;
        font-weight: bold;
        transition: background 0.3s;
    }

    a.archivo:hover {
        background: #1565c0;
    }

    .no-news {
        text-align: center;
        font-size: 1.2em;
        color: #888;
        margin-top: 40px;
    }

    footer {
        margin-top: 50px;
        font-size: 0.9em;
        color: #666;
    }
</style>
</head>
<body>
    <h1>📘 Material de Estudio</h1>
    <a href="material_subir.php" class="volver"></a>

    <?php if (empty($materiales)): ?>
        <p class="no-news">No hay material publicado aún.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Vista</th>
                    <th>Título</th>
                    <th>Descripción</th>
                    <th>Archivo</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_reverse($materiales) as $item): ?>
                    <tr>
                        <td>
                            <?php if ($item['archivo'] && preg_match('/\.(jpg|jpeg|png|gif)$/i', $item['archivo'])): ?>
                                <img src="<?= htmlspecialchars($item['archivo']) ?>" class="preview" alt="Vista previa">
                            <?php else: ?>
                                📄
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($item['titulo']) ?></td>
                        
                        <td><?= htmlspecialchars($item['descripcion'] ?? '—') ?></td>

                        <td>
                            <?php if (!empty($item['archivo'])): ?>
                                <a class="archivo" href="<?= htmlspecialchars($item['archivo']) ?>" target="_blank">Ver / Descargar</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($item['fecha']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <footer>© <?= date("Y") ?> - Portal Educativo | Material Académico</footer>
</body>
</html>
