<?php
declare(strict_types=1);
require __DIR__ . '/../plantillas/cabecera.php';
$csrf = AuthControlador::obtenerTokenCsrf();
?>
<div class="encabezado-seccion">
  <div>
    <h1>Registrar Nueva Incidencia</h1>
    <p class="texto-secundario">Complete los datos del requerimiento técnico para generar su código de seguimiento.</p>
  </div>
  <a href="index.php?ruta=tickets_listado" class="btn btn-secundario">Volver a la bandeja</a>
</div>

<section class="tarjeta-panel">
  <?php if (!empty($mensajeError)): ?>
    <div class="alerta alerta-error" role="alert">
      <?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="index.php?ruta=tickets_crear" class="formulario-vertical">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

    <div class="grupo-campo">
      <label for="asunto">Asunto del Requerimiento *</label>
      <input type="text" id="asunto" name="asunto" maxlength="150" required
             placeholder="Ej. Falla de conexión a impresora de red en administración"
             value="<?= htmlspecialchars((string)($_POST['asunto'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="rejilla-dos-columnas">
      <div class="grupo-campo">
        <label for="codigo_grupo">Área Técnica de Soporte *</label>
        <select id="codigo_grupo" name="codigo_grupo" required>
          <option value="">Seleccione un área técnica...</option>
          <?php foreach ($gruposActivos as $g): ?>
            <option value="<?= htmlspecialchars($g['codigo_grupo'], ENT_QUOTES, 'UTF-8') ?>"
              <?= ((string)($_POST['codigo_grupo'] ?? '') === $g['codigo_grupo']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($g['nombre_grupo'], ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="grupo-campo">
        <label for="prioridad">Nivel de Prioridad *</label>
        <select id="prioridad" name="prioridad" required>
          <?php foreach (['Baja', 'Media', 'Alta', 'Crítica'] as $pri): ?>
            <option value="<?= $pri ?>" <?= ((string)($_POST['prioridad'] ?? 'Media') === $pri) ? 'selected' : '' ?>>
              <?= $pri ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="grupo-campo">
      <label for="descripcion">Descripción Detallada de la Incidencia *</label>
      <textarea id="descripcion" name="descripcion" rows="5" required
                placeholder="Describa el problema observado, equipo afectado y mensajes de error..."><?= htmlspecialchars((string)($_POST['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="acciones-formulario">
      <button type="submit" class="btn btn-primario">Guardar Ticket</button>
      <a href="index.php?ruta=tickets_listado" class="btn btn-secundario">Cancelar</a>
    </div>
  </form>
</section>
<?php require __DIR__ . '/../plantillas/pie.php'; ?>
