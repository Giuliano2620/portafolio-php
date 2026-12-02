<?php

function listarProyectos(PDO $pdo): array
{
    $sql = "SELECT proyectos.id, proyectos.nombre, tecnologias.tecnologia AS tecnologia_nombre
            FROM proyectos
            LEFT JOIN tecnologias ON proyectos.tecnologia_id = tecnologias.idTec";

    return $pdo->query($sql)->fetchAll();
}

function listarTecnologias(PDO $pdo): array
{
    return $pdo->query("SELECT idTec, tecnologia FROM tecnologias")->fetchAll();
}

function obtenerProyecto(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT id, nombre, tecnologia_id FROM proyectos WHERE id = :id");
    $stmt->execute([":id" => $id]);

    return $stmt->fetch() ?: null;
}

function obtenerTecnologia(PDO $pdo, int $idTec): ?array
{
    $stmt = $pdo->prepare("SELECT idTec, tecnologia FROM tecnologias WHERE idTec = :idTec");
    $stmt->execute([":idTec" => $idTec]);

    return $stmt->fetch() ?: null;
}

function crearProyecto(PDO $pdo, string $nombre, ?int $tecnologiaId): void
{
    $sql = "INSERT INTO proyectos (nombre, tecnologia_id) VALUES (:nombre, :tecnologia_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":nombre" => $nombre,
        ":tecnologia_id" => $tecnologiaId,
    ]);
}

function crearTecnologia(PDO $pdo, string $tecnologia): void
{
    $stmt = $pdo->prepare("INSERT INTO tecnologias (tecnologia) VALUES (:tecnologia)");
    $stmt->execute([":tecnologia" => $tecnologia]);
}

function actualizarProyecto(PDO $pdo, int $id, string $nombre, ?int $tecnologiaId): void
{
    $sql = "UPDATE proyectos SET nombre = :nombre, tecnologia_id = :tecnologia_id WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":nombre" => $nombre,
        ":tecnologia_id" => $tecnologiaId,
        ":id" => $id,
    ]);
}

function actualizarTecnologia(PDO $pdo, int $idTec, string $tecnologia): void
{
    $stmt = $pdo->prepare("UPDATE tecnologias SET tecnologia = :tecnologia WHERE idTec = :idTec");
    $stmt->execute([
        ":tecnologia" => $tecnologia,
        ":idTec" => $idTec,
    ]);
}

function borrarProyecto(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare("DELETE FROM proyectos WHERE id = :id");
    $stmt->execute([":id" => $id]);
}

function borrarTecnologia(PDO $pdo, int $idTec): void
{
    $stmt = $pdo->prepare("DELETE FROM tecnologias WHERE idTec = :idTec");
    $stmt->execute([":idTec" => $idTec]);
}

function buscarUsuario(PDO $pdo, string $usuario): ?array
{
    $stmt = $pdo->prepare("SELECT id, usuario, clave_hash FROM usuarios WHERE usuario = :usuario");
    $stmt->execute([":usuario" => $usuario]);

    return $stmt->fetch() ?: null;
}