-- =========================================
-- 1. CREACIÓN DEL USUARIO
-- =========================================

CREATE USER IF NOT EXISTS 'vidasana'@'localhost'
IDENTIFIED BY 'TU_CONTRASEÑA';


-- =========================================
-- 2. ASIGNACIÓN DE PERMISOS
-- =========================================

GRANT ALL PRIVILEGES ON vidasana.*
TO 'vidasana'@'localhost';
