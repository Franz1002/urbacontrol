<?php /* Resumen de un turno. Espera $res = Turno::resumen() */ $fh=fn($x)=>date('d/m H:i',strtotime($x));
$cn=fn(int $n,string $uno,string $varios)=>"<strong>$n</strong> ".($n===1?$uno:$varios); ?>
<div class="turno-nums">
  <span><?= $cn($res['taxi']+$res['pie'],'ingreso','ingresos') ?> (<?= $res['taxi'] ?> taxi, <?= $res['pie'] ?> a pie)</span>
  <span><?= $cn($res['salidas'],'salida','salidas') ?></span>
  <span><strong><?= count($res['dentro']) ?></strong> dentro</span>
  <span><?= $cn(count($res['visitas']),'visita','visitas') ?> por llegar</span>
</div>
<?php if($res['alertados']): ?>
  <div class="turno-t" style="color:var(--red)">⚠ Ingresos alertados</div>
  <ul class="turno-l"><?php foreach($res['alertados'] as $x): ?>
    <li><?= $fh($x['hora']) ?> · <strong><?= htmlspecialchars($x['quien']) ?></strong> → casa <?= htmlspecialchars($x['casa']) ?> · <?= htmlspecialchars($x['motivo']) ?></li>
  <?php endforeach; ?></ul>
<?php endif; ?>
<?php if($res['dentro']): ?>
  <div class="turno-t">Siguen dentro</div>
  <ul class="turno-l"><?php foreach($res['dentro'] as $x): ?>
    <li<?= $x['larga']?' style="color:var(--amber)"':'' ?>><?= $x['larga']?'⏱ ':'' ?><?= $fh($x['hora']) ?> · casa <strong><?= htmlspecialchars($x['casa']) ?></strong> · <?= $x['tipo']==='taxi'?'Taxi':'A pie' ?> <?= htmlspecialchars(implode(' · ',array_filter([$x['placa'],$x['nombre']]))?:'sin datos') ?></li>
  <?php endforeach; ?></ul>
<?php endif; ?>
<?php if($res['visitas']): ?>
  <div class="turno-t">Visitas autorizadas que no llegaron todavía</div>
  <ul class="turno-l"><?php foreach($res['visitas'] as $x): ?>
    <li>Casa <strong><?= htmlspecialchars($x['casa']) ?></strong> · <?= htmlspecialchars($x['nombre']) ?> · autorizó <?= htmlspecialchars($x['autorizo']) ?><?= $x['nota']?' · '.htmlspecialchars($x['nota']):'' ?></li>
  <?php endforeach; ?></ul>
<?php endif; ?>
