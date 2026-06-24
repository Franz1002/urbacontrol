<?php $pageTitle = 'Buscar — ' . APP_NAME;
$pageSlug = 'buscar'; ?>
<div class="ph">
  <h1>Búsqueda avanzada</h1>
  <p>Busca por cualquier campo en todos los registros</p>
</div>
<form method="GET" action="<?= APP_URL ?>/buscar">
  <div class="card">
    <div class="ch"><span class="ct">Parámetros de búsqueda</span></div>
    <div class="cb">
      <div class="g2">
        <div class="field"><label>Casa</label>
          <select name="casa">
            <option value="">Todas las casas</option>
            <?php foreach ($casas as $c): ?>
              <option value="<?= $c['numero'] ?>" <?= $f['casa'] === $c['numero'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['numero']) ?> — <?= htmlspecialchars($c['propietario'] ?? '') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field"><label>Nombre / Conductor</label>
          <input name="nombre" placeholder="Nombre o apellido" value="<?= htmlspecialchars($f['nombre']) ?>">
        </div>
        <div class="field"><label>Placa del vehículo</label>
          <input name="placa" placeholder="Ej: 1234 ABC" value="<?= htmlspecialchars($f['placa']) ?>" style="text-transform:uppercase">
        </div>
        <div class="field"><label>Cédula de identidad</label>
          <input name="ci" placeholder="Número de CI" value="<?= htmlspecialchars($f['ci']) ?>">
        </div>
        <div class="field"><label>Fecha desde</label>
          <input type="date" name="desde" value="<?= htmlspecialchars($f['desde']) ?>">
        </div>
        <div class="field"><label>Fecha hasta</label>
          <input type="date" name="hasta" value="<?= htmlspecialchars($f['hasta']) ?>">
        </div>
      </div>
      <div class="fa">
        <button type="submit" class="btn btn-primary">⌕ Buscar</button>
        <a href="<?= APP_URL ?>/buscar" class="btn">✕ Limpiar</a>
      </div>
    </div>
  </div>
</form>

<?php if ($buscado): ?>
  <div class="card">
    <div class="ch">
      <span class="ct">Resultados</span>
      <span class="badge bgr"><?= count($registros) ?> resultado(s)</span>
    </div>
    <div class="cb-np">
      <div class="tw">
        <table>
          <thead>
            <tr>
              <th>Fecha/Hora</th>
              <th>Tipo</th>
              <th>Casa</th>
              <th>Persona</th>
              <th>CI</th>
              <th>Placa</th>
              <th>Motivo</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($registros)): ?>
              <tr>
                <td colspan="8">
                  <div class="empty">
                    <div class="empty-i">🔍</div>
                    <div class="empty-t">No se encontraron registros</div>
                  </div>
                </td>
              </tr>
              <?php else: foreach ($registros as $r):
                $esTaxi = $r['tipo'] === 'taxi';
                $motivo = $esTaxi ? ($r['motivo'] === 'dejar_pasajero' ? 'Dejar pasajero' : 'Recoger pasajero') : ($r['motivo'] ?? '—');
              ?>
                <tr>
                  <td class="mono tsm"><?= date('d/m/Y H:i', strtotime($r['hora_ingreso'])) ?></td>
                  <td><?= $esTaxi ? '<span class="badge ba"><span class="bdot"></span>Taxi</span>' : '<span class="badge bb"><span class="bdot"></span>A pie</span>' ?></td>
                  <td><strong><?= htmlspecialchars($r['casa']) ?></strong></td>
                  <td><?= htmlspecialchars($r['nombre']) ?></td>
                  <td class="mono tsm"><?= htmlspecialchars($r['ci'] ?? '—') ?></td>
                  <td class="mono tsm"><?= htmlspecialchars($r['placa'] ?? '—') ?></td>
                  <td class="muted tsm"><?= htmlspecialchars($motivo) ?></td>
                  <td><?= $r['activo'] == 1 ? '<span class="badge bg"><span class="bdot"></span>Dentro</span>' : '<span class="badge bgr">Salió</span>' ?></td>
                </tr>
            <?php endforeach;
            endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php endif; ?>