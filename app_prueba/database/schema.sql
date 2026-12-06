-- Import this file into an empty MySQL database.
CREATE TABLE usuarios (
    id INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('profesor', 'tecnico', 'admin') NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE incidencias (
    id INT NOT NULL AUTO_INCREMENT,
    asunto VARCHAR(150) NOT NULL,
    descripcion TEXT DEFAULT NULL,
    prioridad ENUM('baja', 'media', 'alta', 'critica') NOT NULL DEFAULT 'media',
    estado ENUM('abierta', 'en_proceso', 'resuelta') NOT NULL DEFAULT 'abierta',
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_profesor INT DEFAULT NULL,
    id_tecnico INT DEFAULT NULL,
    PRIMARY KEY (id),
    KEY fk_incidencia_profesor (id_profesor),
    KEY fk_incidencia_tecnico (id_tecnico),
    CONSTRAINT fk_incidencia_profesor FOREIGN KEY (id_profesor) REFERENCES usuarios (id),
    CONSTRAINT fk_incidencia_tecnico FOREIGN KEY (id_tecnico) REFERENCES usuarios (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
