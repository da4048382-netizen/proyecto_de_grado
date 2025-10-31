<?php
$newsFile = __DIR__ . '/noticias.json';
$noticias = [];

if (file_exists($newsFile)) {
    $json = file_get_contents($newsFile);
    $noticias = json_decode($json, true) ?: [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Noticias Institucionales</title>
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

        .news-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 30px;
            width: 100%;
            max-width: 1100px;
        }

        .news-card {
            background: #ffffffee;
            border: 2px solid #000;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.25);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .news-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #f5f5f5;
        }

        .news-content {
            padding: 18px;
        }

        .news-title {
            font-size: 1.4em;
            color: #1e88e5;
            margin-bottom: 8px;
            text-transform: capitalize;
        }

        .news-text {
            font-size: 1em;
            color: #333;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .news-footer {
            text-align: right;
            font-size: 0.9em;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 8px;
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
    </style>
</head>
<body>

    <a href="noticias_subir.php" class="volver"></a>
    <h1>📰 Noticias Institucionales</h1>

    <?php if (empty($noticias)): ?>
        <p class="no-news">No hay noticias publicadas todavía.</p>
    <?php else: ?>
        <div class="news-container">
            <?php foreach (array_reverse($noticias) as $n): ?>
                <div class="news-card">
                    <?php if (!empty($n['archivo']) && file_exists(__DIR__ . '/' . $n['archivo'])): ?>
                        <img src="<?= htmlspecialchars($n['archivo']) ?>" class="news-image" alt="Imagen de la noticia">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/400x220?text=Sin+Imagen" class="news-image" alt="Sin imagen">
                    <?php endif; ?>
                    <div class="news-content">
                        <div class="news-title"><?= htmlspecialchars($n['titulo']) ?></div>
                        <div class="news-text"><?= htmlspecialchars($n['contenido']) ?></div>
                        <div class="news-footer">📅 <?= htmlspecialchars($n['fecha']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <footer>© <?= date('Y') ?> Institución Educativa Concejo Municipal - La Ceja de Antioquia</footer>
</body>
</html>
