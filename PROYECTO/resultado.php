<?php

$letras = ["R","I","A","S","E","C"];
$resultados = array_fill_keys($letras, 0);


$nombre = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "Estudiante";
$curso  = isset($_POST["curso"])  ? trim($_POST["curso"])  : "";


for ($i = 1; $i <= 54; $i++) {
    $v = $_POST["q".$i] ?? "0";
    if (in_array($v, $letras, true)) {
        $resultados[$v]++;
    }
}


$ordenados = $resultados;
arsort($ordenados);
$top3 = array_slice(array_keys($ordenados), 0, 3);
$codigo = implode("", $top3);


$desc = [
    "R" => ["Realista","Prefieres actividades prácticas y técnicas."],
    "I" => ["Investigador","Te atraen la ciencia y el análisis lógico."],
    "A" => ["Artístico","Valoras la creatividad y la expresión."],
    "S" => ["Social","Disfrutas ayudar y enseñar a otras personas."],
    "E" => ["Emprendedor","Te motiva liderar, persuadir y emprender."],
    "C" => ["Convencional","Prefieres el orden, los datos y la precisión."]
];

$ejemplos = [
    "R" => "Mecánica, electricidad, construcción, logística.",
    "I" => "Ciencia de datos, biología, ingeniería, investigación.",
    "A" => "Diseño, publicidad, medios, artes escénicas.",
    "S" => "Docencia, psicología, trabajo social, enfermería.",
    "E" => "Administración, ventas, marketing, emprendimiento.",
    "C" => "Contabilidad, archivo, gestión de calidad, oficina."
];


$total_si = array_sum($resultados);
$porcentaje = function($n) use ($total_si) {
    if ($total_si === 0) return 0;
    return round(($n / $total_si) * 100);
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados — Test Holland</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #fff9c4, #fff176, #fffde7);
            display: flex; justify-content: center; align-items: center;
            padding: 40px; position: relative;
        }
        .form-box {
            background: #ffffffcc; border: 2px solid #000; border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            padding: 30px; width: 80%; max-width: 800px; z-index: 3;
        }
        h2 { text-align:center; font-size:2em; color:#000; margin-bottom:25px; padding:12px; border-bottom:2px solid #000; }
        table { width:100%; border-collapse:collapse; margin-top:10px; }
        td, th { padding:12px; border:1px solid #000; text-align:left; }
        th { background:#fffde7; }
        .badge { display:inline-block; padding:6px 10px; border:2px solid #000; border-radius:6px; background:#1e88e5; color:#fff; font-weight:bold; }
        .grid { display:grid; grid-template-columns: 1fr; gap:14px; margin-top:16px; }
        .row { display:flex; gap:10px; align-items:center; }
        .bar-wrap { flex:1; border:2px solid #000; border-radius:6px; background:#fff; height:14px; overflow:hidden; }
        .bar { height:100%; background:#1e88e5; }
        .note { font-size:.95em; color:#333; margin-top:10px; }
        a.button {
            display:inline-block; margin-top:16px; text-decoration:none; text-align:center;
            background:#1e88e5; color:#fff; border:2px solid #000; border-radius:6px; padding:12px 16px; font-weight:bold;
        }
        a.button:hover { background:#1565c0; }
        .bg-logo { position: fixed; top: 10px; right: 10px; width: 120px; opacity: 0.95; z-index: 1000; }
    </style>
</head>
<body>
    
    <div class="form-box">
        <h2>Resultados — Test Holland (RIASEC)</h2>

        <table>
            <tr>
                <td><strong>Estudiante</strong></td>
                <td><?php echo htmlspecialchars($nombre); ?></td>
            </tr>
            <tr>
                <td><strong>Curso / Grupo</strong></td>
                <td><?php echo htmlspecialchars($curso); ?></td>
            </tr>
            <tr>
                <td><strong>Código Holland (Top 3)</strong></td>
                <td><span class="badge"><?php echo $codigo; ?></span></td>
            </tr>
        </table>

        <h3 class="note">Puntajes por dimensión</h3>
        <table>
            <tr>
                <th>Dimensión</th>
                <th>Descripción</th>
                <th>Puntaje (máx. 9)</th>
                <th>% sobre tus “Sí”</th>
            </tr>
            <?php foreach ($resultados as $k => $v): ?>
                <tr>
                    <td><strong><?php echo $k; ?> — <?php echo $desc[$k][0]; ?></strong></td>
                    <td><?php echo $desc[$k][1]; ?></td>
                    <td><?php echo $v; ?></td>
                    <td>
                        <div class="row">
                            <div style="width:48px;"><?php echo $porcentaje($v); ?>%</div>
                            <div class="bar-wrap">
                                <div class="bar" style="width: <?php echo $porcentaje($v); ?>%"></div>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h3 class="note">Sugerencias generales según tus áreas más altas</h3>
        <table>
            <tr><th>Código</th><th>Áreas / Ejemplos</th></tr>
            <?php foreach ($top3 as $t): ?>
                <tr>
                    <td><strong><?php echo $t; ?></strong></td>
                    <td><?php echo $ejemplos[$t]; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p class="note">Este test es orientativo. Considera tus intereses, habilidades y contexto académico para decidir.</p>

        <a class="button" href="testvocacional.html">Volver al test</a>
    </div>
</body>
</html>
