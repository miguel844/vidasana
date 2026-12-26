-- =========================================
-- DATOS
-- =========================================
-- VidaSana: datos ficticios de prueba.

-- Ejecutar sobre una base recien creada, con AUTO_INCREMENT desde 1.

-- Clave de todas las cuentas: VidaSana123!

-- ROLES
USE vidasana;

INSERT INTO ROLES (nombre, id_rol_padre) VALUES

('NUTRICIONISTA', NULL),

('ADMIN', 1),

('PACIENTE', NULL);

-- USUARIOS

INSERT INTO USUARIOS (id_rol, nombre, apellidos, dni, email, password_hash, fecha_alta) VALUES

(2, 'Miguel Angel', 'Administrador', '15451856L', 'administrador@gmail.com', '$2y$12$2t.9X/YpWwhugGJr4EINTOzDnrBcO4VqvaY.UPVUlDtqvVyOR.k56', '2026-11-01'),

(1, 'Antonio', 'Nutricionista1', '15451856T', 'nutricionista1@gmail.com', '$2y$12$2t.9X/YpWwhugGJr4EINTOzDnrBcO4VqvaY.UPVUlDtqvVyOR.k56', '2026-11-01'),

(1, 'Luis', 'Nutricionista2', '58939102P', 'nutricionista2@gmail.com', '$2y$12$2t.9X/YpWwhugGJr4EINTOzDnrBcO4VqvaY.UPVUlDtqvVyOR.k56', '2026-11-01'),

(3, 'Inmaculada', 'Paciente1', '45782356T', 'paciente1@gmail.com', '$2y$12$2t.9X/YpWwhugGJr4EINTOzDnrBcO4VqvaY.UPVUlDtqvVyOR.k56', '2026-11-01'),

(3, 'Cristina', 'Paciente2', '27465314L', 'paciente2@gmail.com', '$2y$12$2t.9X/YpWwhugGJr4EINTOzDnrBcO4VqvaY.UPVUlDtqvVyOR.k56', '2026-11-01'),

(3, 'Sergio', 'Paciente3', '78965412E', 'paciente3@gmail.com', '$2y$12$2t.9X/YpWwhugGJr4EINTOzDnrBcO4VqvaY.UPVUlDtqvVyOR.k56', '2026-11-01'),

(3, 'Isabel', 'Paciente4', '98453215E', 'paciente4@gmail.com', '$2y$12$2t.9X/YpWwhugGJr4EINTOzDnrBcO4VqvaY.UPVUlDtqvVyOR.k56', '2026-11-01');

-- Paciente 4 usuario INACTIVO
UPDATE `USUARIOS` SET `activo` = false WHERE `USUARIOS`.`dni` = '98453215E';

-- NUTRICIONISTAS

INSERT INTO NUTRICIONISTAS (id_usuario, num_colegiado, especialidad, telefono, direccion, trayectoria) VALUES

(1, 'TEST-001', 'Nutrición clínica', NULL, NULL, 'Administrador'),

(2, 'TEST-002', 'Nutrición clínica', NULL, NULL, 'Perfil de prueba'),

(3, 'TEST-003', 'Nutrición deportiva', NULL, NULL, 'Perfil de prueba');

-- PACIENTES

INSERT INTO PACIENTES (id_usuario, id_nutricionista, fecha_nacimiento, sexo, telefono, direccion, observaciones) VALUES

(4, 1, '1989-06-05', 'mujer', '666999666', 'Calle Barrios, 2', 'Sibo'),

(5, 2, '1987-08-17', 'mujer', '666222333', 'Calle Montilla, 24', ''),

(6, 3, '1988-12-13', 'hombre', '666111222', 'Calle Valenzuela, 13', 'Celiaco');

-- CITAS

INSERT INTO CITAS (id_paciente, id_nutricionista, fecha_hora, duracion, estado, motivo, observaciones) VALUES

(1, 1, '2026-11-27 17:30:00', 30, 'pendiente', 'Perdida de peso', ''),

(3, 3, '2026-11-27 10:00:00', 60, 'confirmada', 'Ganancia muscular', ''),

(2, 2, '2026-11-26 10:00:00', 30, 'realizada', 'Primera consulta', ''),

(1, 1, '2026-12-04 17:30:00', 30, 'confirmada', 'Seguimiento', ''),

(2, 2, '2026-12-05 10:00:00', 30, 'cancelada', 'Seguimiento', ''),

(3, 3, '2026-12-07 10:00:00', 60, 'pendiente', 'Seguimiento', '');

-- PLANES_NUTRICIONALES

INSERT INTO PLANES_NUTRICIONALES (id_nutricionista, id_paciente, nombre, fecha_inicio, fecha_fin, recomendaciones, estado) VALUES

(1, 1, 'Plan semanal Inmaculada', '2026-11-30', '2026-12-06', 'Datos de prueba, no pauta clínica', 'activo'),

(2, 2, 'Plan semanal Cristina', '2026-11-30', '2026-12-06', 'Datos de prueba, no pauta clínica', 'activo');

-- ALIMENTOS

INSERT INTO ALIMENTOS (nombre, descripcion, energia_kcal, proteinas, hidratos, grasas) VALUES

('Yogurt', 'Yogurt natural edulcorado', 39, 3.9, 5.6, 0.1),

('Leche semidesnatada', 'Leche de vaca semidesnatada', 46, 3.2, 4.7, 1.6),

('Yogur natural', 'Yogur natural sin azucares añadidos', 61, 3.5, 4.7, 3.3),

('Yogur griego natural', 'Yogur griego natural entero', 120, 4, 4, 10),

('Pan integral', 'Pan elaborado con harina integral de trigo', 247, 9, 41, 3.5),

('Avena', 'Copos de avena naturales', 372, 13.5, 58.7, 7),

('Platano', 'Platano fresco sin cascara', 89, 1.1, 22.8, 0.3),

('Manzana', 'Manzana fresca con piel', 52, 0.3, 13.8, 0.2),

('Huevo', 'Huevo de gallina entero', 143, 12.6, 0.7, 9.5),

('Pavo cocido', 'Fiambre de pechuga de pavo', 105, 20, 2, 2),

('Almendras', 'Almendras naturales sin sal', 579, 21.2, 21.6, 49.9),

('Naranja', 'Naranja - alimento de prueba', 47.0, 0.9, 11.8, 0.1),

('Pera', 'Pera - alimento de prueba', 57.0, 0.4, 15.2, 0.1),

('Nueces', 'Nueces - alimento de prueba', 654.0, 15.2, 13.7, 65.2),

('Queso mozzarella', 'Queso mozzarella - alimento de prueba', 280.0, 28.0, 2.2, 17.0),

('Pan blanco', 'Pan blanco - alimento de prueba', 265.0, 8.9, 49.0, 3.2),

('Jamón serrano', 'Jamón serrano - alimento de prueba', 241.0, 31.0, 0.5, 13),

('Pechuga de pollo', 'Pechuga de pollo - alimento de prueba', 120.0, 23.0, 0.0, 2.6),

('Pechuga de pavo', 'Pechuga de pavo - alimento de prueba', 114.0, 24.0, 0.0, 1.5),

('Ternera magra', 'Ternera magra - alimento de prueba', 150.0, 21.0, 0.0, 7.0),

('Lomo de cerdo', 'Lomo de cerdo - alimento de prueba', 143.0, 21.0, 0.0, 6.0),

('Salmon', 'Salmon - alimento de prueba', 208.0, 20.4, 0.0, 13.4),

('Merluza', 'Merluza - alimento de prueba', 86.0, 17.2, 0.0, 1.2),

('Atun al natural', 'Atun al natural - alimento de prueba', 116.0, 25.5, 0.0, 0.8),

('Patata', 'Patata - alimento de prueba', 77.0, 2.0, 17.5, 0.1),

('Pasta macarrones', 'Pasta macarrones - alimento de prueba', 371.0, 13.0, 75.0, 1.5),

('Lentejas', 'Lentejas - alimento de prueba', 352.0, 24.6, 63.0, 1.1),

('Garbanzos', 'Garbanzos - alimento de prueba', 378.0, 20.5, 63.0, 6.0),

('Alubias', 'Alubias - alimento de prueba', 333.0, 23.4, 60.0, 0.8),

('Espinacas', 'Espinacas - alimento de prueba', 23.0, 2.9, 3.6, 0.4),

('Brocoli', 'Brocoli - alimento de prueba', 34.0, 2.8, 6.6, 0.4),

('Tomate', 'Tomate - alimento de prueba', 18.0, 0.9, 3.9, 0.2),

('Zanahoria', 'Zanahoria - alimento de prueba', 41.0, 0.9, 9.6, 0.2),

('Aguacate', 'Aguacate - alimento de prueba', 160.0, 2.0, 8.5, 14.7),

('Aceite de oliva', 'Aceite de oliva - alimento de prueba', 884.0, 0.0, 0.0, 100.0),

('Fresas', 'Fresas - alimento de prueba', 32.0, 0.7, 7.7, 0.3),

('Melocoton', 'Melocoton - alimento de prueba', 39.0, 0.9, 9.5, 0.3),

('Yogur proteico', 'Yogur proteico - alimento de prueba', 60.0, 10.0, 4.0, 0.2),

('Avellanas', 'Avellanas - alimento de prueba', 628.0, 15.0, 16.7, 60.8),

('Bacalao', 'Bacalao - alimento de prueba', 82.0, 17.8, 0.0, 0.7),

('Calabacin', 'Calabacin - alimento de prueba', 17.0, 1.2, 3.1, 0.3),

('Champinones', 'Champinones - alimento de prueba', 22.0, 3.1, 3.3, 0.3),

('Lentejas guisadas', 'Lentejas guisadas - alimento de prueba', 115.0, 7.0, 15.0, 3.0),

('Garbanzos con espinacas', 'Garbanzos con espinacas - alimento de prueba', 130.0, 6.5, 17.0, 4.0),

('Potaje de garbanzos', 'Potaje de garbanzos - alimento de prueba', 125.0, 6.0, 18.0, 3.5),

('Alubias con verduras', 'Alubias con verduras - alimento de prueba', 110.0, 6.5, 16.0, 2.5),

('Estofado de ternera', 'Estofado de ternera - alimento de prueba', 135.0, 10.0, 9.0, 6.0),

('Pollo guisado', 'Pollo guisado - alimento de prueba', 125.0, 15.0, 4.0, 5.0),

('Pisto manchego', 'Pisto manchego - alimento de prueba', 75.0, 1.5, 7.0, 4.5),

('Revuelto de champinones', 'Revuelto de champinones - alimento de prueba', 145.0, 9.0, 2.0, 11.0),

('Revuelto de espinacas', 'Revuelto de espinacas - alimento de prueba', 135.0, 9.0, 2.0, 9.5),

('Revuelto de gambas', 'Revuelto de gambas - alimento de prueba', 130.0, 12.0, 1.0, 8.0),

('Tortilla de patatas', 'Tortilla de patatas - alimento de prueba', 175.0, 7.0, 14.0, 10.0),

('Tortilla francesa', 'Tortilla francesa - alimento de prueba', 155.0, 11.0, 1.0, 12.0),

('Tortilla de espinacas', 'Tortilla de espinacas - alimento de prueba', 140.0, 10.0, 2.0, 9.5),

('Ensalada mixta', 'Ensalada mixta - alimento de prueba', 65.0, 5.0, 5.0, 2.5),

('Ensalada de pasta', 'Ensalada de pasta - alimento de prueba', 145.0, 8.0, 20.0, 3.5),

('Ensalada de garbanzos', 'Ensalada de garbanzos - alimento de prueba', 140.0, 6.0, 17.0, 5.0),

('Ensalada de patata', 'Ensalada de patata - alimento de prueba', 115.0, 4.0, 16.0, 4.0),

('Ensalada de pollo', 'Ensalada de pollo - alimento de prueba', 90.0, 12.0, 4.0, 2.5),

('Crema de calabacin', 'Crema de calabacin - alimento de prueba', 55.0, 1.5, 7.0, 2.5),

('Crema de verduras', 'Crema de verduras - alimento de prueba', 60.0, 1.5, 9.0, 2.0),

('Gazpacho', 'Gazpacho - alimento de prueba', 45.0, 1.0, 4.0, 2.5),

('Sopa de verduras', 'Sopa de verduras - alimento de prueba', 35.0, 1.5, 5.0, 1.0),

('Albóndigas en salsa', 'Albóndigas en salsa - alimento de prueba', 180.0, 13.0, 8.0, 11.0),

('Pollo al horno con patatas', 'Pollo al horno con patatas - alimento de prueba', 165.0, 16.0, 10.0, 7.0),

('Merluza en salsa verde', 'Merluza en salsa verde - alimento de prueba', 110.0, 16.0, 2.0, 4.0),

('Bacalao con tomate', 'Bacalao con tomate - alimento de prueba', 105.0, 15.0, 4.0, 3.0),

('Salmon al horno', 'Salmon al horno - alimento de prueba', 210.0, 22.0, 0.0, 13.0),

('Macarrones con tomate', 'Macarrones con tomate - alimento de prueba', 150.0, 5.0, 25.0, 3.0),

('Macarrones con carne', 'Macarrones con carne - alimento de prueba', 175.0, 9.0, 23.0, 5.0),

('Patatas al horno', 'Patatas al horno - alimento de prueba', 125, 2.5, 21.0, 3.5);

-- COMIDAS

INSERT INTO COMIDAS (id_plan, tipo_comida, dia_semana, observaciones) VALUES

(1, 'primera_hora', 1, NULL),

(1, 'desayuno', 1, NULL),

(1, 'almuerzo', 1, NULL),

(1, 'merienda', 1, NULL),

(1, 'cena', 1, NULL),

(1, 'primera_hora', 2, NULL),

(1, 'desayuno', 2, NULL),

(1, 'almuerzo', 2, NULL),

(1, 'merienda', 2, NULL),

(1, 'cena', 2, NULL),

(1, 'primera_hora', 3, NULL),

(1, 'desayuno', 3, NULL),

(1, 'almuerzo', 3, NULL),

(1, 'merienda', 3, NULL),

(1, 'cena', 3, NULL),

(1, 'primera_hora', 4, NULL),

(1, 'desayuno', 4, NULL),

(1, 'almuerzo', 4, NULL),

(1, 'merienda', 4, NULL),

(1, 'cena', 4, NULL),

(1, 'primera_hora', 5, NULL),

(1, 'desayuno', 5, NULL),

(1, 'almuerzo', 5, NULL),

(1, 'merienda', 5, NULL),

(1, 'cena', 5, NULL),

(1, 'primera_hora', 6, NULL),

(1, 'desayuno', 6, NULL),

(1, 'almuerzo', 6, NULL),

(1, 'merienda', 6, NULL),

(1, 'cena', 6, NULL),

(1, 'primera_hora', 7, NULL),

(1, 'desayuno', 7, NULL),

(1, 'almuerzo', 7, NULL),

(1, 'merienda', 7, NULL),

(1, 'cena', 7, NULL),

(2, 'primera_hora', 1, NULL),

(2, 'desayuno', 1, NULL),

(2, 'almuerzo', 1, NULL),

(2, 'merienda', 1, NULL),

(2, 'cena', 1, NULL),

(2, 'primera_hora', 2, NULL),

(2, 'desayuno', 2, NULL),

(2, 'almuerzo', 2, NULL),

(2, 'merienda', 2, NULL),

(2, 'cena', 2, NULL),

(2, 'primera_hora', 3, NULL),

(2, 'desayuno', 3, NULL),

(2, 'almuerzo', 3, NULL),

(2, 'merienda', 3, NULL),

(2, 'cena', 3, NULL),

(2, 'primera_hora', 4, NULL),

(2, 'desayuno', 4, NULL),

(2, 'almuerzo', 4, NULL),

(2, 'merienda', 4, NULL),

(2, 'cena', 4, NULL),

(2, 'primera_hora', 5, NULL),

(2, 'desayuno', 5, NULL),

(2, 'almuerzo', 5, NULL),

(2, 'merienda', 5, NULL),

(2, 'cena', 5, NULL),

(2, 'primera_hora', 6, NULL),

(2, 'desayuno', 6, NULL),

(2, 'almuerzo', 6, NULL),

(2, 'merienda', 6, NULL),

(2, 'cena', 6, NULL),

(2, 'primera_hora', 7, NULL),

(2, 'desayuno', 7, NULL),

(2, 'almuerzo', 7, NULL),

(2, 'merienda', 7, NULL),

(2, 'cena', 7, NULL);

-- COMIDA_ALIMENTO

INSERT INTO COMIDA_ALIMENTO (id_comida, id_alimento, cantidad_gr) VALUES

(1, 2, 200),

(1, 6, 40),

(2, 5, 70),

(2, 9, 100),

(2, 32, 60),

(3, 43, 300),

(3, 8, 150),

(4, 3, 125),

(4, 7, 150),

(5, 54, 200),

(5, 62, 200),

(6, 2, 200),

(6, 6, 40),

(7, 5, 70),

(7, 9, 100),

(7, 32, 60),

(8, 66, 300),

(8, 8, 150),

(9, 3, 125),

(9, 13, 150),

(10, 67, 200),

(10, 62, 200),

(11, 2, 200),

(11, 6, 40),

(12, 5, 70),

(12, 9, 100),

(12, 32, 60),

(13, 47, 300),

(13, 8, 150),

(14, 3, 125),

(14, 12, 150),

(15, 60, 200),

(15, 62, 200),

(16, 2, 200),

(16, 6, 40),

(17, 5, 70),

(17, 9, 100),

(17, 32, 60),

(18, 71, 300),

(18, 8, 150),

(19, 3, 125),

(19, 36, 150),

(20, 68, 200),

(20, 62, 200),

(21, 2, 200),

(21, 6, 40),

(22, 5, 70),

(22, 9, 100),

(22, 32, 60),

(23, 44, 300),

(23, 8, 150),

(24, 3, 125),

(24, 37, 150),

(25, 50, 200),

(25, 62, 200),

(26, 2, 200),

(26, 6, 40),

(27, 5, 70),

(27, 9, 100),

(27, 32, 60),

(28, 69, 300),

(28, 8, 150),

(29, 3, 125),

(29, 8, 150),

(30, 55, 200),

(30, 62, 200),

(31, 2, 200),

(31, 6, 40),

(32, 5, 70),

(32, 9, 100),

(32, 32, 60),

(33, 46, 300),

(33, 8, 150),

(34, 3, 125),

(34, 7, 150),

(35, 48, 200),

(35, 62, 200),

(36, 2, 200),

(36, 6, 40),

(37, 5, 70),

(37, 9, 100),

(37, 32, 60),

(38, 66, 300),

(38, 8, 150),

(39, 3, 125),

(39, 13, 150),

(40, 67, 200),

(40, 62, 200),

(41, 2, 200),

(41, 6, 40),

(42, 5, 70),

(42, 9, 100),

(42, 32, 60),

(43, 47, 300),

(43, 8, 150),

(44, 3, 125),

(44, 12, 150),

(45, 60, 200),

(45, 62, 200),

(46, 2, 200),

(46, 6, 40),

(47, 5, 70),

(47, 9, 100),

(47, 32, 60),

(48, 71, 300),

(48, 8, 150),

(49, 3, 125),

(49, 36, 150),

(50, 68, 200),

(50, 62, 200),

(51, 2, 200),

(51, 6, 40),

(52, 5, 70),

(52, 9, 100),

(52, 32, 60),

(53, 44, 300),

(53, 8, 150),

(54, 3, 125),

(54, 37, 150),

(55, 50, 200),

(55, 62, 200),

(56, 2, 200),

(56, 6, 40),

(57, 5, 70),

(57, 9, 100),

(57, 32, 60),

(58, 69, 300),

(58, 8, 150),

(59, 3, 125),

(59, 8, 150),

(60, 55, 200),

(60, 62, 200),

(61, 2, 200),

(61, 6, 40),

(62, 5, 70),

(62, 9, 100),

(62, 32, 60),

(63, 46, 300),

(63, 8, 150),

(64, 3, 125),

(64, 7, 150),

(65, 48, 200),

(65, 62, 200),

(66, 2, 200),

(66, 6, 40),

(67, 5, 70),

(67, 9, 100),

(67, 32, 60),

(68, 43, 300),

(68, 8, 150),

(69, 3, 125),

(69, 7, 150),

(70, 54, 200),

(70, 62, 200);
