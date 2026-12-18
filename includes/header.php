<?php $logueado = isset($_SESSION['usuario_id']); ?>
<header class="nav">
  <a href="<?= $logueado ? 'principal.php' : 'index.php' ?>">
    <img src="imagenes/logo.png" alt="Logo de Winshog Studio" class="logo">
  </a>

  <?php if ($logueado): ?>
    <div class="nav-der">
      <a href="catalogo.php" class="enlace">Catálogo</a>
      <div class="cuenta">
        <button class="cuenta-btn" id="cuentaBtn" aria-expanded="false">
          <span class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($_SESSION['nombre'], 0, 1))) ?></span>
          <span class="nombre"><?= htmlspecialchars($_SESSION['nombre']) ?></span>
        </button>
        <div class="menu" id="menu">
          <a href="perfil.php">Mi perfil</a>
          <a href="biblioteca.php">Biblioteca</a>
          <a href="grupo.php">Gestionar grupo</a>
          <a href="social.php">Social</a>
          <a href="ajustes.php">Ajustes de usuario</a>
          <a href="errores.php">Informar de errores</a>
          <hr>
          <a href="cerrarSesion.php">Cerrar sesión</a>
        </div>
      </div>
    </div>
  <?php else: ?>
    <nav>
      <a href="inicioSesion.php" class="enlace">Iniciar sesión</a>
      <a href="registro.php" class="enlace rojo">Registrarse</a>
    </nav>
  <?php endif; ?>
</header>