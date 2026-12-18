CREATE DATABASE IF NOT EXISTS gestion_gimnasio
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_gimnasio;

CREATE TABLE IF NOT EXISTS miembros (
    miembro_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(80) NOT NULL,
    apellido VARCHAR(80) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    tipo_membresia ENUM('Mensual', 'Trimestral', 'Semestral', 'Anual') NOT NULL,
    PRIMARY KEY (miembro_id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS entrenadores (
    entrenador_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    telefono VARCHAR(16) NOT NULL,
    email VARCHAR(150) NOT NULL,
    PRIMARY KEY (entrenador_id),
    UNIQUE KEY uq_entrenadores_email (email)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sesiones_entrenamiento (
    sesion_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    miembro_id INT UNSIGNED NOT NULL,
    entrenador_id INT UNSIGNED NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    duracion_minutos SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (sesion_id),
    KEY idx_sesiones_fecha (fecha, hora),
    CONSTRAINT fk_sesiones_miembro FOREIGN KEY (miembro_id)
        REFERENCES miembros (miembro_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_sesiones_entrenador FOREIGN KEY (entrenador_id)
        REFERENCES entrenadores (entrenador_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;


