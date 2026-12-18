<?php require 'includes/protegida.php'; ?>
<?php
$juegos = [
  ['titulo' => 'Ashen Frontier',   'desc' => 'Sobrevive en un mundo devastado por la ceniza.',       'precio' => '29,99 €', 'c1' => '#7a1a10', 'c2' => '#2a0d0a'],
  ['titulo' => 'Neon Drift',       'desc' => 'Carreras arcade a toda velocidad por ciudades de neón.', 'precio' => '19,99 €', 'c1' => '#6a1fb0', 'c2' => '#0f1a4a'],
  ['titulo' => 'Hollow Crown',     'desc' => 'Un RPG oscuro sobre un reino sin rey.',                 'precio' => '39,99 €', 'c1' => '#1a5a4a', 'c2' => '#0a1a1a'],
  ['titulo' => 'Starbound Echoes', 'desc' => 'Explora galaxias y reúne a tu tripulación.',            'precio' => '34,99 €', 'c1' => '#0f3a7a', 'c2' => '#05081a'],
  ['titulo' => 'Gearheart',        'desc' => 'Puzles y mecanismos en un taller imposible.',           'precio' => '14,99 €', 'c1' => '#8a5a10', 'c2' => '#241505'],
  ['titulo' => 'Tidecaller',       'desc' => 'Aventura marina con criaturas y tormentas.',            'precio' => '24,99 €', 'c1' => '#0f6a80', 'c2' => '#051a24'],
  ['titulo' => 'Red Protocol',     'desc' => 'Sigilo y hackeo en una megacorporación.',               'precio' => '27,99 €', 'c1' => '#a0101a', 'c2' => '#1a0508'],
  ['titulo' => 'Moonlit Garden',   'desc' => 'Un juego tranquilo de cultivo bajo la luna.',           'precio' => '12,99 €', 'c1' => '#3a6a2a', 'c2' => '#0f1a0a'],
];
$carrusel   = array_slice($juegos, 0, 10);
$destacados = array_slice($juegos, 0, 6);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Principal - Winshog Studio</title>
  <link rel="stylesheet" href="CSS/fuentes.css">
  <link rel="stylesheet" href="CSS/comun.css">
  <link rel="stylesheet" href="CSS/principal.css">
</head>
<body>

  <?php include 'includes/header.php'; ?>

  <section class="hero">
    <?php foreach ($carrusel as $i => $j): ?>
      <div class="slide-juego<?= $i === 0 ? ' activa' : '' ?>"
           style="background: linear-gradient(120deg, <?= $j['c1'] ?>, <?= $j['c2'] ?>);">
        <h1><?= htmlspecialchars($j['titulo']) ?></h1>
        <p><?= htmlspecialchars($j['desc']) ?></p>
      </div>
    <?php endforeach; ?>

    <div class="puntos">
      <?php foreach ($carrusel as $i => $j): ?>
        <button class="punto<?= $i === 0 ? ' activa' : '' ?>" aria-label="Juego <?= $i + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </section>

  <main>
    <h2>Juegos destacados</h2>

    <div class="rejilla">
      <?php foreach ($destacados as $j): ?>
        <article class="tarjeta">
          <div class="portada" style="background: linear-gradient(120deg, <?= $j['c1'] ?>, <?= $j['c2'] ?>);"></div>
          <div class="cuerpo">
            <h3><?= htmlspecialchars($j['titulo']) ?></h3>
            <p><?= htmlspecialchars($j['desc']) ?></p>
            <div class="pie">
              <span class="precio"><?= htmlspecialchars($j['precio']) ?></span>
              <a href="#" class="boton boton-peq rojo">Ver juego</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="ver-mas">
      <a href="catalogo.php" class="boton rojo">Ver catálogo</a>
    </div>
  </main>

  <?php include 'includes/footer.php'; ?>

  <script>
    const slides = document.querySelectorAll(".slide-juego");
    const puntos = document.querySelectorAll(".punto");
    let actual = 0;
    let timer;

    function ir(n) {
      slides[actual].classList.remove("activa");
      puntos[actual].classList.remove("activa");
      actual = n;
      slides[actual].classList.add("activa");
      puntos[actual].classList.add("activa");
    }

    function iniciar() {
      clearInterval(timer);
      timer = setInterval(function () {
        ir((actual + 1) % slides.length);
      }, 4000);
    }

    puntos.forEach(function (p, i) {
      p.addEventListener("click", function () {
        ir(i);
        iniciar();
      });
    });

    iniciar();
  </script>

</body>
</html>