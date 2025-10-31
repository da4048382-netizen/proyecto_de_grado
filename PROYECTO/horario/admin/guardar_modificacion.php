<?php
// admin/guardar_modificacion.php
include("../includes/conexion.php");

/* ==============================
   1. PARÁMETROS
   ============================== */
$curso_id = isset($_POST['curso_id']) ? intval($_POST['curso_id']) : 0;
$dia      = isset($_POST['dia']) ? strtoupper($_POST['dia']) : null;

if (!$curso_id || !$dia) {
    die("Faltan parámetros.");
}

/* ==============================
   2. ELIMINAR FILAS CANCELADAS
   ============================== */
if (!empty($_POST['cancelados'])) {
    foreach ($_POST['cancelados'] as $cid) {
        $cid = intval($cid);
        mysqli_query($conexion, "DELETE FROM horarios WHERE id=$cid AND curso_id=$curso_id AND dia='$dia'");
    }
}

/* ==============================
   3. ACTUALIZAR FILAS EXISTENTES
   ============================== */
if (!empty($_POST['existing_ids'])) {
    foreach ($_POST['existing_ids'] as $rid) {
        $rid = intval($rid);
        $h_inicio = $_POST['hora_inicio_existing'][$rid] ?? null;
        $h_fin    = $_POST['hora_fin_existing'][$rid] ?? null;
        $m_id     = $_POST['materia_existing'][$rid] ?? null;

        if ($h_inicio && $h_fin && $m_id) {
            $m_id = intval($m_id);
            mysqli_query($conexion,
                "UPDATE horarios 
                 SET hora_inicio='$h_inicio', hora_fin='$h_fin', materia_id=$m_id
                 WHERE id=$rid AND curso_id=$curso_id AND dia='$dia'");
        }
    }
}

/* ==============================
   4. INSERTAR NUEVAS FILAS
   ============================== */
if (!empty($_POST['hora_inicio_new'])) {
    $nuevos = count($_POST['hora_inicio_new']);
    for ($i=0; $i<$nuevos; $i++) {
        $h_inicio = $_POST['hora_inicio_new'][$i] ?? null;
        $h_fin    = $_POST['hora_fin_new'][$i] ?? null;
        $m_id     = $_POST['materia_new'][$i] ?? null;

        if ($h_inicio && $h_fin && $m_id) {
            $m_id = intval($m_id);
            mysqli_query($conexion,
                "INSERT INTO horarios (curso_id,dia,hora_inicio,hora_fin,materia_id)
                 VALUES ($curso_id,'$dia','$h_inicio','$h_fin',$m_id)");
        }
    }
}

/* ==============================
   5. DESCANSO (siempre único por día)
   ============================== */
$descanso_inicio = $_POST['descanso_inicio'] ?? null;
$descanso_fin    = $_POST['descanso_fin'] ?? null;
if ($descanso_inicio && $descanso_fin) {
    $qdesc = mysqli_query($conexion, "SELECT id FROM eventos WHERE curso_id=$curso_id AND dia='$dia' AND descripcion='DESCANSO'");
    if (mysqli_num_rows($qdesc) > 0) {
        $did = mysqli_fetch_assoc($qdesc)['id'];
        mysqli_query($conexion,
            "UPDATE eventos SET hora_inicio='$descanso_inicio', hora_fin='$descanso_fin'
             WHERE id=$did");
    } else {
        mysqli_query($conexion,
            "INSERT INTO eventos (curso_id,dia,hora_inicio,hora_fin,descripcion)
             VALUES ($curso_id,'$dia','$descanso_inicio','$descanso_fin','DESCANSO')");
    }
}

/* ==============================
   6. EVENTO ESPECIAL (opcional)
   ============================== */
$evento_si = $_POST['evento_si'] ?? "NO";
if ($evento_si === "SI") {
    $ei = $_POST['evento_inicio'] ?? null;
    $ef = $_POST['evento_fin'] ?? null;
    $ed = $_POST['evento_desc'] ?? null;
    if ($ei && $ef && $ed) {
        $ed = mysqli_real_escape_string($conexion, $ed);
        $qev = mysqli_query($conexion, "SELECT id FROM eventos WHERE curso_id=$curso_id AND dia='$dia' AND descripcion!='DESCANSO'");
        if (mysqli_num_rows($qev) > 0) {
            $eid = mysqli_fetch_assoc($qev)['id'];
            mysqli_query($conexion,
                "UPDATE eventos SET hora_inicio='$ei', hora_fin='$ef', descripcion='$ed'
                 WHERE id=$eid");
        } else {
            mysqli_query($conexion,
                "INSERT INTO eventos (curso_id,dia,hora_inicio,hora_fin,descripcion)
                 VALUES ($curso_id,'$dia','$ei','$ef','$ed')");
        }
    }
} else {
    // Si marcó "No", eliminamos evento especial
    mysqli_query($conexion, "DELETE FROM eventos WHERE curso_id=$curso_id AND dia='$dia' AND descripcion!='DESCANSO'");
}

/* ==============================
   7. REDIRIGIR A HORARIO PRINCIPAL
   ============================== */
$msg = urlencode("✅ Cambios guardados en el curso $curso_id — $dia");
header("Location: horario.php?dia=$dia&curso_id=$curso_id&msg=$msg");
exit;
?>
