CREATE DATABASE IF NOT EXISTS portafolio CHARACTER SET utf8mb4;
USE portafolio;

CREATE TABLE tecnologias (
  idTec INT AUTO_INCREMENT PRIMARY KEY,
  tecnologia VARCHAR(50) NOT NULL
);

CREATE TABLE proyectos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  tecnologia_id INT NULL,
  CONSTRAINT fk_proyectos_tecnologia
    FOREIGN KEY (tecnologia_id) REFERENCES tecnologias (idTec)
    ON DELETE SET NULL
);

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  clave_hash VARCHAR(255) NOT NULL
);