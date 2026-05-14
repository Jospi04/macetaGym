-- ============================================
--  SISTEMA GYM - Base de Datos
--  Motor: MySQL 8.0
-- ============================================

CREATE DATABASE IF NOT EXISTS sistema_gym CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_gym;

-- ─────────────────────────────────────────
-- TABLA: usuarios (login administrativo)
-- ─────────────────────────────────────────
CREATE TABLE usuarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100)          NOT NULL,
    email       VARCHAR(150)          NOT NULL UNIQUE,
    password    VARCHAR(255)          NOT NULL,
    rol         ENUM('admin','staff') DEFAULT 'staff',
    created_at  TIMESTAMP             DEFAULT CURRENT_TIMESTAMP
);

-- ─────────────────────────────────────────
-- TABLA: entrenadores
-- ─────────────────────────────────────────
CREATE TABLE entrenadores (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(100)              NOT NULL,
    especialidad VARCHAR(150),
    descripcion  TEXT                      NULL,
    telefono     VARCHAR(20),
    email        VARCHAR(150)              UNIQUE,
    foto         VARCHAR(100)              NULL,
    estado       ENUM('activo','inactivo') DEFAULT 'activo',
    created_at   TIMESTAMP                 DEFAULT CURRENT_TIMESTAMP
);

-- ─────────────────────────────────────────
-- TABLA: planes
-- ─────────────────────────────────────────
CREATE TABLE planes (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100)             NOT NULL,
    descripcion     TEXT,
    precio          DECIMAL(10,2)            NOT NULL,
    duracion_dias   INT                      NOT NULL,
    beneficios      TEXT,
    clases_grupales TINYINT(1)               DEFAULT 0,
    entrenador_id   INT                      NULL,
    estado          ENUM('activo','inactivo') DEFAULT 'activo',
    created_at      TIMESTAMP                DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entrenador_id) REFERENCES entrenadores(id) ON DELETE SET NULL
);

-- ─────────────────────────────────────────
-- TABLA: clientes
-- ─────────────────────────────────────────
CREATE TABLE clientes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100)             NOT NULL,
    apellido    VARCHAR(100)             NOT NULL,
    dni         VARCHAR(20)              UNIQUE,
    telefono    VARCHAR(20),
    email       VARCHAR(150)             UNIQUE,
    fecha_nac   DATE,
    direccion   VARCHAR(255),
    estado      ENUM('activo','inactivo') DEFAULT 'activo',
    created_at  TIMESTAMP                DEFAULT CURRENT_TIMESTAMP
);

-- ─────────────────────────────────────────
-- TABLA: membresias
-- ─────────────────────────────────────────
CREATE TABLE membresias (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id    INT                                    NOT NULL,
    plan_id       INT                                    NOT NULL,
    fecha_inicio  DATE                                   NOT NULL,
    fecha_fin     DATE                                   NOT NULL,
    monto         DECIMAL(10,2)                          NOT NULL,
    estado        ENUM('activa','vencida','cancelada')   DEFAULT 'activa',
    observaciones TEXT,
    created_at    TIMESTAMP                              DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)    ON DELETE CASCADE,
    FOREIGN KEY (plan_id)    REFERENCES planes(id)      ON DELETE RESTRICT
);

-- ─────────────────────────────────────────
-- TABLA: pagos
-- ─────────────────────────────────────────
CREATE TABLE pagos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    membresia_id  INT                                          NOT NULL,
    cliente_id    INT                                          NOT NULL,
    monto         DECIMAL(10,2)                                NOT NULL,
    metodo_pago   ENUM('efectivo','tarjeta','transferencia','yape','plin') NOT NULL,
    fecha_pago    DATE                                         NOT NULL,
    estado        ENUM('pagado','pendiente','anulado')         DEFAULT 'pagado',
    costo         DECIMAL(10,2),
    created_at    TIMESTAMP                                    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (membresia_id) REFERENCES membresias(id)      ON DELETE CASCADE,
    FOREIGN KEY (cliente_id)   REFERENCES clientes(id)        ON DELETE CASCADE
);

-- ─────────────────────────────────────────
-- TABLA: asistencias
-- ─────────────────────────────────────────
CREATE TABLE asistencias (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id    INT       NOT NULL,
    membresia_id  INT,
    fecha         DATE      NOT NULL,
    hora_entrada  TIME,
    hora_salida   TIME,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id)   REFERENCES clientes(id)   ON DELETE CASCADE,
    FOREIGN KEY (membresia_id) REFERENCES membresias(id) ON DELETE SET NULL
);

-- ─────────────────────────────────────────
-- TABLA: inscripciones_publicas (formulario web)
-- ─────────────────────────────────────────
CREATE TABLE inscripciones_publicas (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nombre        VARCHAR(150) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    telefono      VARCHAR(20),
    plan_id       INT          NOT NULL,
    fecha_inicio  DATE         NOT NULL,
    observaciones TEXT,
    estado        ENUM('pendiente','atendido','rechazado') DEFAULT 'pendiente',
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (plan_id) REFERENCES planes(id) ON DELETE RESTRICT
);

-- ─────────────────────────────────────────
-- DATOS SEMILLA
-- ─────────────────────────────────────────
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Admin Gym', 'admin@gym.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- password por defecto: password

INSERT INTO entrenadores (nombre, especialidad, telefono, email, foto) VALUES
('Ana Garcia',     'Yoga y flexibilidad',     '999001001', 'ana@macetasgym.com',     'entrenador1.jpg'),
('Maria Torres',   'Cardio y pilates',        '999333444', 'maria@macetasgym.com',   'entrenador2.jpg'),
('Carlos Rios',    'Musculacion y fuerza',    '999111222', 'carlos@macetasgym.com',  'entrenador3.jpg'),
('Diego Morales',  'CrossFit y resistencia',  '999002002', 'diego@macetasgym.com',   'entrenador4.jpg'),
('Luis Ramirez',   'Powerlifting',            '999003003', 'luis@macetasgym.com',    'entrenador5.jpg'),
('Sofia Mendoza',  'Zumba y baile fitness',   '999004004', 'sofia@macetasgym.com',   'entrenador6.jpg'),
('Jorge Castillo', 'Boxeo y artes marciales', '999005005', 'jorge@macetasgym.com',   'entrenador7.jpg'),
('Roberto Sanchez','Nutricion y funcional',   '999006006', 'roberto@macetasgym.com', 'entrenador8.jpg');

INSERT INTO planes (nombre, descripcion, precio, duracion_dias, beneficios, clases_grupales, entrenador_id) VALUES
('Plan Mensual',          'Acceso al gimnasio por 30 dias',   89.90,  30,  'Acceso completo,Vestuarios,WiFi',           0, NULL),
('Plan Trimestral',       'Acceso al gimnasio por 90 dias',  229.90,  90,  'Todo del mensual,2 clases grupales',        1, NULL),
('Plan Anual',            'Acceso al gimnasio por 365 dias', 799.90, 365,  'Todo + entrenador personalizado incluido',  1,    1),
('Entrenamiento Personal','Plan con entrenador dedicado',    349.90,  30,  'Rutina personalizada,Seguimiento diario',   0,    2);
