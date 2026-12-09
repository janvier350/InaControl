-- Separa la zona/sector (para agrupar y filtrar, ej. Oficina, Producción,
-- Perímetro) del nombre descriptivo que ya se guardaba en UBICACION.
ALTER TABLE CCTV_CAMARA ADD COLUMN ZONA VARCHAR(50) NULL AFTER UBICACION;

-- Catalogo de zonas, para poder agregar nuevas desde la pantalla de Camaras
-- en vez de depender de texto libre.
CREATE TABLE IF NOT EXISTS CCTV_ZONA (
    ID_ZONA INT AUTO_INCREMENT PRIMARY KEY,
    NOMBRE VARCHAR(50) NOT NULL UNIQUE,
    ESTADO VARCHAR(2) NOT NULL DEFAULT 'A'
);

INSERT IGNORE INTO CCTV_ZONA (NOMBRE) VALUES
    ('Oficina'), ('Producción'), ('Bodega'), ('Báscula'), ('Laboratorio'),
    ('Garita'), ('Exterior'), ('Perímetro'), ('Generador'), ('Comedor'),
    ('Tanques'), ('Taller'), ('Parqueo');
