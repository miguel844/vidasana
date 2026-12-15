-- =========================================
-- 1. CREACIÓN DEL USUARIO
-- =========================================

CREATE USER IF NOT EXISTS 'vidasana'@'localhost'
IDENTIFIED BY '123456789';

-- Quitar permisos a antiguo usuario
REVOKE ALL PRIVILEGES ON vidasana.*
FROM 'vidasana'@'localhost';

-- =========================================
-- 2. CREACIÓN DE ROLES
-- =========================================

CREATE ROLE IF NOT EXISTS rol_aplicacion;

-- =========================================
-- 3. ASIGNACIÓN DE PERMISOS A LOS ROLES
-- =========================================

GRANT SELECT, INSERT, UPDATE, DELETE 
ON vidasana.*
TO rol_aplicacion;

-- =========================================
-- 4. ASIGNACIÓN DE ROLES A LOS USUARIOS
-- =========================================

GRANT rol_aplicacion
TO 'vidasana'@'localhost';

-- =========================================
-- 5. ACTIVACIÓN DE ROLES POR DEFECTO
-- =========================================


SET DEFAULT ROLE rol_aplicacion
FOR 'vidasana'@'localhost';