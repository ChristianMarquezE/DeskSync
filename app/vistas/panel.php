<?php
declare(strict_types=1);
require __DIR__ . '/plantillas/cabecera.php';
$usuario = $_SESSION['usuario'];
$rol     = $usuario['rol'];
?>
<section class="tarjeta-bienvenida">
  <h1>Bienvenido, <?= htmlspecialchars($usuario['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></h1>
  <p>Perfil operativo activo: <strong><?= htmlspecialchars($rol, ENT_QUOTES, 'UTF-8') ?></strong> (RUN: <?= htmlspecialchars($usuario['run'], ENT_QUOTES, 'UTF-8') ?>)</p>
</section>

<section class="rejilla-accesos" aria-label="Accesos directos del perfil">
  <?php if ($rol === 'Encargado'): ?>
    <article class="tarjeta-modulo">
      <h2>Bandeja General de Tickets</h2>
      <p>Supervise todas las solicitudes ingresadas, ajuste prioridades y asigne técnicos responsables.</p>
      <a href="index.php?ruta=tickets_listado" class="btn btn-primario">Gestionar tickets</a>
    </article>

    <article class="tarjeta-modulo">
      <h2>Usuarios y Grupos Técnicos</h2>
      <p>Administre cuentas de colaboradores, vigencias y áreas de soporte técnico.</p>
      <a href="index.php?ruta=admin_usuarios" class="btn btn-secundario">Administrar cuentas</a>
    </article>

    <article class="tarjeta-modulo">
      <h2>Reportes Consolidados</h2>
      <p>Genere resúmenes de atención filtrados por fechas, estado y especialista asignado.</p>
      <a href="index.php?ruta=admin_reportes" class="btn btn-secundario">Ver reportes</a>
    </article>
  <?php elseif ($rol === 'Técnico'): ?>
    <article class="tarjeta-modulo">
      <h2>Tickets Asignados</h2>
      <p>Revise las incidencias derivadas a su bandeja, registre diagnósticos y actualice estados.</p>
      <a href="index.php?ruta=tickets_listado" class="btn btn-primario">Ver tickets asignados</a>
    </article>
  <?php else: ?>
    <article class="tarjeta-modulo">
      <h2>Registrar Nueva Incidencia</h2>
      <p>Cree una solicitud de soporte indicando área técnica, asunto, descripción y prioridad.</p>
      <a href="index.php?ruta=tickets_crear" class="btn btn-primario">Crear ticket</a>
    </article>

    <article class="tarjeta-modulo">
      <h2>Mis Solicitudes</h2>
      <p>Consulte el avance cronológico, técnico asignado y estado actual de sus requerimientos.</p>
      <a href="index.php?ruta=tickets_listado" class="btn btn-secundario">Ver mis tickets</a>
    </article>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/plantillas/pie.php'; ?>
