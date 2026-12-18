<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: principal.php');
    exit;
}
require 'includes/conexion.php';

$error = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usuario === '' || $password === '') {
        $error = 'Rellena todos los campos';
    } else {
        $stmt = $pdo->prepare('SELECT id, nombre, password FROM usuarios WHERE email = ? OR nombre = ? LIMIT 1');
        $stmt->execute([$usuario, $usuario]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fila && password_verify($password, $fila['password'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $fila['id'];
            $_SESSION['nombre'] = $fila['nombre'];
            header('Location: principal.php');
            exit;
        }
        $error = 'Usuario o contraseña incorrectos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#121214">
  <title>Iniciar sesión - Winshog Studio</title>
  <link rel="stylesheet" href="CSS/inicioSesion.css">
</head>
<body>
  <div class="game-wall" aria-hidden="true">
    <div class="game-column down">
      <div class="game-track">
        <img src="imagenes/carrusel1.jpg" alt="">
        <img src="imagenes/carrusel2.jpg" alt="">
        <img src="imagenes/carrusel3.jpg" alt="">
        <img src="imagenes/carrusel4.jpg" alt="">
        <img src="imagenes/carrusel1.jpg" alt="">
        <img src="imagenes/carrusel2.jpg" alt="">
        <img src="imagenes/carrusel3.jpg" alt="">
        <img src="imagenes/carrusel4.jpg" alt="">
      </div>
    </div>
    <div class="game-column up">
      <div class="game-track">
        <img src="imagenes/carrusel5.jpg" alt="">
        <img src="imagenes/carrusel6.jpg" alt="">
        <img src="imagenes/carrusel7.jpg" alt="">
        <img src="imagenes/carrusel8.jpg" alt="">
        <img src="imagenes/carrusel5.jpg" alt="">
        <img src="imagenes/carrusel6.jpg" alt="">
        <img src="imagenes/carrusel7.jpg" alt="">
        <img src="imagenes/carrusel8.jpg" alt="">
      </div>
    </div>
  </div>
  <div class="shade"></div>

  <main class="login-card">
    <div class="brand">
      <a href="index.php"><img src="imagenes/logo.png" alt="Logo de Winshog Studio"></a>
    </div>
    <h1>Bienvenido de nuevo</h1>
    <p class="subtitle">Inicia sesión para continuar</p>

    <form id="loginForm" method="POST" action="">
      <div class="field">
        <label for="usuario">Nombre de usuario o correo</label>
        <input id="usuario" name="usuario" type="text" placeholder="Escribe tu usuario"
               autocomplete="username" value="<?= htmlspecialchars($usuario) ?>" required>
      </div>
      <div class="field">
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" placeholder="Escribe tu contraseña"
               autocomplete="current-password" required>
      </div>

      <button class="submit" type="submit">INICIAR SESIÓN</button>
      <p class="message" id="message" role="status" aria-live="polite"><?= htmlspecialchars($error) ?></p>
    </form>

    <p class="bottom">¿No tienes una cuenta? <a href="registro.php">Regístrate</a></p>
  </main>
</body>
</html>