-- Nuevo rol PROGRAMADOR: acceso de revision a todos los modulos (Agenda,
-- CCTV, Reportes, Panel de Control y Contralor/Bascula) para pruebas, sin
-- tener que compartir la cuenta de CONTRALOR.
-- Ejecutar en phpMyAdmin. Luego crear el usuario desde la app:
-- Panel de Control > Usuarios > Crear Nuevo, eligiendo el rol "PROGRAMADOR".

INSERT INTO ADM_ROL (CARGO) VALUES ('PROGRAMADOR');
