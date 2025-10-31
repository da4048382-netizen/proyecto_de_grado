<?php
// admin/modificar.php
include("../includes/conexion.php");

$curso_id = isset($_GET['curso_id']) ? intval($_GET['curso_id']) : 0;
$dia      = isset($_GET['dia']) ? strtoupper($_GET['dia']) : null;

if (!$curso_id || !$dia) {
    echo "Parámetros inválidos. Asegúrate de abrir este archivo como: modificar.php?curso_id=1&dia=LUNES";
    exit;
}

/* ---------- Datos del curso ---------- */
$qcurso = mysqli_query($conexion, "SELECT nombre FROM cursos WHERE id=$curso_id LIMIT 1");
if (!$qcurso || mysqli_num_rows($qcurso) == 0) {
    die("Curso no encontrado.");
}
$curso = mysqli_fetch_assoc($qcurso);

/* ---------- Horario actual ---------- */
$qhor = mysqli_query($conexion,
    "SELECT h.id, h.hora_inicio, h.hora_fin, h.materia_id, m.nombre AS materia, p.nombre AS profesor
     FROM horarios h
     LEFT JOIN materias m ON h.materia_id = m.id
     LEFT JOIN profesores p ON m.profesor_id = p.id
     WHERE h.curso_id = $curso_id AND h.dia = '$dia'
     ORDER BY h.hora_inicio");
$horario_rows = [];
while ($r = mysqli_fetch_assoc($qhor)) $horario_rows[] = $r;

/* ---------- Eventos ---------- */
$qev = mysqli_query($conexion, "SELECT * FROM eventos WHERE curso_id = $curso_id AND dia = '$dia' ORDER BY hora_inicio");
$eventos = [];
while ($e = mysqli_fetch_assoc($qev)) $eventos[] = $e;

$descanso = null;
$evento_especial = null;
foreach ($eventos as $ev) {
    if (strtoupper($ev['descripcion']) === 'DESCANSO') $descanso = $ev;
    else $evento_especial = $ev;
}

/* ---------- Materias solo de ese curso y día ---------- */
$qmat = mysqli_query($conexion,
    "SELECT DISTINCT m.id, m.nombre, p.nombre AS profesor
     FROM horarios h
     INNER JOIN materias m ON h.materia_id = m.id
     INNER JOIN profesores p ON m.profesor_id = p.id
     WHERE h.curso_id = $curso_id AND h.dia = '$dia'
     ORDER BY m.nombre");
$materias = [];
while ($m = mysqli_fetch_assoc($qmat)) $materias[] = $m;

$maxTotalRows = 6;
$existingCount = count($horario_rows);
$rowsToShow = max($maxTotalRows, $existingCount);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Modificar horario - <?php echo htmlentities($curso['nombre'])." - ".$dia; ?></title>
<style>
  body{font-family:Arial,Helvetica,sans-serif;margin:18px}
  h2,h3{color:#1a73e8}
  table {border-collapse:collapse;width:90%;margin:12px 0}
  th,td{border:1px solid #bbb;padding:8px;text-align:center}
  .form-block{border:1px solid #ddd;padding:10px;margin-bottom:10px;border-radius:6px}
  .cancelado{background:#ffecec;opacity:0.6}
  .small{font-size:0.9em;color:#333}
  .btn{padding:6px 10px;border-radius:6px;border:0;background:#1976d2;color:white;cursor:pointer}
  .btn.secondary{background:#888}
  .btn.danger{background:#e53935}
  .btn.restore{background:#43a047}
</style>
</head>
<body>

<h2>Modificar horario del curso <?php echo htmlentities($curso['nombre']); ?> — <?php echo ucfirst(strtolower($dia)); ?></h2>

<!-- HORARIO ACTUAL -->
<h3>Horario actual</h3>
<table>
  <tr><th>Inicio</th><th>Fin</th><th>Materia</th><th>Profesor</th></tr>
  <?php if ($existingCount>0): 
      foreach($horario_rows as $r): ?>
        <tr>
          <td><?php echo substr($r['hora_inicio'],0,5); ?></td>
          <td><?php echo substr($r['hora_fin'],0,5); ?></td>
          <td><?php echo htmlentities($r['materia'] ?? '-'); ?></td>
          <td class="small"><?php echo htmlentities($r['profesor'] ?? '-'); ?></td>
        </tr>
  <?php endforeach;
    else: ?>
    <tr><td colspan="4">No hay horario cargado todavía para este curso en este día.</td></tr>
  <?php endif; ?>
</table>

<!-- EVENTOS -->
<h3>Eventos actuales</h3>
<table>
  <tr><th>Inicio</th><th>Fin</th><th>Descripción</th></tr>
  <?php if (count($eventos)>0):
    foreach($eventos as $ev): ?>
      <tr>
        <td><?php echo substr($ev['hora_inicio'],0,5); ?></td>
        <td><?php echo substr($ev['hora_fin'],0,5); ?></td>
        <td><?php echo htmlentities($ev['descripcion']); ?></td>
      </tr>
  <?php endforeach;
  else: ?>
    <tr><td colspan="3">No hay eventos cargados.</td></tr>
  <?php endif; ?>
</table>

<!-- FORMULARIO -->
<h3>Editar manualmente (con cancelar/restaurar filas)</h3>
<form method="post" action="guardar_modificacion.php">
  <input type="hidden" name="curso_id" value="<?php echo $curso_id; ?>">
  <input type="hidden" name="dia" value="<?php echo $dia; ?>">

  <?php for ($i=0; $i < $rowsToShow; $i++): 
    if ($i < $existingCount):
      $row = $horario_rows[$i];
      $rid = intval($row['id']);
  ?>
    <div class="form-block" id="block-<?php echo $rid; ?>">
      <input type="hidden" name="existing_ids[]" value="<?php echo $rid; ?>">
      <label>Inicio:
        <input type="time" name="hora_inicio_existing[<?php echo $rid; ?>]" value="<?php echo substr($row['hora_inicio'],0,5); ?>" required>
      </label>
      <label>Fin:
        <input type="time" name="hora_fin_existing[<?php echo $rid; ?>]" value="<?php echo substr($row['hora_fin'],0,5); ?>" required>
      </label>
      <label>Materia:
        <select name="materia_existing[<?php echo $rid; ?>]">
          <option value="">-- Ninguna --</option>
          <?php foreach($materias as $mat): 
              $sel = ($mat['id']==$row['materia_id']) ? "selected" : ""; ?>
            <option value="<?php echo $mat['id']; ?>" <?php echo $sel; ?>>
              <?php echo htmlentities($mat['nombre']." (".$mat['profesor'].")"); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <button type="button" class="btn danger" onclick="toggleCancel(<?php echo $rid; ?>,this)">Cancelar</button>
    </div>
  <?php else: ?>
    <div class="form-block">
      <label>Inicio: <input type="time" name="hora_inicio_new[]"></label>
      <label>Fin: <input type="time" name="hora_fin_new[]"></label>
      <label>Materia:
        <select name="materia_new[]">
          <option value="">-- Ninguna --</option>
          <?php foreach($materias as $mat): ?>
            <option value="<?php echo $mat['id']; ?>"><?php echo htmlentities($mat['nombre']." (".$mat['profesor'].")"); ?></option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>
  <?php endif; endfor; ?>

  <div id="cancelados-container"></div>

  <!-- Descanso -->
  <div class="form-block">
    <h4>Descanso (30 minutos)</h4>
    <label>Inicio:
      <input type="time" name="descanso_inicio" value="<?php echo $descanso ? substr($descanso['hora_inicio'],0,5) : '14:45'; ?>" required>
    </label>
    <label>Fin:
      <input type="time" name="descanso_fin" value="<?php echo $descanso ? substr($descanso['hora_fin'],0,5) : '15:15'; ?>" required>
    </label>
  </div>

  <!-- Evento especial -->
  <div class="form-block">
    <h4>Evento especial</h4>
    <label>
      <input type="radio" name="evento_si" value="SI" id="ev_yes" <?php echo $evento_especial ? 'checked' : ''; ?>> Sí
    </label>
    <label>
      <input type="radio" name="evento_si" value="NO" id="ev_no" <?php echo !$evento_especial ? 'checked' : ''; ?>> No
    </label>

    <div id="evento-fields" style="<?php echo $evento_especial ? '' : 'display:none;'; ?>">
      <label>Inicio: <input type="time" name="evento_inicio" value="<?php echo $evento_especial ? substr($evento_especial['hora_inicio'],0,5) : ''; ?>"></label>
      <label>Fin: <input type="time" name="evento_fin" value="<?php echo $evento_especial ? substr($evento_especial['hora_fin'],0,5) : ''; ?>"></label>
      <br><label>Descripción: <input type="text" name="evento_desc" value="<?php echo $evento_especial['descripcion'] ?? ''; ?>" style="width:60%"></label>
    </div>
  </div>

  <p>
    <button type="submit" class="btn">💾 Guardar cambios</button>
    <a href="horario.php?dia=<?php echo $dia; ?>"><button type="button" class="btn secondary">↩ Volver</button></a>
  </p>
</form>

<script>
function toggleCancel(id,btn){
  var block=document.getElementById('block-'+id);
  var container=document.getElementById('cancelados-container');
  var hidden=document.querySelector('input[name="cancelados[]"][value="'+id+'"]');

  if(block.classList.contains('cancelado')){
    // restaurar
    block.classList.remove('cancelado');
    if(hidden) hidden.remove();
    btn.innerText="Cancelar";
    btn.classList.remove('restore');
    btn.classList.add('danger');
    block.querySelectorAll('input,select').forEach(i=>i.disabled=false);
  } else {
    // cancelar
    block.classList.add('cancelado');
    if(!hidden){
      var h=document.createElement('input');
      h.type="hidden"; h.name="cancelados[]"; h.value=id;
      container.appendChild(h);
    }
    btn.innerText="Restaurar";
    btn.classList.remove('danger');
    btn.classList.add('restore');
    block.querySelectorAll('input,select').forEach(i=>i.disabled=true);
  }
}

document.getElementById('ev_yes').addEventListener('change',()=>document.getElementById('evento-fields').style.display='block');
document.getElementById('ev_no').addEventListener('change',()=>document.getElementById('evento-fields').style.display='none');
</script>

</body>
</html>
