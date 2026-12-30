<?php $pageTitle='Panel — '.APP_NAME; $pageSlug='dashboard';
$dias=['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
$meses=['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
$fechaHoy=$dias[(int)date('w')].', '.date('j').' de '.$meses[(int)date('n')-1].' de '.date('Y');
?>
<div class="ph"><h1>Panel principal</h1><p><?= $fechaHoy ?> — <?= URB_NOMBRE ?></p></div>
<div class="metrics">
  <div class="metric m-blue"><div class="ml">Ingresos hoy</div><div class="mv"><?= $totalHoy ?></div><div class="ms">registros del día</div></div>
  <div class="metric m-amber"><div class="ml">En taxi</div><div class="mv"><?= $taxiHoy ?></div><div class="ms">vehículos hoy</div></div>
  <div class="metric m-blue"><div class="ml">A pie</div><div class="mv"><?= $pieHoy ?></div><div class="ms">visitantes hoy</div></div>
  <div class="metric m-green"><div class="ml">Dentro ahora</div><div class="mv"><?= $totalActivos ?></div><div class="ms">pendientes de salida</div></div>
</div>
<div class="card">
  <div class="ch"><span class="ct">Últimos registros</span><a href="<?= APP_URL ?>/historial" class="btn btn-sm">Ver todos →</a></div>
  <div class="cb-np"><div class="tw"><table>
    <thead><tr><th>Hora</th><th>Tipo</th><th>Casa</th><th>Persona / Conductor</th><th>Placa</th><th>Motivo</th><th>Estado</th><th></th></tr></thead>
    <tbody>
      <?php if(empty($ultimos)): ?>
        <tr><td colspan="8"><div class="empty"><div class="empty-i">📋</div><div class="empty-t">Sin registros hoy</div></div></td></tr>
      <?php else: foreach($ultimos as $r):
        $esTaxi=$r['tipo']==='taxi';
        $motivo=$esTaxi?IngresoTaxi::motivoLabel($r['motivo']):($r['motivo']?:'—');
        $activo=$r['activo']==1;
      ?>
        <tr>
          <td class="mono tsm"><?= date('H:i',strtotime($r['hora_ingreso'])) ?></td>
          <td><?= $esTaxi?'<span class="badge ba"><span class="bdot"></span>Taxi</span>':'<span class="badge bb"><span class="bdot"></span>A pie</span>' ?></td>
          <td><strong><?= htmlspecialchars($r['casa']) ?></strong></td>
          <td><?= htmlspecialchars($r['nombre']) ?></td>
          <td class="mono tsm"><?= htmlspecialchars($r['placa']??'—') ?></td>
          <td class="muted tsm"><?= htmlspecialchars($motivo) ?></td>
          <td><?= $activo?'<span class="badge bg"><span class="bdot"></span>Dentro</span>':'<span class="badge bgr">Salió</span>' ?></td>
          <td><?php if($activo): ?>
            <form method="POST" action="<?= APP_URL ?>/activos/salida" style="display:inline">
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
              <input type="hidden" name="tipo" value="<?= $r['tipo'] ?>">
              <button type="submit" class="btn btn-green btn-xs">✓ Salida</button>
            </form>
          <?php endif; ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
</div>
