-- ============================================================
-- seed_permisos.sql
-- Ejecutar UNA sola vez después de crear las tablas con BD_2.sql
-- ============================================================

-- ROLES
INSERT IGNORE INTO roles (nombre) VALUES ('admin');
INSERT IGNORE INTO roles (nombre) VALUES ('invitado');

-- PERMISOS
-- Estos valores deben coincidir exactamente con el mapa en index.php
INSERT IGNORE INTO permisos (descripcion) VALUES ('ver_armazones');
INSERT IGNORE INTO permisos (descripcion) VALUES ('editar_armazones');
INSERT IGNORE INTO permisos (descripcion) VALUES ('ver_inventario');
INSERT IGNORE INTO permisos (descripcion) VALUES ('editar_inventario');
INSERT IGNORE INTO permisos (descripcion) VALUES ('ver_reportes');
INSERT IGNORE INTO permisos (descripcion) VALUES ('gestionar_usuarios');
INSERT IGNORE INTO permisos (descripcion) VALUES ('gestionar_garantias');

-- USUARIO ADMIN INICIAL
-- Contraseña: admin123  (cámbiala después)
-- password_hash de 'admin123' con bcrypt:

-- Nota: el hash de arriba es el de 'password' (hash de Laravel por defecto para testing).
-- Para generar el hash de 'admin123' en PHP:
--   echo password_hash('admin123', PASSWORD_BCRYPT);
-- Y sustituye el valor en la línea de arriba.
