<?php
declare(strict_types=1);
require __DIR__ . '/../plantillas/cabecera.php';
?>
<div class="encabezado-seccion">
  <div>
    <h1>Reportes Consolidados de Soporte</h1>
    <p class="texto-secundario">Indicadores operativos y detalle filtrable por rango de fechas, estado y especialista.</p>
  </div>
  <button type="button" onclick="window.print()" class="btn btn-secundario">Imprimir / Guardar PDF</button>
</div>

<section class="tarjeta-panel" aria-label="Filtros del reporte">
  <form method="GET" action="index.php" class="formulario-filtros-reporte">
    <input type="hidden" name="ruta" value="admin_reportes">

    <div class="grupo-campo">
      <label for="desde">Desde (Fecha Creación)</label>
      <input type="date" id="desde" name="desde" value="<?= htmlspecialchars($desde, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="grupo-campo">
      <label for="hasta">Hasta (Fecha Creación)</label>
      <input type="date" id="hasta" name="hasta" value="<?= htmlspecialchars($hasta, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="grupo-campo">
      <label for="rep-estado">Estado</label>
      <select id="rep-estado" name="estado">
        <option value="">Todos los estados</option>
        <?php foreach (['Abierto', 'Pendiente', 'Resuelto', 'Cerrado'] as $est): ?>
          <option value="<?= $est ?>" <?= $estado === $est ? 'selected' : '' ?>><?= $est ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="grupo-campo">
      <label for="rep-tecnico">Técnico Responsable</label>
      <select id="rep-tecnico" name="tecnico">
        <option value="">Todos los técnicos</option>
        <?php foreach ($tecnicos as $tec): ?>
          <option value="<?= htmlspecialchars($tec['run'], ENT_QUOTES, 'UTF-8') ?>"
            <?= $runTecnico === $tec['run'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($tec['nombre_completo'], ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="acciones-filtro">
      <button type="submit" class="btn btn-primario">Generar reporte</button>
      <a href="index.php?ruta=admin_reportes" class="btn btn-secundario">Limpiar</a>
    </div>
  </form>
</section>

<section class="rejilla-kpi" aria-label="Indicadores clave de gestión">
  <article class="tarjeta-kpi">
    <span class="titulo-kpi">Total de Tickets</span>
    <strong class="valor-kpi kpi-azul"><?= $total ?></strong>
  </article>
  <article class="tarjeta-kpi">
    <span class="titulo-kpi">Abiertos</span>
    <strong class="valor-kpi kpi-verde"><?= $abiertos ?></strong>
  </article>
  <article class="tarjeta-kpi">
    <span class="titulo-kpi">Pendientes</span>
    <strong class="valor-kpi kpi-ambar"><?= $pendientes ?></strong>
  </article>
  <article class="tarjeta-kpi">
    <span class="titulo-kpi">Resueltos (<?= $porcentajeResueltos ?> %)</span>
    <strong class="valor-kpi kpi-azul"><?= $resueltos + $cerrados ?></strong>
  </article>
</section>

<section class="tarjeta-panel">
  <h2>Detalle de Incidencias del Período (<?= $total ?> registros)</h2>
  <?php if ($total === 0): ?>
    <p class="texto-vacio">No existen tickets registrados en el intervalo consultado.</p>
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
            <th>Creación</th>
            <th>Última Actualización</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($registros as $r): ?>
            <tr>
              <td><strong><?= htmlspecialchars($r['codigo_ticket'], ENT_QUOTES, 'UTF-8') ?></strong></td>
              <td><?= htmlspecialchars($r['asunto'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($r['nombre_grupo'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($r['prioridad'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($r['estado'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($r['nombre_solicitante'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($r['nombre_tecnico'] ?? 'Sin asignar', ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($r['fecha_creacion'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($r['fecha_actualizacion'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../plantillas/pie.php'; ?>
