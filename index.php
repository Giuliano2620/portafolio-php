<?php

session_start();

require __DIR__ . "/config/conexion.php";
require __DIR__ . "/funciones.php";

if (!isset($_SESSION["usuario_id"])) {
  header("Location: login.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  if (isset($_POST["nombre"])) {
    $nombre = trim($_POST["nombre"]);
    $tecnologiaId = ($_POST["tecnologia_id"] ?? "") === "" ? null : (int) $_POST["tecnologia_id"];

    if ($nombre !== "") {
      crearProyecto($pdo, $nombre, $tecnologiaId);
    }
  } elseif (isset($_POST["tecnologiaName"])) {
    $nuevaTec = trim($_POST["tecnologiaName"]);

    if ($nuevaTec !== "") {
      crearTecnologia($pdo, $nuevaTec);
    }
  } elseif (isset($_POST["borrarId"])) {
    borrarProyecto($pdo, (int) $_POST["borrarId"]);
  } elseif (isset($_POST["borrarTec"])) {
    borrarTecnologia($pdo, (int) $_POST["borrarTec"]);
  } elseif (isset($_POST["actualizarId"])) {
    $nuevoNombre = trim($_POST["nuevoNombre"] ?? "");
    $nuevaTecId = ($_POST["nuevaTecnologiaId"] ?? "") === "" ? null : (int) $_POST["nuevaTecnologiaId"];

    if ($nuevoNombre !== "") {
      actualizarProyecto($pdo, (int) $_POST["actualizarId"], $nuevoNombre, $nuevaTecId);
    }
  } elseif (isset($_POST["actualizarIdTec"])) {
    $nuevaTecnologiaTec = trim($_POST["nuevaTecnologiaTec"] ?? "");

    if ($nuevaTecnologiaTec !== "") {
      actualizarTecnologia($pdo, (int) $_POST["actualizarIdTec"], $nuevaTecnologiaTec);
    }
  }

  header("Location: index.php");
  exit;
}

$editando = isset($_GET["editar"]) ? obtenerProyecto($pdo, (int) $_GET["editar"]) : null;
$editandoTec = isset($_GET["editarTec"]) ? obtenerTecnologia($pdo, (int) $_GET["editarTec"]) : null;

$proyectos = listarProyectos($pdo);
$tecnologias = listarTecnologias($pdo);

require __DIR__ . "/vistas/portafolio.php";

?>