<?php
declare(strict_types=1);
$tituloSeguro = htmlspecialchars($tituloPagina ?? 'DeskSync — Sistema de Gestión de Tickets', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $tituloSeguro ?></title>
  <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
<?php if (isset($_SESSION['usuario'])): ?>
  <?php require __DIR__ . '/navegacion.php'; ?>
<?php endif; ?>
<main id="contenido-principal" class="contenedor-principal">
