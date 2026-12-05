<?php
declare(strict_types=1);
require __DIR__ . '/../plantillas/cabecera.php';
$csrf = AuthControlador::obtenerTokenCsrf();
$editando = $usuarioEditar !== null;
?>
<div class="encabezado-seccion">
  <div>
    <h1>Administración de Usuarios</h1>
    <p class="texto-secundario">Gestione cuentas de colaboradores, perfiles operativos y vigencia de acceso (Ley 21.719).</p>
  </div>
</div>

<?php if (!empty($mensajeExito)): ?>
  <div class="alerta alerta-exito" role="status"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if (!empty($mensajeError)): ?>
  <div class="alerta alerta-error" role="alert"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="tarjeta-panel">
  <h2><?= $editando ? 'Editar Colaborador' : 'Registrar Nuevo Colaborador' ?></h2>

  <form method="POST" action="index.php?ruta=admin_usuarios" class="formulario-vertical" id="form-usuario">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="accion" value="<?= $editando ? 'actualizar' : 'crear' ?>">

    <div class="rejilla-dos-columnas">
      <div class="grupo-campo">
        <label for="run">RUN (sin puntos y con guion) *</label>
        <input type="text" id="run" name="run" maxlength="12" required
               placeholder="Ej. 12345678-K"
               <?= $editando ? 'readonly' : '' ?>
               value="<?= htmlspecialchars($editando ? $usuarioEditar['run'] : '', ENT_QUOTES, 'UTF-8') ?>">
        <small id="feedback-run" class="texto-ayuda" aria-live="polite"></small>
      </div>

      <div class="grupo-campo">
        <label for="nombre_completo">Nombre Completo *</label>
        <input type="text" id="nombre_completo" name="nombre_completo" maxlength="120" required
               placeholder="Ej. Camila Contreras Díaz"
               value="<?= htmlspecialchars($editando ? $usuarioEditar['nombre_completo'] : '', ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>

    <div class="rejilla-tres-columnas">
      <div class="grupo-campo">
        <label for="correo">Correo Electrónico *</label>
        <input type="email" id="correo" name="correo" maxlength="120" required
               placeholder="usuario@desksync.cl"
               value="<?= htmlspecialchars($editando ? $usuarioEditar['correo'] : '', ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="grupo-campo">
        <label for="rol">Perfil Operativo *</label>
        <select id="rol" name="rol" required>
          <?php $rolSel = $editando ? $usuarioEditar['rol'] : 'Solicitante'; ?>
          <?php foreach (['Solicitante', 'Técnico', 'Encargado'] as $r): ?>
            <option value="<?= $r ?>" <?= $rolSel === $r ? 'selected' : '' ?>><?= $r ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="grupo-campo">
        <label for="contrasena"><?= $editando ? 'Nueva Contraseña (opcional)' : 'Contraseña Inicial *' ?></label>
        <input type="password" id="contrasena" name="contrasena" minlength="6"
               placeholder="<?= $editando ? 'Dejar vacío para mantener' : 'Mínimo 6 caracteres' ?>"
               <?= $editando ? '' : 'required' ?>>
      </div>
    </div>

    <div class="acciones-formulario">
      <button type="submit" class="btn btn-primario">
        <?= $editando ? 'Guardar cambios' : 'Registrar usuario' ?>
      </button>
      <?php if ($editando): ?>
        <a href="index.php?ruta=admin_usuarios" class="btn btn-secundario">Cancelar edición</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<section class="tarjeta-panel">
  <h2>Nómina de Usuarios Registrados</h2>
  <div class="contenedor-tabla">
    <table class="tabla-datos">
      <thead>
        <tr>
          <th>RUN</th>
          <th>Nombre Completo</th>
          <th>Correo</th>
          <th>Perfil</th>
          <th>Estado</th>
          <th>Fecha Alta</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u): ?>
          <tr>
            <td><strong><?= htmlspecialchars($u['run'], ENT_QUOTES, 'UTF-8') ?></strong></td>
            <td><?= htmlspecialchars($u['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($u['correo'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($u['rol'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <span class="badge <?= $u['estado'] === 'Activo' ? 'badge-activo' : 'badge-inactivo' ?>">
                <?= htmlspecialchars($u['estado'], ENT_QUOTES, 'UTF-8') ?>
              </span>
            </td>
            <td><?= htmlspecialchars($u['fecha_creacion'], ENT_QUOTES, 'UTF-8') ?></td>
            <td class="celda-acciones">
              <a href="index.php?ruta=admin_usuarios&editar=<?= urlencode($u['run']) ?>" class="btn btn-tabla">Editar</a>

              <?php if ($u['run'] !== $_SESSION['usuario']['run']): ?>
                <form method="POST" action="index.php?ruta=admin_usuarios" class="form-en-linea">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="accion" value="cambiar_estado">
                  <input type="hidden" name="run" value="<?= htmlspecialchars($u['run'], ENT_QUOTES, 'UTF-8') ?>">
                  <?php if ($u['estado'] === 'Activo'): ?>
                    <input type="hidden" name="nuevo_estado" value="Inactivo">
                    <button type="submit" class="btn btn-peligro">Desactivar</button>
                  <?php else: ?>
                    <input type="hidden" name="nuevo_estado" value="Activo">
                    <button type="submit" class="btn btn-exito">Activar</button>
                  <?php endif; ?>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/../plantillas/pie.php'; ?>
