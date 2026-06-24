<?php $pageTitle = 'Viviendas — ' . APP_NAME;
$pageSlug = 'viviendas'; ?>
<div class="ph">
  <h1>Gestión de viviendas</h1>
  <p><?= URB_NOMBRE ?></p>
</div>
<?php if (!empty($success)): ?>
  <div class="alert al-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="alert al-err">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

<!-- Agregar -->
<div class="card" style="margin-bottom:16px">
  <div class="ch"><span class="ct">Agregar vivienda</span></div>
  <div class="cb">
    <form method="POST" action="<?= APP_URL ?>/viviendas/crear">
      <div class="g3">
        <div class="field">
          <label>Número de casa *</label>
          <input name="numero" placeholder="Ej: 13-A" oninput="this.value=this.value.toUpperCase()" required>
        </div>

        <div class="field">
          <label>Propietario</label>
          <input name="propietario" placeholder="Nombre completo" oninput="capitalizar(this)">
        </div>

        <div class="field">
          <label>Teléfono</label>
          <input name="telefono" placeholder="Ej: 77712345" oninput="soloNumeros(this)">
        </div>
      </div>
      <div class="fa"><button type="submit" class="btn btn-primary">+ Agregar</button></div>
    </form>
  </div>
</div>

<!-- Modal editar -->
<div class="modal-overlay" id="modal-edit-viv" style="display:none">
  <div class="modal-box">
    <div class="modal-head">
      <span class="modal-title">Editar vivienda</span>
      <button class="modal-close" onclick="closeModal('modal-edit-viv')">✕</button>
    </div>
    <div class="modal-body">
      <form method="POST" action="<?= APP_URL ?>/viviendas/editar">
        <input type="hidden" name="id" id="ev-id">
        <div class="field"><label>Número de casa</label>
          <input id="ev-num" readonly style="opacity:.6;cursor:not-allowed">
        </div>
        <div class="field">
          <label>Propietario</label>
          <input name="propietario" id="ev-prop" placeholder="Nombre completo" oninput="capitalizar(this)">
        </div>

        <div class="field">
          <label>Teléfono</label>
          <input name="telefono" id="ev-tel" placeholder="77712345" oninput="soloNumeros(this)">
        </div>
        <div class="fa">
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
          <button type="button" class="btn" onclick="closeModal('modal-edit-viv')">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Tabla -->
<div class="card">
  <div class="ch"><span class="ct">Viviendas registradas</span><span class="badge bgr"><?= count($viviendas) ?>
      casas</span></div>
  <div class="cb-np">
    <div class="tw">
      <table>
        <thead>
          <tr>
            <th>N° Casa</th>
            <th>Propietario</th>
            <th>Teléfono</th>
            <th>Total ingresos</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($viviendas)): ?>
            <tr>
              <td colspan="5">
                <div class="empty">
                  <div class="empty-i">🏠</div>
                  <div class="empty-t">Sin viviendas registradas</div>
                </div>
              </td>
            </tr>
          <?php else:
            foreach ($viviendas as $v): ?>
              <tr>
                <td><strong class="mono"><?= htmlspecialchars($v['numero']) ?></strong></td>
                <td><?= htmlspecialchars($v['propietario'] ?? '—') ?></td>
                <td class="mono tsm"><?= htmlspecialchars($v['telefono'] ?? '—') ?></td>
                <td><span class="badge bb"><?= $v['total_ingresos'] ?></span></td>
                <td>
                  <div style="display:flex;gap:6px">
                    <button class="btn btn-sm btn-amber"
                      onclick="openEditViv(<?= $v['id'] ?>,'<?= htmlspecialchars($v['numero'], ENT_QUOTES) ?>','<?= htmlspecialchars($v['propietario'] ?? '', ENT_QUOTES) ?>','<?= htmlspecialchars($v['telefono'] ?? '', ENT_QUOTES) ?>')">
                      ✎ Editar
                    </button>
                    <form method="POST" action="<?= APP_URL ?>/viviendas/eliminar" id="dviv<?= $v['id'] ?>">
                      <input type="hidden" name="id" value="<?= $v['id'] ?>">
                      <button type="button" class="btn btn-red btn-sm"
                        onclick="if(confirm('¿Eliminar casa <?= htmlspecialchars($v['numero'], ENT_QUOTES) ?>?'))document.getElementById('dviv<?= $v['id'] ?>').submit()">
                        ✕ Eliminar
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  function capitalizar(input) {
    input.value = input.value
      .toLowerCase()
      .replace(/\b\w/g, letra => letra.toUpperCase());
  }

  function soloNumeros(input) {
    input.value = input.value.replace(/[^0-9]/g, '');
  }

  function openEditViv(id, num, prop, tel) {
    document.getElementById('ev-id').value = id;
    document.getElementById('ev-num').value = num;
    document.getElementById('ev-prop').value = prop;
    document.getElementById('ev-tel').value = tel;
    openModal('modal-edit-viv');
  }
</script>
