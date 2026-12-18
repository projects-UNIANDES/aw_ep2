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

-- Sample data (ignored when the rows already exist)
INSERT IGNORE INTO miembros (miembro_id, nombre, apellido, fecha_nacimiento, tipo_membresia) VALUES
    (1, 'Ana', 'Torres', '1995-04-12', 'Mensual'),
    (2, 'Luis', 'Mendoza', '1988-09-30', 'Anual'),
    (3, 'Sofía', 'Andrade', '2001-01-21', 'Trimestral');

INSERT IGNORE INTO entrenadores (entrenador_id, nombre, especialidad, telefono, email) VALUES
    (1, 'Carlos Rivera', 'Musculación', '0991234567', 'carlos.rivera@gimnasio.com'),
    (2, 'María Paredes', 'Yoga', '0987654321', 'maria.paredes@gimnasio.com'),
    (3, 'Jorge Salazar', 'Crossfit', '0976543210', 'jorge.salazar@gimnasio.com');

INSERT IGNORE INTO sesiones_entrenamiento (sesion_id, miembro_id, entrenador_id, fecha, hora, duracion_minutos) VALUES
    (1, 1, 2, '2026-12-20', '07:00:00', 60),
    (2, 2, 1, '2026-12-20', '18:30:00', 90),
    (3, 3, 3, '2026-12-21', '06:00:00', 45);
