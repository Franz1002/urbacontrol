<?php
$pageTitle = 'Registrar — ' . APP_NAME;
$pageSlug = 'registro';
$extraJs = '<script src="' . APP_URL . '/assets/js/autocomplete.js?v=5"></script><script src="' . APP_URL . '/assets/js/alertas.js"></script><script src="' . APP_URL . '/assets/js/visitas.js"></script>';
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
  <form method="POST" action="<?= APP_URL ?>/registro/taxi" onsubmit="return validarCasa('t')">
    <div class="card">
      <div class="ch"><span class="ct">Vehículo y conductor</span></div>
      <div class="cb">
        <div id="t-alerta" class="alert al-err al-fija" role="alert" style="display:none"></div>
        <div class="alert" style="background:var(--blue-bg);border-color:var(--blue-b);color:var(--text2);font-size:12px;margin-bottom:12px;align-items:flex-start">
          <span>💡</span>
          <span>Solo la <strong>casa de destino</strong> es obligatoria. Podés registrar el ingreso al instante y completar los demás datos después, desde <strong>Dentro Ahora</strong>.</span>
        </div>
        <div class="fsec">
          <div class="fst">Vehículo</div>
          <div class="g3">
            <div class="field">
              <label>Placa <span class="muted tsm">(opcional)</span> <span id="t-ac-badge" class="ac-badge">✓ Autorellenado</span></label>
              <div class="ac-wrap">
                <input id="t-placa" name="placa" placeholder="Escribe la placa o cédula..." autocomplete="off"
                  oninput="this.value=this.value.toUpperCase();acPlacaInput('t',this.value)" onkeydown="acTaxiKeydown(event,'t')">
                <div class="ac-dropdown" id="ac-taxi-t"></div>
              </div>
            </div>
            <div class="field"><label>Color <span class="muted tsm">(opcional)</span></label><input id="t-color" name="color" placeholder="Ej: Blanco"
                oninput="capitalizar(this); markEdited('t-color')"></div>
            <div class="field"><label>Casa de destino *</label>
              <div class="ac-wrap">
                <input id="t-casa-buscar" placeholder="Escribe el N° de casa..." autocomplete="off" required
                  oninput="acCasaInput('t',this.value)" onkeydown="acCasaKeydown(event,'t')" onfocus="if(!document.getElementById('t-casa').value)acCasaInput('t',this.value)">
                <input type="hidden" name="numero_casa" id="t-casa">
                <div class="ac-dropdown" id="ac-casa-t"></div>
              </div>
            </div>
          </div>
          <div id="t-contacto" class="contacto" style="display:none"></div>
          <input type="hidden" name="visita_id" id="t-visita">
          <div id="t-visitas" class="visitas" style="display:none"></div>
        </div>
        <div class="fsec">
          <div class="fst">Conductor</div>
          <div class="g3">
            <div class="field"><label>Nombre completo <span class="muted tsm">(opcional)</span></label><input id="t-nombre-conductor" name="nombre_conductor"
                placeholder="Nombre y apellidos" oninput="capitalizar(this); markEdited('t-nombre-conductor')">
            </div>
            <div class="field"><label>Cédula de identidad <span class="muted tsm">(opcional)</span></label><input id="t-cedula" name="cedula"
                placeholder="7845123" oninput="markEdited('t-cedula')"></div>
            <div class="field"><label>Empresa / Radio móvil <span class="muted tsm">(opcional)</span></label>
              <div class="ac-wrap">
                <input id="t-empresa" name="empresa" placeholder="Ej: Dorada, Panamericana..." autocomplete="off"
                  oninput="capitalizar(this); acEmpresaInput('t',this.value)" onkeydown="acEmpresaKeydown(event,'t')">
                <div class="ac-dropdown" id="ac-empresa-t"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="fsec">
          <div class="fst">Motivo</div>
          <div class="g2">
            <div class="field"><label>Motivo <span class="muted tsm">(opcional)</span></label>
              <select name="motivo" id="t-motivo" onchange="hintOtro(this,'t')">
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
            <div class="field"><label>Observaciones</label><input name="observaciones" id="t-observaciones" placeholder="Opcional"></div>
          </div>
        </div>
        <div class="fsec">
          <label class="manual-toggle">
            <input type="checkbox" name="manual" id="t-manual" onchange="toggleManual('t')">
            📝 Es un registro atrasado (anotado antes en el cuaderno)
          </label>
          <div class="g2" id="t-manual-fields" style="display:none;margin-top:10px">
            <div class="field"><label>Fecha y hora de ingreso *</label>
              <input type="datetime-local" name="hora_ingreso_manual" id="t-hi-manual"></div>
            <div class="field"><label>Fecha y hora de salida <span class="muted tsm">(opcional, si ya salió)</span></label>
              <input type="datetime-local" name="hora_salida_manual" id="t-hs-manual"></div>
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
  <form method="POST" action="<?= APP_URL ?>/registro/pie" onsubmit="return validarCasa('p')">
    <div class="card">
      <div class="ch"><span class="ct">Datos del visitante</span></div>
      <div class="cb">
        <div id="p-alerta" class="alert al-err al-fija" role="alert" style="display:none"></div>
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
              <div class="ac-wrap">
                <input id="p-casa-buscar" placeholder="Escribe el N° de casa..." autocomplete="off" required
                  oninput="acCasaInput('p',this.value)" onkeydown="acCasaKeydown(event,'p')" onfocus="if(!document.getElementById('p-casa').value)acCasaInput('p',this.value)">
                <input type="hidden" name="numero_casa" id="p-casa">
                <div class="ac-dropdown" id="ac-casa-p"></div>
              </div>
            </div>
          </div>
          <div id="p-contacto" class="contacto" style="display:none"></div>
          <input type="hidden" name="visita_id" id="p-visita">
          <div id="p-visitas" class="visitas" style="display:none"></div>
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
        <div class="fsec">
          <label class="manual-toggle">
            <input type="checkbox" name="manual" id="p-manual" onchange="toggleManual('p')">
            📝 Es un registro atrasado (anotado antes en el cuaderno)
          </label>
          <div class="g2" id="p-manual-fields" style="display:none;margin-top:10px">
            <div class="field"><label>Fecha y hora de ingreso *</label>
              <input type="datetime-local" name="hora_ingreso_manual" id="p-hi-manual"></div>
            <div class="field"><label>Fecha y hora de salida <span class="muted tsm">(opcional, si ya salió)</span></label>
              <input type="datetime-local" name="hora_salida_manual" id="p-hs-manual"></div>
          </div>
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
    const CASAS = <?= json_encode(array_map(fn($c) => ['numero' => $c['numero'], 'propietario' => $c['propietario'] ?? '', 'telefono' => $c['telefono'] ?? ''], $casas), JSON_HEX_TAG) ?>;
    const URB_NOMBRE = <?= json_encode(URB_NOMBRE, JSON_HEX_TAG) ?>;
    function toggleManual(prefix) {
      const box = document.getElementById(prefix + '-manual');
      const fields = document.getElementById(prefix + '-manual-fields');
      const hi = document.getElementById(prefix + '-hi-manual');
      fields.style.display = box.checked ? 'grid' : 'none';
      hi.required = box.checked;
      if (!box.checked) { hi.value = ''; document.getElementById(prefix + '-hs-manual').value = ''; }
    }
  </script>