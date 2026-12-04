-- Esquema de TicketDesk para una instalación nueva en MySQL.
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
    ubicacion VARCHAR(150) NOT NULL,
    prioridad ENUM('baja', 'media', 'alta', 'critica') NOT NULL DEFAULT 'media',
    estado ENUM('abierta', 'en_proceso', 'resuelta') NOT NULL DEFAULT 'abierta',
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_profesor INT DEFAULT NULL,
    id_tecnico INT DEFAULT NULL,
    arreglo_realizado TEXT DEFAULT NULL,
    materiales_utilizados TEXT DEFAULT NULL,
    sin_materiales BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (id),
    KEY fk_incidencia_profesor (id_profesor),
    KEY fk_incidencia_tecnico (id_tecnico),
    CONSTRAINT fk_incidencia_profesor FOREIGN KEY (id_profesor) REFERENCES usuarios (id),
    CONSTRAINT fk_incidencia_tecnico FOREIGN KEY (id_tecnico) REFERENCES usuarios (id),
    CONSTRAINT chk_incidencia_ubicacion CHECK (CHAR_LENGTH(TRIM(ubicacion)) > 0),
    CONSTRAINT chk_incidencia_sin_materiales CHECK (sin_materiales IN (FALSE, TRUE)),
    CONSTRAINT chk_incidencia_resolucion CHECK (
        estado <> 'resuelta' OR (
            CHAR_LENGTH(TRIM(COALESCE(arreglo_realizado, ''))) > 0
            AND (
                (sin_materiales = TRUE AND CHAR_LENGTH(TRIM(COALESCE(materiales_utilizados, ''))) = 0)
                OR
                (sin_materiales = FALSE AND CHAR_LENGTH(TRIM(COALESCE(materiales_utilizados, ''))) > 0)
            )
        )
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
