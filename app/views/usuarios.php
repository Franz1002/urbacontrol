<?php $pageTitle = 'Usuarios — ' . APP_NAME;
$pageSlug = 'usuarios';
$cuId = Auth::user()['id']; ?>
<div class="ph">
  <h1>Gestión de usuarios</h1>
  <p>Guardias y administradores del sistema</p>
</div>
<?php if (!empty($success)): ?>
  <div class="alert al-ok">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="alert al-err">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

<!-- Crear -->
<div class="card" style="margin-bottom:16px">
  <div class="ch"><span class="ct">Crear nuevo usuario</span></div>
  <div class="cb">
    <form method="POST" action="<?= APP_URL ?>/usuarios/crear">
      <div class="g4">
        <div class="field"><label>Nombre completo *</label><input name="nombre" placeholder="Nombre y apellidos"
            oninput="capitalizar(this)" required></div>
        <div class="field"><label>Usuario *</label><input name="usuario" placeholder="usuario" required></div>
        <div class="field"><label>Contraseña *</label><input type="password" name="password"
            placeholder="Mín. 4 caracteres" required></div>
        <div class="field"><label>Rol *</label>
          <select name="rol">
            <option value="guardia">Guardia</option>
            <option value="admin">Administrador</option>
          </select>
        </div>
      </div>
      <div class="fa"><button type="submit" class="btn btn-primary">+ Crear usuario</button></div>
    </form>
  </div>
</div>

<!-- Modal cambiar contraseña -->
<div class="modal-overlay" id="modal-pass" style="display:none">
  <div class="modal-box modal-sm">
    <div class="modal-head">
      <span class="modal-title">Cambiar contraseña</span>
      <button class="modal-close" onclick="closeModal('modal-pass')">✕</button>
    </div>
    <div class="modal-body">
      <p style="font-size:13px;color:var(--text2);margin-bottom:14px">Usuario: <strong id="pass-nombre"></strong></p>
      <form method="POST" action="<?= APP_URL ?>/usuarios/password">
        <input type="hidden" name="id" id="pass-id">
        <div class="field"><label>Nueva contraseña *</label><input type="password" name="password"
            placeholder="Mín. 4 caracteres" required></div>
        <div class="fa">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn" onclick="closeModal('modal-pass')">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal editar usuario -->
<div class="modal-overlay" id="modal-edit-usr" style="display:none">
  <div class="modal-box">
    <div class="modal-head">
      <span class="modal-title">Editar usuario</span>
      <button class="modal-close" onclick="closeModal('modal-edit-usr')">✕</button>
    </div>
    <div class="modal-body">
      <form method="POST" action="<?= APP_URL ?>/usuarios/editar">
        <input type="hidden" name="id" id="eu-id">
        <div class="g2">
          <div class="field"><label>Nombre completo *</label><input name="nombre" id="eu-nombre"
              oninput="capitalizar(this)" required></div>
          <div class="field"><label>Rol</label>
            <select name="rol" id="eu-rol">
              <option value="guardia">Guardia</option>
              <option value="admin">Administrador</option>
            </select>
          </div>
        </div>
        <div class="fa">
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
          <button type="button" class="btn" onclick="closeModal('modal-edit-usr')">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Tabla -->
<div class="card">
  <div class="ch"><span class="ct">Usuarios del sistema</span><span class="badge bgr"><?= count($usuarios) ?>
      usuarios</span></div>
  <div class="cb-np">
    <div class="tw">
      <table>
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Creado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($usuarios as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['nombre']) ?></td>
              <td class="mono"><?= htmlspecialchars($u['usuario']) ?></td>
              <td>
                <?= $u['rol'] === 'admin' ? '<span class="badge bb">Admin</span>' : '<span class="badge bg">Guardia</span>' ?>
              </td>
              <td>
                <?= $u['activo'] == 1 ? '<span class="badge bg"><span class="bdot"></span>Activo</span>' : '<span class="badge br"><span class="bdot"></span>Inactivo</span>' ?>
              </td>
              <td class="muted tsm"><?= date('d/m/Y', strtotime($u['creado_en'])) ?></td>
              <td>
                <div style="display:flex;gap:5px;flex-wrap:wrap">
                  <button class="btn btn-sm btn-amber"
                    onclick="openEditUsr(<?= $u['id'] ?>,'<?= htmlspecialchars($u['nombre'], ENT_QUOTES) ?>','<?= $u['rol'] ?>')">
                    ✎ Editar
                  </button>
                  <button class="btn btn-sm"
                    onclick="openPassModal(<?= $u['id'] ?>,'<?= htmlspecialchars($u['nombre'], ENT_QUOTES) ?>')">
                    🔑 Contraseña
                  </button>
                  <?php if ($u['id'] !== $cuId): ?>
                    <form method="POST" action="<?= APP_URL ?>/usuarios/toggle" style="display:inline">
                      <input type="hidden" name="id" value="<?= $u['id'] ?>">
                      <button type="submit" class="btn btn-sm"><?= $u['activo'] == 1 ? 'Desactivar' : 'Activar' ?></button>
                    </form>
                    <form method="POST" action="<?= APP_URL ?>/usuarios/eliminar" id="dusr<?= $u['id'] ?>"
                      style="display:inline">
                      <input type="hidden" name="id" value="<?= $u['id'] ?>">
                      <button type="button" class="btn btn-red btn-sm"
                        onclick="if(confirm('¿Eliminar al usuario <?= htmlspecialchars($u['nombre'], ENT_QUOTES) ?>?'))document.getElementById('dusr<?= $u['id'] ?>').submit()">
                        ✕ Eliminar
                      </button>
                    </form>
                  <?php else: ?>
                    <span class="muted tsm" style="align-self:center;font-size:11px">(tu cuenta)</span>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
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

  function openPassModal(id, nombre) {
    document.getElementById('pass-id').value = id;
    document.getElementById('pass-nombre').textContent = nombre;
    openModal('modal-pass');
  }

  function openEditUsr(id, nombre, rol) {
    document.getElementById('eu-id').value = id;
    document.getElementById('eu-nombre').value = nombre;
    document.getElementById('eu-rol').value = rol;
    openModal('modal-edit-usr');
  }
</script>