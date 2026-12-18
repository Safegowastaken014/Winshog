<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: principal.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Winshog Studio</title>
  <link rel="stylesheet" href="CSS/fuentes.css">
  <link rel="stylesheet" href="CSS/comun.css">
  <link rel="stylesheet" href="CSS/index.css">
</head>
<body>

  <?php include 'includes/header.php'; ?>

  <main>
    <div class="carrusel">
      <img src="imagenes/carrusel1.jpg" alt="Banner 1" class="slide activa">
      <img src="imagenes/carrusel2.jpg" alt="Banner 2" class="slide">
      <img src="imagenes/carrusel3.jpg" alt="Banner 3" class="slide">
      <img src="imagenes/carrusel4.jpg" alt="Banner 4" class="slide">
    </div>

    <div class="botones">
      <a href="registro.php" class="boton rojo">Registrarse</a>
      <a href="inicioSesion.php" class="boton borde">Iniciar sesión</a>
    </div>
  </main>

  <?php include 'includes/footer.php'; ?>

  <script>
    const slides = document.querySelectorAll(".slide");
    let actual = 0;

    setInterval(function () {
      slides[actual].classList.remove("activa");
      actual = (actual + 1) % slides.length;
      slides[actual].classList.add("activa");
    }, 3000);
  </script>

</body>
</html>