<?php
declare(strict_types=1);
require __DIR__ . '/../plantillas/cabecera.php';
$csrf = AuthControlador::obtenerTokenCsrf();
$editando = $grupoEditar !== null;
?>
<div class="encabezado-seccion">
  <div>
    <h1>Grupos de Soporte Técnico</h1>
    <p class="texto-secundario">Administre las áreas técnicas disponibles al registrar nuevas solicitudes.</p>
  </div>
</div>

<?php if (!empty($mensajeExito)): ?>
  <div class="alerta alerta-exito" role="status"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if (!empty($mensajeError)): ?>
  <div class="alerta alerta-error" role="alert"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="tarjeta-panel">
  <h2><?= $editando ? 'Editar Grupo Técnico' : 'Crear Nuevo Grupo Técnico' ?></h2>

  <form method="POST" action="index.php?ruta=admin_grupos" class="formulario-vertical">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="accion" value="<?= $editando ? 'actualizar' : 'crear' ?>">

    <div class="rejilla-dos-columnas">
      <div class="grupo-campo">
        <label for="codigo_grupo">Código del Grupo *</label>
        <input type="text" id="codigo_grupo" name="codigo_grupo" maxlength="20" required
               placeholder="Ej. GRP-SEG"
               <?= $editando ? 'readonly' : '' ?>
               value="<?= htmlspecialchars($editando ? $grupoEditar['codigo_grupo'] : '', ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="grupo-campo">
        <label for="nombre_grupo">Nombre del Área Técnica *</label>
        <input type="text" id="nombre_grupo" name="nombre_grupo" maxlength="100" required
               placeholder="Ej. Ciberseguridad y Accesos"
               value="<?= htmlspecialchars($editando ? $grupoEditar['nombre_grupo'] : '', ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>

    <div class="grupo-campo">
      <label for="descripcion">Descripción del Alcance *</label>
      <input type="text" id="descripcion" name="descripcion" required
             placeholder="Detalle qué tipos de incidencias atiende esta área técnica..."
             value="<?= htmlspecialchars($editando ? $grupoEditar['descripcion'] : '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="acciones-formulario">
      <button type="submit" class="btn btn-primario">
        <?= $editando ? 'Guardar cambios' : 'Crear grupo' ?>
      </button>
      <?php if ($editando): ?>
        <a href="index.php?ruta=admin_grupos" class="btn btn-secundario">Cancelar edición</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<section class="tarjeta-panel">
  <h2>Áreas Técnicas Registradas</h2>
  <div class="contenedor-tabla">
    <table class="tabla-datos">
      <thead>
        <tr>
          <th>Código</th>
          <th>Nombre del Grupo</th>
          <th>Descripción</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($grupos as $g): ?>
          <tr>
            <td><strong><?= htmlspecialchars($g['codigo_grupo'], ENT_QUOTES, 'UTF-8') ?></strong></td>
            <td><?= htmlspecialchars($g['nombre_grupo'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($g['descripcion'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <span class="badge <?= $g['estado'] === 'Activo' ? 'badge-activo' : 'badge-inactivo' ?>">
                <?= htmlspecialchars($g['estado'], ENT_QUOTES, 'UTF-8') ?>
              </span>
            </td>
            <td class="celda-acciones">
              <a href="index.php?ruta=admin_grupos&editar=<?= urlencode($g['codigo_grupo']) ?>" class="btn btn-tabla">Editar</a>

              <form method="POST" action="index.php?ruta=admin_grupos" class="form-en-linea">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="accion" value="cambiar_estado">
                <input type="hidden" name="codigo_grupo" value="<?= htmlspecialchars($g['codigo_grupo'], ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($g['estado'] === 'Activo'): ?>
                  <input type="hidden" name="nuevo_estado" value="Inactivo">
                  <button type="submit" class="btn btn-peligro">Desactivar</button>
                <?php else: ?>
                  <input type="hidden" name="nuevo_estado" value="Activo">
                  <button type="submit" class="btn btn-exito">Activar</button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/../plantillas/pie.php'; ?>
