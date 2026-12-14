<?php $logueado = isset($_SESSION['usuario_id']); ?>
<header class="nav">
  <a href="index.php">
    <img src="imagenes/logo.png" alt="Logo de Winshog Studio" class="logo">
  </a>
  <nav>
    <?php if ($logueado): ?>
      <a href="perfil.php" class="enlace"><?= htmlspecialchars($_SESSION['nombre']) ?></a>
      <a href="cerrarSesion.php" class="enlace rojo">Cerrar sesión</a>
    <?php else: ?>
      <a href="inicioSesion.php" class="enlace">Iniciar sesión</a>
      <a href="registro.php" class="enlace rojo">Registrarse</a>
    <?php endif; ?>
  </nav>
</header>
