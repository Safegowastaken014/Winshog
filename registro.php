<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: principal.php');
    exit;
}
require 'includes/conexion.php';

$error = '';
$nombre = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!preg_match('/^[\p{L}\p{N}_.-]{3,30}$/u', $nombre)) {
        $error = 'El nombre debe tener de 3 a 30 caracteres: letras, números, punto, guion o guion bajo';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $error = 'Introduce un correo válido';
    } elseif (strlen($password) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres';
    } elseif ($password !== $password2) {
        $error = 'Las contraseñas no coinciden';
    } elseif (empty($_POST['terminos'])) {
        $error = 'Debes aceptar los términos y condiciones';
    } else {
        $stmt = $pdo->prepare('SELECT 1 FROM usuarios WHERE email = ? OR nombre = ? LIMIT 1');
        $stmt->execute([$email, $nombre]);

        if ($stmt->fetch()) {
            $error = 'Ese nombre de usuario o correo ya está en uso';
        } else {
            try {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)');
                $stmt->execute([$nombre, $email, $hash]);

                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $pdo->lastInsertId();
                $_SESSION['nombre'] = $nombre;
                header('Location: principal.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error = 'Ese nombre de usuario o correo ya está en uso';
                } else {
                    throw $e;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta - Winshog Studio</title>
    <link rel="stylesheet" href="CSS/registro.css">
</head>
<body>

    <div class="game-wall" aria-hidden="true">
        <div class="game-column down">
            <div class="game-track">
                <img src="imagenes/carrusel9.jpg" alt="">
                <img src="imagenes/carrusel10.jpg" alt="">
                <img src="imagenes/carrusel11.jpg" alt="">
                <img src="imagenes/carrusel12.jpg" alt="">
                <img src="imagenes/carrusel9.jpg" alt="">
                <img src="imagenes/carrusel10.jpg" alt="">
                <img src="imagenes/carrusel11.jpg" alt="">
                <img src="imagenes/carrusel12.jpg" alt="">
            </div>
        </div>

        <div class="game-column up">
            <div class="game-track">
                <img src="imagenes/carrusel13.jpg" alt="">
                <img src="imagenes/carrusel14.jpg" alt="">
                <img src="imagenes/carrusel15.jpg" alt="">
                <img src="imagenes/carrusel16.jpg" alt="">
                <img src="imagenes/carrusel13.jpg" alt="">
                <img src="imagenes/carrusel14.jpg" alt="">
                <img src="imagenes/carrusel15.jpg" alt="">
                <img src="imagenes/carrusel16.jpg" alt="">
            </div>
        </div>
    </div>

    <div class="shade"></div>

    <main class="register-card">

        <div class="brand">
            <a href="index.php"><img src="imagenes/logo.png" alt="Logo de Winshog Studio"></a>
        </div>

        <h1>Crear cuenta</h1>
        <p class="subtitle">Únete a nuestra comunidad gamer</p>

        <form id="registerForm" method="POST" action="">

            <div class="field">
                <label for="nombre">Nombre de usuario</label>
                <input type="text" id="nombre" name="nombre"
                       placeholder="Elige un nombre de usuario"
                       value="<?= htmlspecialchars($nombre) ?>" required>
            </div>

            <div class="field">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email"
                       placeholder="Introduce tu correo"
                       value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="field">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password"
                       placeholder="Crea una contraseña" minlength="8" required>
            </div>

            <div class="field">
                <label for="password2">Confirmar contraseña</label>
                <input type="password" id="password2" name="password2"
                       placeholder="Repite tu contraseña" required>
            </div>

            <div class="terms">
                <input type="checkbox" id="terminos" name="terminos" required>
                <label for="terminos">Acepto los términos y condiciones</label>
            </div>

            <button type="submit" class="submit">CREAR CUENTA</button>

            <p class="message" id="message" role="status" aria-live="polite"><?= htmlspecialchars($error) ?></p>

        </form>

        <p class="bottom">
            ¿Ya tienes una cuenta?
            <a href="inicioSesion.php">Inicia sesión</a>
        </p>

    </main>
</body>
</html>