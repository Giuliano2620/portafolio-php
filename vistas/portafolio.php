<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Portafolio</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <header>
    <h1>Mi Portafolio</h1>
      <form method="post" action="logout.php">
        <button type="submit">Cerrar sesión</button>
      </form>
  </header>

  <main>
    <section>
      <h2>Proyectos</h2>

      <form class="formulario" method="post">
        <label>Nombre
          <input type="text" name="nombre" required>
        </label>
        <label>Tecnología
          <select name="tecnologia_id">
            <option value="">Sin tecnología</option>
            <?php foreach ($tecnologias as $tec): ?>
              <option value="<?= (int) $tec["idTec"] ?>">
                <?= htmlspecialchars($tec["tecnologia"]) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>
        <button type="submit">Agregar Proyecto</button>
      </form>

      <?php if ($editando): ?>
        <div class="edicion">
          <h3>Editar Proyecto</h3>
          <form class="formulario" method="post">
            <input type="hidden" name="actualizarId" value="<?= (int) $editando["id"] ?>">
            <label>Nombre
              <input type="text" name="nuevoNombre" value="<?= htmlspecialchars($editando["nombre"]) ?>" required>
            </label>
            <label>Tecnología
              <select name="nuevaTecnologiaId">
                <option value="">Sin tecnología</option>
                <?php foreach ($tecnologias as $tec): ?>
                  <option value="<?= (int) $tec["idTec"] ?>"
                    <?= $tec["idTec"] == $editando["tecnologia_id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($tec["tecnologia"]) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </label>
            <button type="submit">Guardar Cambios</button>
            <a class="enlace" href="index.php">Cancelar</a>
          </form>
        </div>
      <?php endif; ?>

      <ul class="lista">
        <?php foreach ($proyectos as $proyecto): ?>
          <li>
            <span>
              <?= htmlspecialchars($proyecto["nombre"]) ?>
              (<?= htmlspecialchars($proyecto["tecnologia_nombre"] ?? "sin tecnología") ?>)
            </span>
            <div class="acciones">
              <a class="enlace" href="?editar=<?= (int) $proyecto["id"] ?>">Editar</a>
              <form method="post">
                <input type="hidden" name="borrarId" value="<?= (int) $proyecto["id"] ?>">
                <button class="peligro" type="submit">Borrar</button>
              </form>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section>
      <h2>Tecnologías</h2>

      <form class="formulario" method="post">
        <label>Tecnología
          <input type="text" name="tecnologiaName" required>
        </label>
        <button type="submit">Agregar Tecnología</button>
      </form>

      <?php if ($editandoTec): ?>
        <div class="edicion">
          <h3>Editar Tecnología</h3>
          <form class="formulario" method="post">
            <input type="hidden" name="actualizarIdTec" value="<?= (int) $editandoTec["idTec"] ?>">
            <label>Tecnología
              <input type="text" name="nuevaTecnologiaTec" value="<?= htmlspecialchars($editandoTec["tecnologia"]) ?>" required>
            </label>
            <button type="submit">Guardar Cambios</button>
            <a class="enlace" href="index.php">Cancelar</a>
          </form>
        </div>
      <?php endif; ?>

      <ul class="lista">
        <?php foreach ($tecnologias as $tecnologia): ?>
          <li>
            <span><?= htmlspecialchars($tecnologia["tecnologia"]) ?></span>
            <div class="acciones">
              <a class="enlace" href="?editarTec=<?= (int) $tecnologia["idTec"] ?>">Editar</a>
              <form method="post">
                <input type="hidden" name="borrarTec" value="<?= (int) $tecnologia["idTec"] ?>">
                <button class="peligro" type="submit">Borrar</button>
              </form>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </main>
</body>
</html>