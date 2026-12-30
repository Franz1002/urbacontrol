-- ============================================================
--  UrbaControl MVC — Base de Datos
--  OTB SIDUMSS NORTE PLAN A — Cochabamba, Bolivia
-- ============================================================

CREATE DATABASE IF NOT EXISTS urbacontrol
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE urbacontrol;

CREATE TABLE IF NOT EXISTS usuarios (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(100) NOT NULL,
  usuario     VARCHAR(50)  NOT NULL UNIQUE,
  password    VARCHAR(255) NOT NULL,
  rol         ENUM('admin','guardia') DEFAULT 'guardia',
  activo      TINYINT(1) DEFAULT 1,
  creado_en   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS viviendas (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  numero      VARCHAR(20) NOT NULL UNIQUE,
  propietario VARCHAR(100),
  telefono    VARCHAR(20),
  creado_en   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ingresos_taxi (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  numero_casa      VARCHAR(20) NOT NULL,
  placa            VARCHAR(20) NOT NULL,
  color            VARCHAR(40) NOT NULL,
  nombre_conductor VARCHAR(100) NOT NULL,
  cedula           VARCHAR(20) NOT NULL,
  motivo           ENUM('dejar_pasajero','recoger_pasajero') NOT NULL,
  observaciones    TEXT,
  hora_ingreso     DATETIME DEFAULT CURRENT_TIMESTAMP,
  hora_salida      DATETIME NULL,
  activo           TINYINT(1) DEFAULT 1,
  registrado_por   INT NULL,
  FOREIGN KEY (registrado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_casa (numero_casa), INDEX idx_placa (placa),
  INDEX idx_fecha (hora_ingreso), INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ingresos_pie (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  numero_casa      VARCHAR(20) NOT NULL,
  nombre_visitante VARCHAR(100) NOT NULL,
  cedula           VARCHAR(20),
  motivo_visita    VARCHAR(100),
  autorizado_por   VARCHAR(100),
  observaciones    TEXT,
  hora_ingreso     DATETIME DEFAULT CURRENT_TIMESTAMP,
  hora_salida      DATETIME NULL,
  activo           TINYINT(1) DEFAULT 1,
  registrado_por   INT NULL,
  FOREIGN KEY (registrado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_casa (numero_casa), INDEX idx_nombre (nombre_visitante),
  INDEX idx_fecha (hora_ingreso), INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS alertas (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  tipo        ENUM('placa','cedula') NOT NULL,
  valor       VARCHAR(20)  NOT NULL UNIQUE,
  nombre      VARCHAR(100) NULL,
  motivo      VARCHAR(200) NOT NULL,
  activo      TINYINT(1) DEFAULT 1,
  creado_por  INT NULL,
  creado_en   DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (creado_por) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS visitas (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  numero_casa     VARCHAR(20)  NOT NULL,
  nombre          VARCHAR(100) NOT NULL,
  cedula          VARCHAR(20)  NULL,
  placa           VARCHAR(20)  NULL,
  desde           DATE NOT NULL,
  hasta           DATE NOT NULL,
  autorizado_por  VARCHAR(100) NOT NULL,
  nota            VARCHAR(200) NULL,
  ultimo_ingreso  DATETIME NULL,
  activo          TINYINT(1) DEFAULT 1,
  registrado_por  INT NULL,
  creado_en       DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (registrado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_fechas (hasta, desde)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS turnos (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  entregado_por   INT NULL,
  entrega_nombre  VARCHAR(100) NOT NULL,
  desde           DATETIME NOT NULL,
  entregado_en    DATETIME NOT NULL,
  novedades       TEXT NOT NULL,
  resumen         MEDIUMTEXT NOT NULL,
  recibido_por    INT NULL,
  recibe_nombre   VARCHAR(100) NULL,
  recibido_en     DATETIME NULL,
  FOREIGN KEY (entregado_por) REFERENCES usuarios(id) ON DELETE SET NULL,
  FOREIGN KEY (recibido_por)  REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── DATOS INICIALES ───────────────────────────────────────
-- IMPORTANTE: Ejecuta setup.php después de importar este SQL
-- para generar las contraseñas correctamente.

INSERT INTO usuarios (nombre, usuario, password, rol) VALUES
('Administrador',  'admin',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin'),
('Carlos Mamani',  'guardia1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'guardia'),
('Rosa Quispe',    'guardia2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'guardia');

INSERT INTO viviendas (numero, propietario, telefono) VALUES
('1-A',  'Jorge Flores',    '77712345'),
('2-B',  'Ana Condori',     '77823456'),
('3-C',  'Pedro Mamani',    '76734567'),
('4-D',  'María López',     '77145678'),
('5-A',  'Roberto Quispe',  '77256789'),
('6-B',  'Elena Terán',     '76367890'),
('7-C',  'Luis García',     '77478901'),
('8-D',  'Carmen Arce',     '76589012'),
('9-A',  'Hugo Ramos',      '77690123'),
('10-B', 'Silvia Vega',     '76701234'),
('11-C', 'Marco Cruz',      '77812345'),
('12-D', 'Laura Pérez',     '76923456');

INSERT INTO ingresos_taxi (numero_casa, placa, color, nombre_conductor, cedula, motivo, hora_ingreso, hora_salida, activo, registrado_por) VALUES
('3-C', '3421 GHT', 'Amarillo', 'Juan Ríos',      '5821034', 'dejar_pasajero',   DATE_SUB(NOW(), INTERVAL 3 HOUR),   DATE_SUB(NOW(), INTERVAL 170 MINUTE), 0, 2),
('8-D', '1234 ABC', 'Blanco',   'Pedro Quispe',   '7654321', 'recoger_pasajero', DATE_SUB(NOW(), INTERVAL 90 MINUTE), NULL, 1, 2),
('6-B', '8876 XYZ', 'Rojo',     'Roberto Mamani', '3210987', 'dejar_pasajero',   DATE_SUB(NOW(), INTERVAL 5 HOUR),   DATE_SUB(NOW(), INTERVAL 285 MINUTE), 0, 2),
('1-A', '5543 MNO', 'Gris',     'Carlos Terán',   '6780123', 'dejar_pasajero',   DATE_SUB(NOW(), INTERVAL 2 HOUR),   DATE_SUB(NOW(), INTERVAL 110 MINUTE), 0, 2);

INSERT INTO ingresos_pie (numero_casa, nombre_visitante, cedula, motivo_visita, autorizado_por, hora_ingreso, hora_salida, activo, registrado_por) VALUES
('5-A',  'María Condori', '9012345', 'Visita familiar',       'Roberto Quispe', DATE_SUB(NOW(), INTERVAL 2 HOUR),   DATE_SUB(NOW(), INTERVAL 90 MINUTE), 0, 3),
('2-B',  'Ana López',     '4567890', 'Entrega de encomienda', 'Ana Condori',    DATE_SUB(NOW(), INTERVAL 45 MINUTE), NULL, 1, 3),
('11-C', 'Sofía Ramos',   '',        'Trabajo / servicio',    'Marco Cruz',     DATE_SUB(NOW(), INTERVAL 6 HOUR),   DATE_SUB(NOW(), INTERVAL 300 MINUTE), 0, 3);
