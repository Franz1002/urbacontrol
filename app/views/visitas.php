<?php $pageTitle='Visitas — '.APP_NAME; $pageSlug='visitas'; $hoy=date('Y-m-d');
$extraJs='<script src="'.APP_URL.'/assets/js/autocomplete.js?v=5"></script>'; ?>
<div class="ph"><h1>Visitas autorizadas</h1><p>Anota aquí lo que avisa el vecino; aparecerá al registrar el ingreso</p></div>
<?php if(!empty($success)): ?><div class="alert al-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if(!empty($error)):   ?><div class="alert al-err">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card" style="margin-bottom:16px">
  <div class="ch"><span class="ct">Anotar visita</span></div>
  <div class="cb">
    <form method="POST" action="<?= APP_URL ?>/visitas/crear" onsubmit="return validarCasa('v')">
      <div class="g3">
        <div class="field"><label>Casa *</label>
          <div class="ac-wrap">
            <input id="v-casa-buscar" placeholder="Escribe el N° de casa..." autocomplete="off" required
              oninput="acCasaInput('v',this.value)" onkeydown="acCasaKeydown(event,'v')" onfocus="if(!document.getElementById('v-casa').value)acCasaInput('v',this.value)">
            <input type="hidden" name="numero_casa" id="v-casa">
            <div class="ac-dropdown" id="ac-casa-v"></div>
          </div>
        </div>
        <div class="field"><label>Visitante *</label><input name="nombre" maxlength="100" placeholder="Nombre y apellidos" autocomplete="off" oninput="capitalizar(this)" required></div>
        <div class="field"><label>Autorizado por *</label><input name="autorizado_por" id="v-autorizado-por" maxlength="100" placeholder="Quién avisó" oninput="capitalizar(this)" required></div>
      </div>
      <div class="g4">
        <div class="field"><label>Desde *</label><input type="date" name="desde" id="v-desde" value="<?= $hoy ?>" required></div>
        <div class="field"><label>Hasta *</label><input type="date" name="hasta" id="v-hasta" value="<?= $hoy ?>" min="<?= $hoy ?>" required></div>
        <div class="field"><label>Cédula <span class="muted tsm">(opcional)</span></label><input name="cedula" maxlength="20" placeholder="7845123" autocomplete="off"></div>
        <div class="field"><label>Placa <span class="muted tsm">(opcional)</span></label><input name="placa" maxlength="20" placeholder="Ej: 1234 ABC" autocomplete="off" oninput="this.value=this.value.toUpperCase()"></div>
      </div>
      <div class="field"><label>Nota <span class="muted tsm">(opcional)</span></label><input name="nota" maxlength="200" placeholder="Ej: Viene a reparar el portón, llega a las 15:00"></div>
      <div class="fa"><button type="submit" class="btn btn-primary">+ Anotar visita</button></div>
    </form>
  </div>
</div>
<div class="card">
  <div class="ch"><span class="ct">Hoy y próximos días</span><span class="badge bgr"><?= count($visitas) ?></span></div>
  <div class="cb-np"><div class="tw"><table>
    <thead><tr><th>Casa</th><th>Visitante</th><th>CI / Placa</th><th>Fechas</th><th>Autorizó</th><th>Nota</th><th>Estado</th><th>Anotó</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php if(empty($visitas)): ?>
        <tr><td colspan="9"><div class="empty"><div class="empty-i">📋</div><div class="empty-t">Sin visitas autorizadas</div></div></td></tr>
      <?php else: foreach($visitas as $v):
        $vigente=$v['desde']<=$hoy; $f=fn($x)=>date('d/m/Y',strtotime($x));
        $entroHoy=$v['ultimo_ingreso']&&substr($v['ultimo_ingreso'],0,10)===$hoy;
      ?>
        <tr>
          <td><strong><?= htmlspecialchars($v['numero_casa']) ?></strong></td>
          <td><?= htmlspecialchars($v['nombre']) ?></td>
          <td class="mono tsm"><?= htmlspecialchars(implode(' · ',array_filter([$v['cedula'],$v['placa']]))?:'—') ?></td>
          <td class="mono tsm"><?= $v['desde']===$v['hasta']?$f($v['desde']):$f($v['desde']).' al '.$f($v['hasta']) ?></td>
          <td><?= htmlspecialchars($v['autorizado_por']) ?></td>
          <td class="muted tsm"><?= htmlspecialchars($v['nota']?:'—') ?></td>
          <td><?php if($entroHoy): ?><span class="badge bgr">Ingresó <?= date('H:i',strtotime($v['ultimo_ingreso'])) ?></span>
            <?php elseif($vigente): ?><span class="badge bg"><span class="bdot"></span>Esperando</span>
            <?php else: ?><span class="badge bb">Próxima</span><?php endif; ?></td>
          <td class="muted tsm"><?= htmlspecialchars($v['autor']??'—') ?></td>
          <td><div style="display:flex;gap:6px;flex-wrap:wrap">
            <?php if($vigente): ?><a class="btn btn-sm btn-green" href="<?= APP_URL ?>/registro?tipo=<?= $v['placa']?'taxi':'pie' ?>&amp;visita=<?= $v['id'] ?>">✓ Registrar ingreso</a><?php endif; ?>
            <form method="POST" action="<?= APP_URL ?>/visitas/cancelar" onsubmit="return confirm(<?= $this->js('¿Cancelar la visita de '.$v['nombre'].'?') ?>)">
              <input type="hidden" name="id" value="<?= $v['id'] ?>">
              <button type="submit" class="btn btn-red btn-sm">✕ Cancelar</button>
            </form>
          </div></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
</div>
<script>
const CASAS=<?= json_encode(array_map(fn($c)=>['numero'=>$c['numero'],'propietario'=>$c['propietario']??''],$casas),JSON_HEX_TAG) ?>;
// Al elegir la casa se propone al propietario como quien autoriza
document.getElementById('v-casa').addEventListener('ac-fill',e=>{
  const c=CASAS.find(x=>x.numero===e.target.value),a=document.getElementById('v-autorizado-por');
  if(c&&(!a.value||a.dataset.auto===a.value)){a.value=c.propietario;a.dataset.auto=c.propietario;}
});
document.getElementById('v-desde').addEventListener('change',e=>{
  const h=document.getElementById('v-hasta');if(h.value<e.target.value)h.value=e.target.value;
});
</script>
