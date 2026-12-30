<?php $pageTitle='Alertas — '.APP_NAME; $pageSlug='alertas'; ?>
<div class="ph"><h1>Placas y personas alertadas</h1><p>El guardia verá un aviso rojo al registrar una placa o cédula de esta lista</p></div>
<?php if(!empty($success)): ?><div class="alert al-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if(!empty($error)):   ?><div class="alert al-err">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card" style="margin-bottom:16px">
  <div class="ch"><span class="ct">Agregar alerta</span></div>
  <div class="cb">
    <form method="POST" action="<?= APP_URL ?>/alertas/crear">
      <div class="g3">
        <div class="field"><label>Tipo *</label>
          <select name="tipo"><option value="placa">Placa</option><option value="cedula">Cédula de identidad</option></select>
        </div>
        <div class="field"><label>Placa o cédula *</label><input name="valor" placeholder="Ej: 1234 ABC o 7845123" maxlength="30" autocomplete="off" oninput="this.value=this.value.toUpperCase()" required></div>
        <div class="field"><label>Nombre <span class="muted tsm">(opcional)</span></label><input name="nombre" placeholder="Nombre y apellidos" maxlength="100" oninput="capitalizar(this)"></div>
      </div>
      <div class="field"><label>Motivo *</label><input name="motivo" placeholder="Ej: No dejar pasar, llamar al administrador" maxlength="200" required></div>
      <div class="fa"><button type="submit" class="btn btn-primary">+ Agregar</button></div>
    </form>
  </div>
</div>
<div class="card">
  <div class="ch"><span class="ct">Lista de alertas</span><span class="badge bgr"><?= count($alertas) ?></span></div>
  <div class="cb-np"><div class="tw"><table>
    <thead><tr><th>Tipo</th><th>Placa / CI</th><th>Nombre</th><th>Motivo</th><th>Estado</th><th>Creada</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php if(empty($alertas)): ?>
        <tr><td colspan="7"><div class="empty"><div class="empty-i">✓</div><div class="empty-t">Sin alertas registradas</div></div></td></tr>
      <?php else: foreach($alertas as $a): ?>
        <tr>
          <td><?= $a['tipo']==='placa'?'Placa':'Cédula' ?></td>
          <td><strong class="mono"><?= htmlspecialchars($a['valor']) ?></strong></td>
          <td><?= htmlspecialchars($a['nombre']?:'—') ?></td>
          <td><?= htmlspecialchars($a['motivo']) ?></td>
          <td><?= $a['activo']==1?'<span class="badge br"><span class="bdot"></span>Activa</span>':'<span class="badge bgr">Inactiva</span>' ?></td>
          <td class="muted tsm"><?= date('d/m/Y',strtotime($a['creado_en'])) ?> · <?= htmlspecialchars($a['autor']??'—') ?></td>
          <td><div style="display:flex;gap:6px;flex-wrap:wrap">
            <form method="POST" action="<?= APP_URL ?>/alertas/toggle">
              <input type="hidden" name="id" value="<?= $a['id'] ?>">
              <button type="submit" class="btn btn-sm"><?= $a['activo']==1?'Desactivar':'Activar' ?></button>
            </form>
            <form method="POST" action="<?= APP_URL ?>/alertas/eliminar" onsubmit="return confirm(<?= $this->js('¿Eliminar la alerta de '.$a['valor'].'?') ?>)">
              <input type="hidden" name="id" value="<?= $a['id'] ?>">
              <button type="submit" class="btn btn-red btn-sm">✕ Eliminar</button>
            </form>
          </div></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
</div>
