-- Ejecutar una vez en la base existente antes de actualizar la aplicación.
-- Las incidencias antiguas conservan NULL hasta que se conozca su ubicación.
ALTER TABLE incidencias ADD COLUMN ubicacion VARCHAR(150) NULL AFTER descripcion;
