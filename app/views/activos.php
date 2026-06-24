<?php $pageTitle='Dentro Ahora — '.APP_NAME; $pageSlug='activos'; ?>
<div class="ph"><h1>Dentro ahora <span class="live-dot" style="margin-left:8px"></span></h1><p>Sin salida registrada</p></div>
<?php if(!empty($success)): ?><div class="alert al-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if(!empty($error)):   ?><div class="alert al-err">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card">
  <div class="ch"><span class="ct">Accesos activos — <?= count($activos) ?> en total</span><a href="<?= APP_URL ?>/activos" class="btn btn-sm">↺ Actualizar</a></div>
  <div class="cb-np"><div class="tw"><table>
    <thead><tr><th>Tipo</th><th>Casa</th><th>Persona</th><th>Placa / CI</th><th>Motivo</th><th>Ingresó</th><th>Tiempo</th><th>Guardia</th><th>Acción</th></tr></thead>
    <tbody>
      <?php if(empty($activos)): ?>
        <tr><td colspan="9"><div class="empty"><div class="empty-i">✓</div><div class="empty-t">No hay personas ni vehículos dentro ahora</div></div></td></tr>
      <?php else: foreach($activos as $r):
        $esTaxi=$r['tipo']==='taxi';
        $mins=(int)floor((time()-strtotime($r['hora_ingreso']))/60);
        $tStr=$mins<60?"{$mins}m":floor($mins/60).'h '.($mins%60).'m';
        $motivo=$esTaxi?($r['motivo']==='dejar_pasajero'?'Dejar pasajero':'Recoger pasajero'):($r['motivo']??'—');
      ?>
        <tr>
          <td><?= $esTaxi?'<span class="badge ba"><span class="bdot"></span>Taxi</span>':'<span class="badge bb"><span class="bdot"></span>A pie</span>' ?></td>
          <td><strong><?= htmlspecialchars($r['casa']) ?></strong></td>
          <td><?= htmlspecialchars($r['nombre']) ?></td>
          <td class="mono tsm"><?= htmlspecialchars($esTaxi?($r['placa']??'—'):($r['ci']??'—')) ?></td>
          <td class="muted tsm"><?= htmlspecialchars($motivo) ?></td>
          <td class="mono tsm"><?= date('H:i',strtotime($r['hora_ingreso'])) ?></td>
          <td><span class="badge bg"><?= $tStr ?></span></td>
          <td class="muted tsm"><?= htmlspecialchars($r['guardia']??'—') ?></td>
          <td><form method="POST" action="<?= APP_URL ?>/activos/salida">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <input type="hidden" name="tipo" value="<?= $r['tipo'] ?>">
            <button type="submit" class="btn btn-green btn-sm">✓ Registrar salida</button>
          </form></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
</div>
<script>setTimeout(()=>window.location.reload(),120000);</script>
