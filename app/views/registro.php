<?php
$pageTitle = 'Registrar — ' . APP_NAME;
$pageSlug = 'registro';
$extraJs = '<script src="' . APP_URL . '/assets/js/autocomplete.js"></script>';
?>
<div class="ph">
  <h1>Registrar ingreso</h1>
  <p>Selecciona el tipo de acceso</p>
</div>
<?php if (!empty($success)): ?>
  <div class="alert al-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="alert al-err">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="tabs">
  <a href="<?= APP_URL ?>/registro?tipo=taxi" class="tab <?= $tipo === 'taxi' ? 'active' : '' ?>">🚕 En taxi</a>
  <a href="<?= APP_URL ?>/registro?tipo=pie" class="tab <?= $tipo === 'pie' ? 'active' : '' ?>">🚶 A pie</a>
</div>
<?php if ($tipo === 'taxi'): ?>
  <form method="POST" action="<?= APP_URL ?>/registro/taxi">
    <div class="card">
      <div class="ch"><span class="ct">Vehículo y conductor</span></div>
      <div class="cb">
        <div class="fsec">
          <div class="fst">Vehículo</div>
          <div class="g3">
            <div class="field">
              <label>Placa * <span id="t-ac-badge" class="ac-badge">✓ Autorellenado</span></label>
              <div class="ac-wrap">
                <input id="t-placa" name="placa" placeholder="Escribe la placa..." autocomplete="off" required
                  oninput="this.value=this.value.toUpperCase();acPlacaInput(this.value)" onkeydown="acTaxiKeydown(event)">
                <div class="ac-dropdown" id="ac-taxi"></div>
              </div>
            </div>
            <div class="field"><label>Color *</label><input id="t-color" name="color" placeholder="Ej: Blanco"
                oninput="capitalizar(this); markEdited('t-color')" required></div>
            <div class="field"><label>Casa de destino *</label>
              <select name="numero_casa" id="t-casa" required>
                <option value="">— Seleccionar —</option>
                <?php foreach ($casas as $c): ?>
                  <option value="<?= htmlspecialchars($c['numero']) ?>"><?= htmlspecialchars($c['numero']) ?> —
                    <?= htmlspecialchars($c['propietario'] ?? '') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="fsec">
          <div class="fst">Conductor</div>
          <div class="g2">
            <div class="field"><label>Nombre completo *</label><input id="t-nombre-conductor" name="nombre_conductor"
                placeholder="Nombre y apellidos" oninput="capitalizar(this); markEdited('t-nombre-conductor')" required>
            </div>
            <div class="field"><label>Cédula de identidad *</label><input id="t-cedula" name="cedula"
                placeholder="7845123" oninput="markEdited('t-cedula')" required></div>
          </div>
        </div>
        <div class="fsec">
          <div class="fst">Motivo</div>
          <div class="g2">
            <div class="field"><label>Motivo *</label>
              <select name="motivo" required>
                <option value="">— Seleccionar —</option>
                <option value="dejar_pasajero">Dejar pasajero</option>
                <option value="recoger_pasajero">Recoger pasajero</option>
              </select>
            </div>
            <div class="field"><label>Observaciones</label><input name="observaciones" placeholder="Opcional"></div>
          </div>
        </div>
        <div class="fa">
          <button type="submit" class="btn btn-primary">✓ Registrar ingreso en taxi</button>
          <a href="<?= APP_URL ?>/registro?tipo=taxi" class="btn">Limpiar</a>
        </div>
      </div>
    </div>
  </form>
<?php else: ?>
  <form method="POST" action="<?= APP_URL ?>/registro/pie">
    <div class="card">
      <div class="ch"><span class="ct">Datos del visitante</span></div>
      <div class="cb">
        <div class="fsec">
          <div class="fst">Identificación</div>
          <div class="g3">
            <div class="field">
              <label>Nombre completo * <span id="p-ac-badge" class="ac-badge">✓ Autorellenado</span></label>
              <div class="ac-wrap">
                <input id="p-nombre-visitante" name="nombre_visitante" placeholder="Escribe el nombre..."
                  autocomplete="off" required oninput="capitalizar(this); acPieInput('nombre',this.value)"
                  onkeydown="acPieKeydown(event,'nombre')">
                <div class="ac-dropdown" id="ac-pie-nom"></div>
              </div>
            </div>
            <div class="field"><label>Cédula de identidad</label>
              <div class="ac-wrap">
                <input id="p-cedula" name="cedula" placeholder="Opcional" autocomplete="off"
                  oninput="acPieInput('ci',this.value)" onkeydown="acPieKeydown(event,'ci')">
                <div class="ac-dropdown" id="ac-pie-ci"></div>
              </div>
            </div>
            <div class="field"><label>Casa visitada *</label>
              <select name="numero_casa" id="p-casa" required>
                <option value="">— Seleccionar —</option>
                <?php foreach ($casas as $c): ?>
                  <option value="<?= htmlspecialchars($c['numero']) ?>"><?= htmlspecialchars($c['numero']) ?> —
                    <?= htmlspecialchars($c['propietario'] ?? '') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="fsec">
          <div class="fst">Visita</div>
          <div class="g2">
            <div class="field"><label>Motivo de visita</label>
              <select id="p-motivo" name="motivo_visita">
                <option value="">— Seleccionar —</option>
                <option>Visita familiar</option>
                <option>Entrega de encomienda</option>
                <option>Trabajo / servicio</option>
                <option>Visita de negocios</option>
                <option>Otro</option>
              </select>
            </div>
            <div class="field"><label>Autorizado por</label>
              <input id="p-autorizado-por" name="autorizado_por" placeholder="Nombre del residente"
                oninput="capitalizar(this); markEdited('p-autorizado-por')">
            </div>
          </div>
          <div class="field" style="margin-top:4px"><label>Observaciones</label><textarea name="observaciones"
              placeholder="Información adicional..."></textarea></div>
        </div>
        <div class="fa">
          <button type="submit" class="btn btn-primary">✓ Registrar ingreso a pie</button>
          <a href="<?= APP_URL ?>/registro?tipo=pie" class="btn">Limpiar</a>
        </div>
      </div>
    </div>
  </form>



<?php endif; ?>
  <script>
    function capitalizar(input) {
      input.value = input.value
        .toLowerCase()
        .replace(/\b\w/g, letra => letra.toUpperCase());
    }
  </script>