-- Run against the existing application database.
ALTER TABLE usuarios
    MODIFY COLUMN rol ENUM('profesor', 'tecnico', 'admin') NOT NULL;
