CREATE DATABASE IF NOT EXISTS vidasana CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vidasana;


-- =========================================
-- TABLA ROLES
-- =========================================

CREATE TABLE ROLES (
    id_rol INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) UNIQUE NOT NULL,
    id_rol_padre INT,

    FOREIGN KEY (id_rol_padre) REFERENCES ROLES(id_rol)
);


-- =========================================
-- TABLA USUARIOS
-- =========================================

CREATE TABLE USUARIOS (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    id_rol INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NOT NULL,
    dni VARCHAR(9) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    fecha_alta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN NOT NULL DEFAULT TRUE,

    FOREIGN KEY (id_rol) REFERENCES ROLES(id_rol)
);


-- =========================================
-- TABLA NUTRICIONISTAS
-- =========================================



CREATE TABLE NUTRICIONISTAS (
    id_nutricionista INT PRIMARY KEY AUTO_INCREMENT,
    id_usuario INT UNIQUE NOT NULL,
    num_colegiado VARCHAR(30) UNIQUE NOT NULL,
    especialidad VARCHAR(100),
    telefono VARCHAR(20),
    direccion VARCHAR(255),
    trayectoria TEXT,

    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario)
);


-- =========================================
-- TABLA PACIENTES
-- =========================================

CREATE TABLE PACIENTES (
    id_paciente INT PRIMARY KEY AUTO_INCREMENT,
    id_usuario INT UNIQUE NOT NULL,
    id_nutricionista INT NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    sexo VARCHAR(20),
    telefono VARCHAR(20),
    direccion VARCHAR(255),
    observaciones TEXT,

    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
    FOREIGN KEY (id_nutricionista) REFERENCES NUTRICIONISTAS(id_nutricionista)
);


-- =========================================
-- TABLA CITAS
-- =========================================

CREATE TABLE CITAS (
    id_cita INT PRIMARY KEY AUTO_INCREMENT,
    id_paciente INT NOT NULL,
    id_nutricionista INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    duracion INT NOT NULL,
    estado VARCHAR(30) NOT NULL,
    motivo VARCHAR(255),
    observaciones TEXT,

    FOREIGN KEY (id_paciente) REFERENCES PACIENTES(id_paciente),
    FOREIGN KEY (id_nutricionista) REFERENCES NUTRICIONISTAS(id_nutricionista)
);


-- =========================================
-- TABLA PLANES_NUTRICIONALES
-- =========================================

CREATE TABLE PLANES_NUTRICIONALES (
    id_plan INT PRIMARY KEY AUTO_INCREMENT,
    id_paciente INT NOT NULL,
    id_nutricionista INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE,
    recomendaciones TEXT,
    estado VARCHAR(30) NOT NULL,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_paciente)
        REFERENCES PACIENTES(id_paciente),

    FOREIGN KEY (id_nutricionista)
    REFERENCES NUTRICIONISTAS(id_nutricionista),
    CHECK (fecha_fin >= fecha_inicio),
    CHECK (DATEDIFF(fecha_fin, fecha_inicio) = 6)
);


-- =========================================
-- TABLA COMIDAS
-- =========================================

CREATE TABLE COMIDAS (
    id_comida INT PRIMARY KEY AUTO_INCREMENT,
    id_plan INT NOT NULL,
    tipo_comida VARCHAR(50) NOT NULL,
    dia_semana INT NOT NULL,
    observaciones TEXT,

    FOREIGN KEY (id_plan) REFERENCES PLANES_NUTRICIONALES(id_plan),
        CHECK (dia_semana BETWEEN 1 AND 7),
        UNIQUE (id_plan, dia_semana, tipo_comida)
);


-- =========================================
-- TABLA ALIMENTOS
-- =========================================

CREATE TABLE ALIMENTOS (
    id_alimento INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    energia_kcal DECIMAL(8,2) NOT NULL,
    proteinas DECIMAL(8,2) NOT NULL,
    hidratos DECIMAL(8,2) NOT NULL,
    grasas DECIMAL(8,2) NOT NULL,

    CHECK (energia_kcal >= 0),
    CHECK (proteinas >= 0),
    CHECK (hidratos >= 0),
    CHECK (grasas >= 0)
);

-- =========================================
-- TABLA COMIDA_ALIMENTO
-- =========================================


CREATE TABLE COMIDA_ALIMENTO (
    id_comida INT NOT NULL,
    id_alimento INT NOT NULL,
    cantidad_gr DECIMAL(8,2) NOT NULL,

    PRIMARY KEY (id_comida, id_alimento),

    FOREIGN KEY (id_comida) REFERENCES COMIDAS(id_comida),

    FOREIGN KEY (id_alimento) REFERENCES ALIMENTOS(id_alimento),
    CHECK (cantidad_gr > 0)
);
