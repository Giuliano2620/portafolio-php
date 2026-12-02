<?php

session_start();

require __DIR__ . "/config/conexion.php";
require __DIR__ . "/funciones.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $usuario = trim($_POST["usuario"] ?? "");
  $clave = $_POST["clave"] ?? "";

  $fila = buscarUsuario($pdo, $usuario);

  if ($fila && password_verify($clave, $fila["clave_hash"])) {
    session_regenerate_id(true);
    $_SESSION["usuario_id"] = $fila["id"];
    $_SESSION["usuario"] = $fila["usuario"];

    header("Location: index.php");
    exit;
  }

  $error = "Usuario o clave incorrectos";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <header>
    <h1>Mi Portafolio</h1>
  </header>

  <main>
    <section>
      <h2>Iniciar sesión</h2>

      <?php if ($error !== ""): ?>
        <p><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form class="formulario" method="post">
        <label>Usuario
          <input type="text" name="usuario" required>
        </label>
        <label>Clave
          <input type="password" name="clave" required>
        </label>
        <button type="submit">Entrar</button>
      </form>
    </section>
  </main>
</body>
</html>