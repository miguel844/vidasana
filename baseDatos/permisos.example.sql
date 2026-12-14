-- =========================================
-- 1. CREACIÓN DEL USUARIO
-- =========================================

-- Usuario de la aplicación
CREATE USER IF NOT EXISTS 'vidasana'@'localhost'
IDENTIFIED BY '123456789';

-- Usuario de solo lectura
CREATE USER IF NOT EXISTS 'vidasana_consulta'@'localhost'
IDENTIFIED BY 'ABCDEFGHI';

-- Quitar permisos a antiguo usuario
REVOKE ALL PRIVILEGES ON vidasana.*
FROM 'vidasana'@'localhost';

-- =========================================
-- 2. CREACIÓN DE ROLES
-- =========================================

-- Rol de la aplicación
CREATE ROLE IF NOT EXISTS rol_aplicacion;

-- Rol de solo lectura
CREATE ROLE IF NOT EXISTS rol_consulta;

-- =========================================
-- 3. ASIGNACIÓN DE PERMISOS A LOS ROLES
-- =========================================

-- Permisos del rol de la aplicación
GRANT SELECT, INSERT, UPDATE, DELETE 
ON vidasana.*
TO rol_aplicacion;

-- Permisos del rol de solo lectura
GRANT SELECT
ON vidasana.*
TO rol_consulta;

-- =========================================
-- 4. ASIGNACIÓN DE ROLES A LOS USUARIOS
-- =========================================

-- Asignar rol al usuario de la aplicación
GRANT rol_aplicacion
TO 'vidasana'@'localhost';

-- Asignar rol al usuario de solo lectura
GRANT rol_consulta
TO 'vidasana_consulta'@'localhost';

-- =========================================
-- 5. ACTIVACIÓN DE ROLES POR DEFECTO
-- =========================================

-- Activar rol por defecto de la aplicación
SET DEFAULT ROLE rol_aplicacion
FOR 'vidasana'@'localhost';

-- Activar rol por defecto de solo lectura
SET DEFAULT ROLE rol_consulta
FOR 'vidasana_consulta'@'localhost';