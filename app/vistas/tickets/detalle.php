<?php
declare(strict_types=1);
require __DIR__ . '/../plantillas/cabecera.php';
$csrf = AuthControlador::obtenerTokenCsrf();
$rol  = $_SESSION['usuario']['rol'];
?>
<div class="encabezado-seccion">
  <div>
    <h1>Ticket <?= htmlspecialchars($ticket['codigo_ticket'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="texto-secundario"><?= htmlspecialchars($ticket['asunto'], ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <a href="index.php?ruta=tickets_listado" class="btn btn-secundario">Volver a la bandeja</a>
</div>

<?php if (!empty($mensajeExito)): ?>
  <div class="alerta alerta-exito" role="status">
    <?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>

<?php if (!empty($mensajeError)): ?>
  <div class="alerta alerta-error" role="alert">
    <?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>

<div class="rejilla-detalle">
  <div class="columna-principal">
    <section class="tarjeta-panel">
      <h2>Información de la Solicitud</h2>
      <div class="rejilla-metadatos">
        <div>
          <span class="etiqueta-dato">Estado Actual</span>
          <strong><?= htmlspecialchars($ticket['estado'], ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div>
          <span class="etiqueta-dato">Prioridad</span>
          <strong><?= htmlspecialchars($ticket['prioridad'], ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div>
          <span class="etiqueta-dato">Área Técnica</span>
          <strong><?= htmlspecialchars($ticket['nombre_grupo'], ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div>
          <span class="etiqueta-dato">Solicitante</span>
          <strong><?= htmlspecialchars($ticket['nombre_solicitante'], ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div>
          <span class="etiqueta-dato">Técnico Responsable</span>
          <strong><?= htmlspecialchars($ticket['nombre_tecnico'] ?? 'Pendiente de asignación', ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div>
          <span class="etiqueta-dato">Fecha de Apertura</span>
          <strong><?= htmlspecialchars($ticket['fecha_creacion'], ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
      </div>

      <div class="caja-descripcion">
        <span class="etiqueta-dato">Descripción reportada</span>
        <p><?= nl2br(htmlspecialchars($ticket['descripcion'], ENT_QUOTES, 'UTF-8')) ?></p>
      </div>
    </section>

    <section class="tarjeta-panel">
      <h2>Bitácora Cronológica del Caso</h2>
      <div class="lista-bitacora">
        <?php foreach ($historial as $evento): ?>
          <article class="item-bitacora">
            <div class="cabecera-bitacora">
              <strong><?= htmlspecialchars($evento['tipo_evento'], ENT_QUOTES, 'UTF-8') ?></strong>
              <time><?= htmlspecialchars($evento['fecha_registro'], ENT_QUOTES, 'UTF-8') ?></time>
            </div>
            <p><?= nl2br(htmlspecialchars($evento['observacion'], ENT_QUOTES, 'UTF-8')) ?></p>
            <small>Registrado por: <strong><?= htmlspecialchars($evento['nombre_autor'], ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars($evento['rol_autor'], ENT_QUOTES, 'UTF-8') ?>)</small>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </div>

  <aside class="columna-acciones">
    <?php if ($rol === 'Encargado' && $ticket['estado'] !== 'Cerrado'): ?>
      <section class="tarjeta-panel">
        <h2>Derivar a Técnico</h2>
        <form method="POST" action="index.php?ruta=tickets_detalle&codigo=<?= urlencode($ticket['codigo_ticket']) ?>" class="formulario-vertical">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="accion" value="asignar">

          <div class="grupo-campo">
            <label for="run_tecnico">Técnico Especialista *</label>
            <select id="run_tecnico" name="run_tecnico" required>
              <option value="">Seleccione técnico...</option>
              <?php foreach ($tecnicosActivos as $tec): ?>
                <option value="<?= htmlspecialchars($tec['run'], ENT_QUOTES, 'UTF-8') ?>"
                  <?= ($ticket['run_tecnico'] === $tec['run']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($tec['nombre_completo'], ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="grupo-campo">
            <label for="prioridad_asig">Confirmar Prioridad *</label>
            <select id="prioridad_asig" name="prioridad" required>
              <?php foreach (['Baja', 'Media', 'Alta', 'Crítica'] as $pri): ?>
                <option value="<?= $pri ?>" <?= ($ticket['prioridad'] === $pri) ? 'selected' : '' ?>><?= $pri ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <button type="submit" class="btn btn-primario btn-ancho-completo">Guardar asignación</button>
        </form>
      </section>
    <?php endif; ?>

    <?php if (in_array($rol, ['Técnico', 'Encargado'], true) && $ticket['estado'] !== 'Cerrado'): ?>
      <section class="tarjeta-panel">
        <h2>Actualizar Estado</h2>
        <form method="POST" action="index.php?ruta=tickets_detalle&codigo=<?= urlencode($ticket['codigo_ticket']) ?>" class="formulario-vertical">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="accion" value="cambiar_estado">

          <div class="grupo-campo">
            <label for="nuevo_estado">Nuevo Estado *</label>
            <select id="nuevo_estado" name="nuevo_estado" required>
              <?php foreach (['Abierto', 'Pendiente', 'Resuelto', 'Cerrado'] as $est): ?>
                <option value="<?= $est ?>" <?= ($ticket['estado'] === $est) ? 'selected' : '' ?>><?= $est ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="grupo-campo">
            <label for="motivo">Motivo o diagnóstico de respaldo *</label>
            <textarea id="motivo" name="motivo" rows="3" required placeholder="Detalle la intervención realizada o motivo del cambio..."></textarea>
          </div>

          <button type="submit" class="btn btn-primario btn-ancho-completo">Actualizar estado</button>
        </form>
      </section>
    <?php endif; ?>

    <?php if (in_array($rol, ['Solicitante', 'Encargado'], true) && $ticket['estado'] === 'Resuelto'): ?>
      <section class="tarjeta-panel">
        <h2>Confirmar Cierre</h2>
        <p class="texto-secundario">Si el incidente fue solucionado satisfactoriamente, cierre definitivamente el ticket.</p>
        <form method="POST" action="index.php?ruta=tickets_detalle&codigo=<?= urlencode($ticket['codigo_ticket']) ?>">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="accion" value="cerrar_ticket">
          <button type="submit" class="btn btn-exito btn-ancho-completo">Cerrar Ticket</button>
        </form>
      </section>
    <?php endif; ?>

    <?php if ($ticket['estado'] !== 'Cerrado'): ?>
      <section class="tarjeta-panel">
        <h2>Agregar Observación Técnica</h2>
        <form method="POST" action="index.php?ruta=tickets_detalle&codigo=<?= urlencode($ticket['codigo_ticket']) ?>" class="formulario-vertical">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="accion" value="agregar_observacion">

          <div class="grupo-campo">
            <label for="observacion">Nota de seguimiento *</label>
            <textarea id="observacion" name="observacion" rows="3" required placeholder="Ingrese avance técnico o comentario para el historial..."></textarea>
          </div>

          <button type="submit" class="btn btn-secundario btn-ancho-completo">Guardar observación</button>
        </form>
      </section>
    <?php endif; ?>
  </aside>
</div>
<?php require __DIR__ . '/../plantillas/pie.php'; ?>
