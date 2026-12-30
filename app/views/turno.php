<?php $pageTitle='Cambio de turno — '.APP_NAME; $pageSlug='turno'; $f=fn($x)=>date('d/m/Y H:i',strtotime($x)); ?>
<div class="ph"><h1>Cambio de turno</h1><p>Entrega la portería con sus novedades al siguiente guardia</p></div>
<?php if(!empty($success)): ?><div class="alert al-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if(!empty($error)):   ?><div class="alert al-err">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if($pendientes): ?>
<div class="card" id="por-recibir" style="margin-bottom:16px;border-color:var(--accent)">
  <div class="ch"><span class="ct">📋 Turno por recibir</span></div>
  <div class="cb">
    <?php foreach($pendientes as $i=>$t): $res=json_decode($t['resumen'],true); ?>
      <div class="turno-bloque">
        <p><strong><?= htmlspecialchars($t['entrega_nombre']) ?></strong> entregó el <?= $f($t['entregado_en']) ?></p>
        <div class="turno-nov"><?= nl2br(htmlspecialchars($t['novedades'])) ?></div>
        <?php if($i===0) require __DIR__.'/partials/turno_resumen.php'; ?>
      </div>
    <?php endforeach; ?>
    <form method="POST" action="<?= APP_URL ?>/turno/recibir" class="fa">
      <input type="hidden" name="id" value="<?= $pendientes[0]['id'] ?>">
      <button type="submit" class="btn btn-primary">✓ Recibí el turno</button>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if($ultimo&&!$ultimo['recibido_en']&&(int)$ultimo['entregado_por']===(int)$user['id']): ?>
  <div class="alert al-aviso">⏳ Entregaste el turno el <?= $f($ultimo['entregado_en']) ?>. Falta que el siguiente guardia lo reciba con su usuario.</div>
<?php endif; ?>

<?php if($resumen!==null): ?>
<div class="card" style="margin-bottom:16px">
  <div class="ch"><span class="ct">Entregar turno</span><span class="muted tsm">Desde <?= $f($desde) ?></span></div>
  <div class="cb">
    <?php $res=$resumen; require __DIR__.'/partials/turno_resumen.php'; ?>
    <form method="POST" action="<?= APP_URL ?>/turno/entregar" onsubmit="return confirm('¿Entregar el turno ahora? Después no se puede editar.')">
      <div class="field" style="margin-top:14px"><label>Novedades para el siguiente guardia</label>
        <textarea name="novedades" rows="4" maxlength="2000" placeholder="Ej: Se quemó el foco del portón. La casa 12 espera un paquete a las 8. (Si lo dejas vacío, se guarda: Sin novedades)"></textarea></div>
      <div class="fa"><button type="submit" class="btn btn-primary">Entregar turno</button></div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if(Auth::isAdmin()&&$resumen!==null): ?>
<div class="card" id="entregas">
  <div class="ch"><span class="ct">Entregas anteriores</span></div>
  <div class="cb-np"><div class="tw"><table>
    <thead><tr><th>Entregó</th><th>Recibió</th><th>Novedades y resumen</th></tr></thead>
    <tbody>
      <?php if(empty($historial)): ?>
        <tr><td colspan="3"><div class="empty"><div class="empty-i">📋</div><div class="empty-t">Todavía no hay entregas</div></div></td></tr>
      <?php else: foreach($historial as $t): $res=json_decode($t['resumen'],true); ?>
        <tr>
          <td><strong><?= htmlspecialchars($t['entrega_nombre']) ?></strong><br><span class="mono tsm muted"><?= $f($t['entregado_en']) ?></span></td>
          <td><?php if($t['recibido_en']): ?><strong><?= htmlspecialchars($t['recibe_nombre']) ?></strong><br><span class="mono tsm muted"><?= $f($t['recibido_en']) ?></span><?php else: ?><span class="badge ba">Sin recibir</span><?php endif; ?></td>
          <td><div><?= nl2br(htmlspecialchars($t['novedades'])) ?>
            <details class="turno-det"><summary>Ver resumen (desde <?= $f($t['desde']) ?>)</summary><?php require __DIR__.'/partials/turno_resumen.php'; ?></details></div></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
  <?php if($paginas>1): ?>
  <div class="pag-wrap">
    <div class="pag-info">Página <?= $pag ?> de <?= $paginas ?></div>
    <div style="display:flex;gap:8px">
      <?php if($pag>1): ?><a class="btn btn-sm" href="<?= APP_URL ?>/turno?pag=<?= $pag-1 ?>#entregas">← Anterior</a><?php endif; ?>
      <?php if($pag<$paginas): ?><a class="btn btn-sm" href="<?= APP_URL ?>/turno?pag=<?= $pag+1 ?>#entregas">Siguiente →</a><?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>
