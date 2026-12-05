<?php
declare(strict_types=1);
require __DIR__ . '/../plantillas/cabecera.php';
$csrf = AuthControlador::obtenerTokenCsrf();
?>
<section class="contenedor-login" aria-labelledby="titulo-login">
  <div class="tarjeta-login">
    <div class="cabecera-login">
      <span class="insignia-ds-grande" aria-hidden="true">DS</span>
      <h1 id="titulo-login">DeskSync</h1>
      <p class="subtitulo-login">Acceso al Sistema de Soporte Técnico</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alerta alerta-error" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="index.php?ruta=login" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

      <div class="grupo-campo">
        <label for="identificador">RUN o Correo Electrónico</label>
        <input
          type="text"
          id="identificador"
          name="identificador"
          placeholder="Ej. 11111111-1 o usuario@desksync.cl"
          required
          autocomplete="username"
          value="<?= htmlspecialchars((string)($_POST['identificador'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
        >
      </div>

      <div class="grupo-campo">
        <label for="contrasena">Contraseña</label>
        <input
          type="password"
          id="contrasena"
          name="contrasena"
          placeholder="Ingrese su contraseña"
          required
          autocomplete="current-password"
        >
      </div>

      <button type="submit" class="btn btn-primario btn-ancho-completo">Iniciar sesión</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/../plantillas/pie.php'; ?>
