<?php
declare(strict_types=1);
$usuarioActivo = $_SESSION['usuario'];
$rolActual     = $usuarioActivo['rol'];
$rutaActual    = (string)($_GET['ruta'] ?? 'panel');
?>
<header class="barra-superior">
  <div class="contenedor-nav">
    <a href="index.php?ruta=panel" class="marca-logo" aria-label="Inicio DeskSync">
      <span class="insignia-ds" aria-hidden="true">DS</span>
      <span class="texto-marca">DeskSync</span>
    </a>

    <nav aria-label="Navegación principal" class="menu-principal">
      <a href="index.php?ruta=panel" class="<?= $rutaActual === 'panel' ? 'activo' : '' ?>">Panel</a>

      <?php if ($rolActual === 'Encargado'): ?>
        <a href="index.php?ruta=tickets_listado" class="<?= str_starts_with($rutaActual, 'tickets_') ? 'activo' : '' ?>">Bandeja General</a>
        <a href="index.php?ruta=admin_usuarios" class="<?= $rutaActual === 'admin_usuarios' ? 'activo' : '' ?>">Usuarios</a>
        <a href="index.php?ruta=admin_grupos" class="<?= $rutaActual === 'admin_grupos' ? 'activo' : '' ?>">Grupos</a>
        <a href="index.php?ruta=admin_reportes" class="<?= $rutaActual === 'admin_reportes' ? 'activo' : '' ?>">Reportes</a>
      <?php elseif ($rolActual === 'Técnico'): ?>
        <a href="index.php?ruta=tickets_listado" class="<?= str_starts_with($rutaActual, 'tickets_') ? 'activo' : '' ?>">Tickets Asignados</a>
      <?php else: ?>
        <a href="index.php?ruta=tickets_crear" class="<?= $rutaActual === 'tickets_crear' ? 'activo' : '' ?>">Nuevo Ticket</a>
        <a href="index.php?ruta=tickets_listado" class="<?= in_array($rutaActual, ['tickets_listado', 'tickets_detalle'], true) ? 'activo' : '' ?>">Mis Tickets</a>
      <?php endif; ?>
    </nav>

    <div class="perfil-sesion">
      <span class="etiqueta-rol"><?= htmlspecialchars($rolActual, ENT_QUOTES, 'UTF-8') ?></span>
      <span class="nombre-usuario"><?= htmlspecialchars($usuarioActivo['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></span>
      <a href="index.php?ruta=logout" class="btn-cerrar-sesion">Cerrar sesión</a>
    </div>
  </div>
</header>
