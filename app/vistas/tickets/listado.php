<?php
declare(strict_types=1);
require __DIR__ . '/../plantillas/cabecera.php';
$rol = $_SESSION['usuario']['rol'];
$tituloBandeja = match ($rol) {
    'Encargado' => 'Bandeja General de Tickets',
    'Técnico'   => 'Tickets Asignados',
    default     => 'Mis Tickets Registrados',
};
?>
<div class="encabezado-seccion">
  <div>
    <h1><?= $tituloBandeja ?></h1>
    <p class="texto-secundario">Resultados ordenados por nivel de prioridad y fecha de ingreso.</p>
  </div>
  <?php if (in_array($rol, ['Solicitante', 'Encargado'], true)): ?>
    <a href="index.php?ruta=tickets_crear" class="btn btn-primario">+ Nuevo Ticket</a>
  <?php endif; ?>
</div>

<section class="tarjeta-panel" aria-label="Filtros de búsqueda">
  <form method="GET" action="index.php" class="formulario-filtros">
    <input type="hidden" name="ruta" value="tickets_listado">

    <div class="grupo-campo">
      <label for="filtro-codigo">Código de Ticket</label>
      <input type="text" id="filtro-codigo" name="codigo" placeholder="Ej. TCK-2026-0001"
             value="<?= htmlspecialchars($filtros['codigo'], ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="grupo-campo">
      <label for="filtro-estado">Estado</label>
      <select id="filtro-estado" name="estado">
        <option value="">Todos los estados</option>
        <?php foreach (['Abierto', 'Pendiente', 'Resuelto', 'Cerrado'] as $est): ?>
          <option value="<?= $est ?>" <?= $filtros['estado'] === $est ? 'selected' : '' ?>><?= $est ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="grupo-campo">
      <label for="filtro-prioridad">Prioridad</label>
      <select id="filtro-prioridad" name="prioridad">
        <option value="">Todas las prioridades</option>
        <?php foreach (['Crítica', 'Alta', 'Media', 'Baja'] as $pri): ?>
          <option value="<?= $pri ?>" <?= $filtros['prioridad'] === $pri ? 'selected' : '' ?>><?= $pri ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="acciones-filtro">
      <button type="submit" class="btn btn-primario">Filtrar</button>
      <a href="index.php?ruta=tickets_listado" class="btn btn-secundario">Limpiar</a>
    </div>
  </form>
</section>

<section class="tarjeta-panel">
  <?php if (count($tickets) === 0): ?>
    <p class="texto-vacio">No se encontraron tickets que coincidan con los criterios seleccionados.</p>
  <?php else: ?>
    <div class="contenedor-tabla">
      <table class="tabla-datos">
        <thead>
          <tr>
            <th>Código</th>
            <th>Asunto</th>
            <th>Área Técnica</th>
            <th>Prioridad</th>
            <th>Estado</th>
            <th>Solicitante</th>
            <th>Técnico Asignado</th>
            <th>Fecha Creación</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tickets as $t): ?>
            <tr>
              <td><strong><?= htmlspecialchars($t['codigo_ticket'], ENT_QUOTES, 'UTF-8') ?></strong></td>
              <td><?= htmlspecialchars($t['asunto'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($t['nombre_grupo'], ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <span class="badge badge-prioridad-<?= strtolower(str_replace('í', 'i', $t['prioridad'])) ?>">
                  <?= htmlspecialchars($t['prioridad'], ENT_QUOTES, 'UTF-8') ?>
                </span>
              </td>
              <td>
                <span class="badge badge-estado-<?= strtolower($t['estado']) ?>">
                  <?= htmlspecialchars($t['estado'], ENT_QUOTES, 'UTF-8') ?>
                </span>
              </td>
              <td><?= htmlspecialchars($t['nombre_solicitante'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($t['nombre_tecnico'] ?? 'Sin asignar', ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($t['fecha_creacion'], ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <a href="index.php?ruta=tickets_detalle&codigo=<?= urlencode($t['codigo_ticket']) ?>" class="btn btn-tabla">
                  Ver detalle
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../plantillas/pie.php'; ?>
