DROP DATABASE IF EXISTS optometria_bd;
CREATE DATABASE optometria_bd;
USE optometria_bd;

-- ROLES
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
);

-- PERMISOS
CREATE TABLE permisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(255)
);

-- USUARIOS
CREATE TABLE usuarios (
    id               INT PRIMARY KEY AUTO_INCREMENT,
    username         VARCHAR(50)  NOT NULL UNIQUE,
    password_hash    VARCHAR(255) NOT NULL,
    nombre           VARCHAR(30),
    apellido_paterno VARCHAR(30),
    apellido_materno VARCHAR(30),
    rol_id           INT NOT NULL,
    activo           TINYINT(1) DEFAULT 1,
    creado_por       INT,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id)     REFERENCES roles(id),
    FOREIGN KEY (creado_por) REFERENCES usuarios(id)
);

-- TABLA PUENTE: USUARIO ↔ PERMISOS
CREATE TABLE usuario_permisos (
    usuario_id INT NOT NULL,
    permiso_id INT NOT NULL,
    PRIMARY KEY (usuario_id, permiso_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (permiso_id) REFERENCES permisos(id)
);

-- MARCAS (propuesta compañero, válida)
CREATE TABLE marcas_armazon (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL UNIQUE
);

-- MARCAS DE EQUIPOS CLÍNICOS
CREATE TABLE marcas_equipos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE proveedores (
    id        INT PRIMARY KEY AUTO_INCREMENT,
    nombre    VARCHAR(150) NOT NULL,
    telefono  VARCHAR(20),
    email     VARCHAR(120),
    direccion TEXT
);

CREATE TABLE contactos_proveedor (
    id           INT PRIMARY KEY AUTO_INCREMENT,
    proveedor_id INT NOT NULL,
    nombre       VARCHAR(80),
    apellido_paterno VARCHAR(80),
    apellido_materno VARCHAR(80),
    puesto       VARCHAR(80),
    telefono     VARCHAR(20),
    email        VARCHAR(120),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
);

-- ARMAZONES
CREATE TABLE armazones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(60) NOT NULL UNIQUE,
    descripcion TEXT,
    area VARCHAR(80),
    marca_id INT,
    material VARCHAR(80),
    modelo VARCHAR(80),
    proveedor_id INT,
    tiene_garantia TINYINT(1) DEFAULT 0,
    cantidad_stock INT DEFAULT 0,
    costo DECIMAL(10,2),
    -- Estado como ENUM, no tabla separada
    estado ENUM('disponible','dañado','en_garantia','baja') DEFAULT 'disponible',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (marca_id) REFERENCES marcas_armazon(id),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id),
    FOREIGN KEY (created_by) REFERENCES usuarios(id)
);

-- LLEGADA DE ARMAZONES (propuesta compañero — reinterpretada como entradas)
-- Se registra dentro de movimientos_inventario con tipo_movimiento='entrada'
-- No necesita tabla propia

-- CATEGORÍAS DE INMOBILIARIO
CREATE TABLE categorias_inmobiliario (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL UNIQUE
);

-- INMOBILIARIO (laptops, sillas, botes — lo que compañero llamó Equipos)
CREATE TABLE inmobiliario (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(60) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    categoria_id INT,
    cantidad INT DEFAULT 1,
    -- Estado como ENUM, no tabla separada
    estado ENUM('activo','en_espera','en_reparacion','baja') DEFAULT 'activo',
    ubicacion VARCHAR(100),
    proveedor_id INT,
    fecha_adquisicion DATE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias_inmobiliario(id),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id),
    FOREIGN KEY (created_by) REFERENCES usuarios(id)
);

-- MAQUINARIA CLÍNICA (autorefractómetro, foróptero, lensómetro — distinta de inmobiliario)
CREATE TABLE equipos_clinicos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(60) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    marca_id INT,
    modelo VARCHAR(80),
    proveedor_id INT,
    cantidad_total INT DEFAULT 1,
    cantidad_servicio INT DEFAULT 0,
    cantidad_mantenimiento INT DEFAULT 0,
    estado ENUM('activo','en_mantenimiento','baja') DEFAULT 'activo',
    fecha_adquisicion DATE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (marca_id) REFERENCES marcas_equipos(id),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id),
    FOREIGN KEY (created_by) REFERENCES usuarios(id)
);

-- FOLIOS DE GARANTÍA (propuesta compañero: Garantia — expandida con flujo de estados)
CREATE TABLE folios_garantia (
    id INT PRIMARY KEY AUTO_INCREMENT,
    folio VARCHAR(30) NOT NULL UNIQUE,       -- GRT-2026-00001
    tipo ENUM('armazon','inmobiliario','equipo_clinico') NOT NULL,
    armazon_id INT,
    inmobiliario_id INT,
    equipo_clinico_id INT,
    motivo TEXT NOT NULL,
    estado ENUM('abierto','enviado_proveedor','resuelto','rechazado') DEFAULT 'abierto',
    proveedor_id INT,
    fecha_apertura DATE NOT NULL,
    fecha_resolucion DATE,
    resolucion TEXT,
    creado_por INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (armazon_id) REFERENCES armazones(id),
    FOREIGN KEY (inmobiliario_id) REFERENCES inmobiliario(id),
    FOREIGN KEY (equipo_clinico_id) REFERENCES equipos_clinicos(id),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id),
    FOREIGN KEY (creado_por) REFERENCES usuarios(id)
);

-- MOVIMIENTOS DE INVENTARIO (fuente de reportes — absorbe llegada_armazones)
CREATE TABLE movimientos_inventario (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tipo_item ENUM('armazon','inmobiliario','equipo_clinico') NOT NULL,
    item_id INT NOT NULL,
    tipo_movimiento ENUM('entrada','salida','ajuste','garantia','baja') NOT NULL,
    cantidad INT NOT NULL,
    motivo VARCHAR(255),
    folio_garantia_id INT,
    usuario_id INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (folio_garantia_id) REFERENCES folios_garantia(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- REPORTES
CREATE TABLE reportes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(200) NOT NULL,
    tipo ENUM('inventario_armazones','inventario_inmobiliario','equipos_clinicos','garantias','movimientos','general') NOT NULL,
    filtros_json JSON,
    generado_por INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (generado_por) REFERENCES usuarios(id)
);