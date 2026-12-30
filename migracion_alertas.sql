-- Tabla de placas y personas alertadas.
-- Ejecutar UNA vez en phpMyAdmin (base urbacontrol -> pestaña SQL).
-- Solo crea una tabla nueva: no toca los registros existentes.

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
