<?php $pageTitle='Dentro Ahora — '.APP_NAME; $pageSlug='activos'; $extraJs='<script src="'.APP_URL.'/assets/js/autocomplete.js?v=3"></script><script src="'.APP_URL.'/assets/js/alertas.js"></script>'; ?>
<div class="ph"><h1>Dentro ahora <span class="live-dot" style="margin-left:8px"></span></h1><p>Sin salida registrada</p></div>
<?php if(!empty($success)): ?><div class="alert al-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if(!empty($error)):   ?><div class="alert al-err">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if($largas): ?><div class="alert al-aviso" role="status">⏱ <?= $largas===1?'1 ingreso lleva':$largas.' ingresos llevan' ?> <?= $horasAviso ?> horas o más sin registrar salida. Verifica si siguen dentro.</div><?php endif; ?>
<div class="card">
  <div class="ch"><span class="ct">Accesos activos — <?= count($activos) ?> en total</span><a href="<?= APP_URL ?>/activos" class="btn btn-sm">↺ Actualizar</a></div>
  <div class="cb-np"><div class="tw"><table>
    <thead><tr><th>Tipo</th><th>Casa</th><th>Persona</th><th>Placa / CI</th><th>Motivo</th><th>Ingresó</th><th>Tiempo</th><th>Guardia</th><th>Acción</th></tr></thead>
    <tbody>
      <?php if(empty($activos)): ?>
        <tr><td colspan="9"><div class="empty"><div class="empty-i">✓</div><div class="empty-t">No hay personas ni vehículos dentro ahora</div></div></td></tr>
      <?php else: foreach($activos as $r):
        $esTaxi=$r['tipo']==='taxi';
        $mins=$r['mins']; $horas=intdiv($mins,60);
        $tStr=$mins<60?"{$mins}m":($horas<24?$horas.'h '.($mins%60).'m':intdiv($horas,24).'d '.($horas%24).'h');
        $motivo=$esTaxi?IngresoTaxi::motivoLabel($r['motivo']):($r['motivo']?:'—');
        $incompleto=$esTaxi&&(empty($r['placa'])||empty($r['nombre'])||empty($r['ci'])||empty($r['motivo']));
      ?>
        <tr<?= $r['larga']?' class="larga"':'' ?>>
          <td><?= $esTaxi?'<span class="badge ba"><span class="bdot"></span>Taxi</span>':'<span class="badge bb"><span class="bdot"></span>A pie</span>' ?></td>
          <td><strong><?= htmlspecialchars($r['casa']) ?></strong></td>
          <td><?= htmlspecialchars($r['nombre']?:'—') ?><?php if($incompleto): ?> <span class="badge bg" style="color:var(--amber);border-color:var(--amber-b)">⚠ Incompleto</span><?php endif; ?><?php if(!empty($r['alerta'])): ?> <span class="badge br" title="<?= htmlspecialchars($r['alerta']) ?>">⚠ Alertado</span><?php endif; ?></td>
          <td class="mono tsm"><?= htmlspecialchars($esTaxi?($r['placa']??'—'):($r['ci']??'—')) ?></td>
          <td class="muted tsm"><?= htmlspecialchars($motivo) ?></td>
          <td class="mono tsm"><?= date('d/m/Y H:i',strtotime($r['hora_ingreso'])) ?></td>
          <td><span class="badge <?= $r['larga']?'ba':'bg' ?>" style="white-space:nowrap"><?= $r['larga']?'⏱ ':'' ?><?= $tStr ?></span></td>
          <td class="muted tsm"><?= htmlspecialchars($r['guardia']??'—') ?></td>
          <td style="display:flex;gap:6px;flex-wrap:wrap">
            <?php if($esTaxi): ?>
            <button type="button" class="btn btn-sm" onclick='abrirEditarTaxi(<?= $this->js([
              "id"=>$r["id"],"placa"=>$r["placa"],"color"=>$r["color"]??"","nombre"=>$r["nombre"],
              "ci"=>$r["ci"],"empresa"=>$r["empresa"]??"","motivo"=>$r["motivo"],"observaciones"=>$r["observaciones"]??""
            ]) ?>)'>✎ Completar</button>
            <?php endif; ?>
            <form method="POST" action="<?= APP_URL ?>/activos/salida">
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
              <input type="hidden" name="tipo" value="<?= $r['tipo'] ?>">
              <button type="submit" class="btn btn-green btn-sm">✓ Registrar salida</button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
</div>

<!-- Modal completar datos de taxi -->
<div class="modal-overlay" id="modal-edit-taxi" style="display:none">
  <div class="modal-box">
    <div class="modal-head">
      <span class="modal-title">Completar datos del taxi</span>
      <button class="modal-close" onclick="closeModal('modal-edit-taxi')">✕</button>
    </div>
    <div class="modal-body">
      <form method="POST" action="<?= APP_URL ?>/activos/editar-taxi">
        <input type="hidden" name="id" id="et-id">
        <div id="et-alerta" class="alert al-err al-fija" role="alert" style="display:none"></div>
        <div class="g2">
          <div class="field">
            <label>Placa / Cédula</label>
            <div class="ac-wrap">
              <input name="placa" id="et-placa" placeholder="Escribe la placa o cédula..." autocomplete="off"
                oninput="this.value=this.value.toUpperCase();acPlacaInput('et',this.value)" onkeydown="acTaxiKeydown(event,'et')">
              <div class="ac-dropdown" id="ac-taxi-et"></div>
            </div>
          </div>
          <div class="field"><label>Color</label><input name="color" id="et-color" placeholder="Ej: Blanco" oninput="capitalizar(this)"></div>
        </div>
        <div class="g2">
          <div class="field"><label>Nombre del conductor</label><input name="nombre_conductor" id="et-nombre-conductor" placeholder="Nombre y apellidos" oninput="capitalizar(this)"></div>
          <div class="field"><label>Cédula de identidad</label><input name="cedula" id="et-cedula" placeholder="7845123"></div>
        </div>
        <div class="g2">
          <div class="field">
            <label>Empresa / Radio móvil</label>
            <div class="ac-wrap">
              <input name="empresa" id="et-empresa" placeholder="Ej: Dorada, Panamericana..." autocomplete="off"
                oninput="capitalizar(this); acEmpresaInput('et',this.value)" onkeydown="acEmpresaKeydown(event,'et')">
              <div class="ac-dropdown" id="ac-empresa-et"></div>
            </div>
          </div>
          <div class="field"><label>Motivo</label>
            <select name="motivo" id="et-motivo" onchange="hintOtro(this,'et')">
              <option value="">— Seleccionar —</option>
              <optgroup label="🚕 Transporte de pasajeros">
                <option value="dejar_pasajero">Dejar pasajero</option>
                <option value="recoger_pasajero">Recoger pasajero</option>
              </optgroup>
              <optgroup label="📦 Delivery / Entregas">
                <option value="moto_delivery">Moto delivery</option>
                <option value="auto_delivery">Auto delivery</option>
                <option value="repartidor_pedido">Repartidor de pedido</option>
                <option value="entrega_encomienda">Entrega de encomienda</option>
              </optgroup>
              <optgroup label="🔧 Servicios">
                <option value="otro">Otro (ELFEC, ENTEL, Tigo, Alcaldía, etc.)</option>
              </optgroup>
            </select>
          </div>
        </div>
        <div class="field" style="margin-top:10px"><label>Observaciones</label><input name="observaciones" id="et-observaciones" placeholder="Opcional"></div>
        <p class="muted tsm" style="margin-top:4px">La fecha y hora de ingreso no se modifican.</p>
        <div class="fa">
          <button type="submit" class="btn btn-primary">✓ Guardar datos</button>
          <button type="button" class="btn" onclick="closeModal('modal-edit-taxi')">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function abrirEditarTaxi(d){
  document.getElementById('et-id').value=d.id;
  document.getElementById('et-placa').value=d.placa||'';
  document.getElementById('et-color').value=d.color||'';
  document.getElementById('et-nombre-conductor').value=d.nombre||'';
  document.getElementById('et-cedula').value=d.ci||'';
  document.getElementById('et-observaciones').value=d.observaciones||'';
  document.getElementById('et-empresa').value=d.empresa||'';
  document.getElementById('et-motivo').value=d.motivo||'';
  alertaRevisar('et',0);
  openModal('modal-edit-taxi');
}
let acReloadTimer=setTimeout(()=>window.location.reload(),120000);
document.addEventListener('click',e=>{
  if(e.target.closest('#modal-edit-taxi')){clearTimeout(acReloadTimer);}
});
</script>
