-- Tabla de visitas autorizadas por los vecinos.
-- Ejecutar UNA vez en phpMyAdmin (base urbacontrol -> pestaña SQL).
-- Solo crea una tabla nueva: no toca los registros existentes.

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
