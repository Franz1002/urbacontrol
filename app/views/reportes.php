<?php
$pageTitle='Reportes — '.APP_NAME; $pageSlug='reportes';
$extraJs='
<script src="'.APP_URL.'/assets/js/xlsx.full.min.js"></script>
<script src="'.APP_URL.'/assets/js/jspdf.umd.min.js"></script>
<script src="'.APP_URL.'/assets/js/jspdf.plugin.autotable.min.js"></script>
<script src="'.APP_URL.'/assets/js/reportes.js?v=3"></script>
<script>document.addEventListener("DOMContentLoaded",rInit);</script>
';
?>
<div class="ph"><h1>Reportes</h1><p><?= URB_NOMBRE ?> — consulta, filtra y exporta</p></div>

<!-- KPIs -->
<div class="metrics">
  <div class="metric m-blue"><div class="ml">Total histórico</div><div class="mv"><?= $totalTaxi+$totalPie ?></div><div class="ms">todos los registros</div></div>
  <div class="metric m-amber"><div class="ml">Total taxi</div><div class="mv"><?= $totalTaxi ?></div><div class="ms">vehículos registrados</div></div>
  <div class="metric m-green"><div class="ml">Total a pie</div><div class="mv"><?= $totalPie ?></div><div class="ms">visitantes registrados</div></div>
  <div class="metric m-red"><div class="ml">Hoy</div><div class="mv"><?= $hoyTaxi+$hoyPie ?></div><div class="ms">registros del día</div></div>
</div>

<!-- Filtros -->
<div class="card" style="margin-bottom:16px">
  <div class="ch"><span class="ct">Filtros</span><button class="btn btn-sm" onclick="rLimpiar()">✕ Limpiar</button></div>
  <div class="cb">
    <div class="g3" style="margin-bottom:12px">
      <div class="field"><label>Casa</label>
        <select id="r-casa" onchange="rBuscar()">
          <option value="">Todas las casas</option>
          <?php foreach($casas as $c): ?>
            <option value="<?= htmlspecialchars($c['numero']) ?>"><?= htmlspecialchars($c['numero']) ?> — <?= htmlspecialchars($c['propietario']??'') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Nombre / Conductor</label>
        <input id="r-nombre" placeholder="Buscar por nombre..." oninput="rBuscarDelay()">
      </div>
      <div class="field"><label>Placa</label>
        <input id="r-placa" placeholder="Ej: 1234 ABC" oninput="this.value=this.value.toUpperCase();rBuscarDelay()">
      </div>
    </div>
    <div class="g4">
      <div class="field"><label>Cédula</label><input id="r-ci" placeholder="CI" oninput="rBuscarDelay()"></div>
      <div class="field"><label>Tipo</label>
        <select id="r-tipo" onchange="rBuscar()">
          <option value="">Todos</option><option value="taxi">Taxi</option><option value="pie">A pie</option>
        </select>
      </div>
      <div class="field"><label>Estado</label>
        <select id="r-estado" onchange="rBuscar()">
          <option value="">Todos</option><option value="1">Dentro</option><option value="0">Finalizado</option>
        </select>
      </div>
      <div class="field"><label>Fecha desde</label><input type="date" id="r-desde" onchange="rBuscar()"></div>
    </div>
    <div style="max-width:220px;margin-top:4px">
      <div class="field"><label>Fecha hasta</label><input type="date" id="r-hasta" onchange="rBuscar()"></div>
    </div>
  </div>
</div>

<!-- DataTable -->
<div class="card">
  <div class="ch">
    <div style="display:flex;align-items:center;gap:10px">
      <span class="ct">Resultados</span>
      <span class="badge bgr" id="r-cnt">—</span>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
      <input id="r-dt-q" style="padding:5px 10px;font-size:12px;background:var(--bg);border:1px solid var(--border);border-radius:var(--r);color:var(--text);width:180px" placeholder="Filtrar tabla..." oninput="rDtFilter(this.value)">
      <button class="btn btn-sm btn-green" onclick="rExportExcel()">⬇ Excel</button>
      <button class="btn btn-sm btn-red"   onclick="rExportPDF()">⬇ PDF</button>
      <button class="btn btn-sm"           onclick="rExportCSV()">⬇ CSV</button>
    </div>
  </div>
  <div class="cb-np"><div class="tw"><table>
    <thead>
      <tr>
        <th style="width:38px">#</th>
        <th class="sortable" data-col="hora_ingreso" onclick="rSort('hora_ingreso')">Fecha / Hora <span class="sort-arrow"> ↓</span></th>
        <th class="sortable" data-col="tipo"         onclick="rSort('tipo')">Tipo <span class="sort-arrow"></span></th>
        <th class="sortable" data-col="casa"         onclick="rSort('casa')">Casa <span class="sort-arrow"></span></th>
        <th class="sortable" data-col="nombre"       onclick="rSort('nombre')">Persona / Conductor <span class="sort-arrow"></span></th>
        <th>CI</th>
        <th class="sortable" data-col="placa"        onclick="rSort('placa')">Placa <span class="sort-arrow"></span></th>
        <th>Motivo</th>
        <th class="sortable" data-col="hora_salida"  onclick="rSort('hora_salida')">Hora Salida <span class="sort-arrow"></span></th>
        <th class="sortable" data-col="activo"       onclick="rSort('activo')">Estado <span class="sort-arrow"></span></th>
      </tr>
    </thead>
    <tbody id="tb-rep-dt">
      <tr class="loading-row"><td colspan="10"><div class="spin"></div></td></tr>
    </tbody>
  </table></div></div>
  <!-- Paginación -->
  <div class="pag-wrap" id="r-pag-wrap" style="display:none">
    <div class="pag-info" id="r-pag-info">—</div>
    <div class="pag-btns" id="r-pag-btns"></div>
    <div class="pag-size" style="display:flex;align-items:center;gap:8px">
      <span style="font-size:12px;color:var(--text2);font-family:var(--mono)">Filas:</span>
      <select onchange="rSetPerPage(this.value)">
        <option value="25">25</option><option value="50">50</option>
        <option value="100">100</option><option value="999999">Todos</option>
      </select>
    </div>
  </div>
</div>

<!-- Top casas -->
<div class="card">
  <div class="ch"><span class="ct">Top casas con más ingresos</span></div>
  <div class="cb-np"><div class="tw"><table>
    <thead><tr><th>#</th><th>Casa</th><th>Propietario</th><th>Total</th><th>Taxi</th><th>A pie</th><th>% del total</th></tr></thead>
    <tbody>
      <?php $totalG=array_sum(array_column($topCasas,'total'))?:1; ?>
      <?php if(empty($topCasas)): ?>
        <tr><td colspan="7"><div class="empty empty-t">Sin datos</div></td></tr>
      <?php else: foreach($topCasas as $i=>$r):
        $pct=round($r['total']/$totalG*100); ?>
        <tr>
          <td class="mono muted"><?= $i+1 ?></td>
          <td><strong class="mono"><?= htmlspecialchars($r['casa']) ?></strong></td>
          <td class="muted"><?= htmlspecialchars($r['propietario']??'—') ?></td>
          <td><span class="badge bb"><?= $r['total'] ?></span></td>
          <td class="muted"><?= $r['taxi'] ?></td>
          <td class="muted"><?= $r['pie'] ?></td>
          <td style="min-width:140px">
            <div class="progress-wrap">
              <div class="progress-bar"><div class="progress-bar-fill" style="width:<?= $pct ?>%"></div></div>
              <span class="progress-pct"><?= $pct ?>%</span>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table></div></div>
</div>
