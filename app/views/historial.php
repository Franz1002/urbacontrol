<?php $pageTitle='Historial — '.APP_NAME; $pageSlug='historial'; ?>
<div class="ph"><h1>Historial de accesos</h1><p><?= $total ?> resultado(s)</p></div>
<?php if(!empty($success)): ?><div class="alert al-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
<form method="GET" action="<?= APP_URL ?>/historial">
  <div class="card" style="margin-bottom:16px">
    <div class="ch"><span class="ct">Filtros</span><a href="<?= APP_URL ?>/historial" class="btn btn-sm">✕ Limpiar</a></div>
    <div class="cb">
      <div class="g3" style="margin-bottom:12px">
        <div class="field"><label>Casa</label>
          <select name="casa"><option value="">Todas</option>
            <?php foreach($casas as $c): ?><option value="<?= htmlspecialchars($c['numero']) ?>" <?= $f['casa']===$c['numero']?'selected':'' ?>><?= htmlspecialchars($c['numero']) ?> — <?= htmlspecialchars($c['propietario']??'') ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field"><label>Nombre</label><input name="nombre" placeholder="Buscar..." value="<?= htmlspecialchars($f['nombre']) ?>"></div>
        <div class="field"><label>Placa</label><input name="placa" placeholder="Ej: 1234 ABC" value="<?= htmlspecialchars($f['placa']) ?>" style="text-transform:uppercase"></div>
      </div>
      <div class="g4">
        <div class="field"><label>Cédula</label><input name="ci" placeholder="CI" value="<?= htmlspecialchars($f['ci']) ?>"></div>
        <div class="field"><label>Tipo</label><select name="tipo"><option value="">Todos</option><option value="taxi" <?= $f['tipo']==='taxi'?'selected':'' ?>>Taxi</option><option value="pie" <?= $f['tipo']==='pie'?'selected':'' ?>>A pie</option></select></div>
        <div class="field"><label>Estado</label><select name="activo"><option value="">Todos</option><option value="1" <?= $f['activo']==='1'?'selected':'' ?>>Dentro</option><option value="0" <?= $f['activo']==='0'?'selected':'' ?>>Finalizado</option></select></div>
        <div class="field"><label>Desde</label><input type="date" name="desde" value="<?= htmlspecialchars($f['desde']) ?>"></div>
      </div>
      <div class="g4" style="margin-top:0"><div class="field"><label>Hasta</label><input type="date" name="hasta" value="<?= htmlspecialchars($f['hasta']) ?>"></div></div>
      <div class="fa"><button type="submit" class="btn btn-primary">Buscar</button></div>
    </div>
  </div>
</form>
<div class="card">
  <div class="ch"><span class="ct">Registros</span><span class="badge bgr"><?= $total ?></span></div>
  <div class="cb-np"><div class="tw"><table>
    <thead><tr><th>Fecha/Hora</th><th>Tipo</th><th>Casa</th><th>Persona</th><th>CI</th><th>Placa</th><th>Motivo</th><th>Salida</th><th>Estado</th><th>Guardia</th><th></th></tr></thead>
    <tbody>
      <?php if(empty($registros)): ?>
        <tr><td colspan="11"><div class="empty"><div class="empty-i">🔍</div><div class="empty-t">Sin resultados</div></div></td></tr>
      <?php else: foreach($registros as $r):
        $esTaxi=$r['tipo']==='taxi'; $activo=$r['activo']==1;
        $motivo=$esTaxi?IngresoTaxi::motivoLabel($r['motivo']):($r['motivo']?:'—');
      ?>
        <tr>
          <td class="mono tsm"><?= date('d/m/Y H:i',strtotime($r['hora_ingreso'])) ?></td>
          <td><?= $esTaxi?'<span class="badge ba"><span class="bdot"></span>Taxi</span>':'<span class="badge bb"><span class="bdot"></span>A pie</span>' ?></td>
          <td><strong><?= htmlspecialchars($r['casa']) ?></strong></td>
          <td><?= htmlspecialchars($r['nombre']) ?></td>
          <td class="mono tsm"><?= htmlspecialchars($r['ci']??'—') ?></td>
          <td class="mono tsm"><?= htmlspecialchars($r['placa']??'—') ?></td>
          <td class="muted tsm"><?= htmlspecialchars($motivo) ?></td>
          <td class="mono tsm"><?= $r['hora_salida']?date('H:i',strtotime($r['hora_salida'])):'<span style="color:var(--green)">Dentro</span>' ?></td>
          <td><?= $activo?'<span class="badge bg"><span class="bdot"></span>Dentro</span>':'<span class="badge bgr">Salió</span>' ?></td>
          <td class="muted tsm"><?= htmlspecialchars($r['guardia']??'—') ?></td>
          <td><?php if($activo): ?>
            <form method="POST" action="<?= APP_URL ?>/historial/salida" style="display:inline">
              <input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="tipo" value="<?= $r['tipo'] ?>">
              <input type="hidden" name="volver" value="<?= htmlspecialchars($enlace($pag)) ?>">
              <button type="submit" class="btn btn-green btn-xs">Salida</button>
            </form>
          <?php endif; ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
  <?php if($paginas>1): ?>
  <div class="pag-wrap">
    <div class="pag-info">Página <?= $pag ?> de <?= $paginas ?></div>
    <div style="display:flex;gap:8px">
      <?php if($pag>1): ?><a class="btn btn-sm" href="<?= APP_URL ?>/historial?<?= htmlspecialchars($enlace($pag-1)) ?>">← Anterior</a><?php endif; ?>
      <?php if($pag<$paginas): ?><a class="btn btn-sm" href="<?= APP_URL ?>/historial?<?= htmlspecialchars($enlace($pag+1)) ?>">Siguiente →</a><?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>
